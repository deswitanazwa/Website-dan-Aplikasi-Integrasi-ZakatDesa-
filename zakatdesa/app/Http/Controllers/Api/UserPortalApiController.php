<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use App\Models\PenerimaBantuan;
use App\Models\Penyaluran;
use App\Models\RiwayatBantuan;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserPortalApiController extends Controller
{
    private function getWargaIdsForUser($user, $warga = null): array
    {
        $warga = $warga ?: Warga::where('user_id', $user->id)->first();
        if (!$warga) {
            return [];
        }

        $ids = [$warga->id];
        if (!empty($warga->nik)) {
            $sameNikIds = Warga::where('nik', $warga->nik)->pluck('id')->all();
            $ids = array_values(array_unique(array_merge($ids, $sameNikIds)));
        }

        return $ids;
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $warga = Warga::where('user_id', $user->id)->first();
        $wargaIds = $this->getWargaIdsForUser($user, $warga);

        $penerimaList = empty($wargaIds)
            ? collect()
            : PenerimaBantuan::with('bantuan')
                ->whereIn('warga_id', $wargaIds)
                ->orderByDesc('id')
                ->get();

        $statusWargaList = $penerimaList->map(function ($item) {
            return [
                'id'                 => $item->id,
                'bantuan_id'         => $item->bantuan_id,
                'nama_bantuan'       => $item->bantuan->nama_bantuan ?? 'Bantuan Desa',
                'status'             => $item->status ?? 'Ditetapkan',
                'tanggal_ditetapkan' => $item->tanggal_ditetapkan,
                'keterangan'         => $item->keterangan,
            ];
        })->values();

        $infoBantuan = Bantuan::orderByDesc('id')->limit(3)->get()->map(function ($bantuan) use ($penerimaList) {
            $arr = $bantuan->toArray();
            $matched = $penerimaList->firstWhere('bantuan_id', $bantuan->id);
            $arr['status_bantuan'] = $matched ? ($matched->status ?? 'Ditetapkan') : null;
            return $arr;
        });

        $riwayatQuery = RiwayatBantuan::query();
        if (!empty($wargaIds)) {
            $riwayatQuery->whereIn('warga_id', $wargaIds);
        }
        $riwayatTerbaru = $riwayatQuery->orderByDesc('id')->limit(5)->get();

        // Fallback jika tabel riwayat_bantuan masih kosong, tampilkan riwayat dari status penerima_bantuan
        if ($riwayatTerbaru->isEmpty() && $penerimaList->isNotEmpty()) {
            $riwayatTerbaru = $penerimaList->take(5)->map(function ($item) {
                $namaBantuan = $item->bantuan->nama_bantuan ?? 'Bantuan Desa';
                $status = $item->status ?? 'Ditetapkan';
                $tgl = $item->tanggal_ditetapkan ? " ({$item->tanggal_ditetapkan})" : '';
                return [
                    'id'         => $item->id,
                    'warga_id'   => $item->warga_id,
                    'keterangan' => "Program {$namaBantuan} — Status: {$status}{$tgl}",
                ];
            })->values();
        }

        return response()->json([
            'status' => true,
            'data'   => [
                'user'                 => $user,
                'warga'                => $warga,
                'total_bantuan_masuk'  => (float) Bantuan::sum('jumlah'),
                'total_penyaluran'     => (float) Penyaluran::sum('jumlah'),
                'status_bantuan_warga' => $statusWargaList,
                'info_bantuan'         => $infoBantuan,
                'riwayat_terbaru'      => $riwayatTerbaru,
            ],
        ]);
    }

    public function riwayat(Request $request)
    {
        $user = $request->user();
        $wargaIds = $this->getWargaIdsForUser($user);
        $search = $request->filled('q') ? trim((string) $request->input('q')) : null;

        $query = RiwayatBantuan::query();
        if (!empty($wargaIds)) {
            $query->whereIn('warga_id', $wargaIds);
        }
        if ($search !== null && $search !== '') {
            $query->where('keterangan', 'like', '%' . $search . '%');
        }

        $riwayats = $query->orderByDesc('id')->paginate(10);

        // Fallback ke PenerimaBantuan jika riwayat_bantuan kosong
        if ($riwayats->total() === 0 && !empty($wargaIds)) {
            $penerimaQuery = PenerimaBantuan::with('bantuan')
                ->whereIn('warga_id', $wargaIds)
                ->orderByDesc('id');

            $items = $penerimaQuery->get()->map(function ($item) {
                $namaBantuan = $item->bantuan->nama_bantuan ?? 'Bantuan Desa';
                $status = $item->status ?? 'Ditetapkan';
                $tgl = $item->tanggal_ditetapkan ? " ({$item->tanggal_ditetapkan})" : '';
                return [
                    'id'         => $item->id,
                    'warga_id'   => $item->warga_id,
                    'keterangan' => "Program {$namaBantuan} — Status: {$status}{$tgl}",
                ];
            });

            if ($search !== null && $search !== '') {
                $items = $items->filter(function ($row) use ($search) {
                    return stripos($row['keterangan'], $search) !== false;
                })->values();
            }

            return response()->json([
                'status' => true,
                'data'   => [
                    'current_page' => 1,
                    'data'         => $items->values(),
                    'total'        => $items->count(),
                ],
            ]);
        }

        return response()->json([
            'status' => true,
            'data'   => $riwayats,
        ]);
    }

    public function showWarga(Request $request)
    {
        $warga = Warga::where('user_id', $request->user()->id)->first();

        return response()->json([
            'status' => true,
            'data'   => $warga,
        ]);
    }

    public function updateWarga(Request $request)
    {
        $user = $request->user();
        $warga = Warga::where('user_id', $user->id)->first();

        $validated = $request->validate([
            'nik'               => ['required', 'string', 'max:20'],
            'nama'              => ['required', 'string', 'max:100'],
            'jenis_kelamin'     => ['nullable', 'string', 'max:20'],
            'tempat_lahir'      => ['nullable', 'string', 'max:50'],
            'tanggal_lahir'     => ['nullable', 'date'],
            'alamat'            => ['nullable', 'string'],
            'no_hp'             => ['nullable', 'string', 'max:20'],
            'pekerjaan'         => ['nullable', 'string', 'max:100'],
            'penghasilan'       => ['nullable', 'numeric', 'min:0'],
            'jumlah_tanggungan' => ['nullable', 'integer', 'min:0'],
            'desil'             => ['nullable', 'string', 'max:30'],
            'kondisi_ekonomi'   => ['nullable', 'string', 'max:50'],
            'kondisi_rumah'     => ['nullable', 'string', 'max:50'],
        ]);

        $validated['user_id'] = $user->id;

        if ($warga) {
            $warga->update($validated);
        } else {
            $warga = Warga::create($validated);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data diri warga berhasil disimpan.',
            'data'    => $warga->fresh(),
        ]);
    }

    public function chatbot(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $apiKey = trim((string) config('services.gemini.key'));
        if ($apiKey === '') {
            \Log::error('GEMINI_API_KEY kosong. Cek .env, config/services.php, lalu php artisan config:clear');
            return response()->json([
                'status'  => false,
                'message' => 'Layanan Asisten AI belum dikonfigurasi. Hubungi petugas desa.',
            ], 500);
        }

        $userMessage = trim($request->input('message'));
        $user = $request->user();

        $systemPrompt = 'Kamu adalah Asisten AI resmi aplikasi Zakat Desa untuk portal warga. '
            . 'Jawab pertanyaan warga secara sopan, jelas, dan ringkas dalam bahasa Indonesia terkait informasi bantuan desa, zakat/donasi, riwayat penyaluran, dan pengisian data diri warga. '
            . 'Jika pertanyaan di luar konteks Zakat Desa atau membutuhkan data spesifik yang tidak tersedia, arahkan warga untuk mengecek menu di aplikasi atau menghubungi petugas desa.';

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $systemPrompt],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => 'Nama warga: ' . ($user->name ?? 'Warga') . "\nPertanyaan: {$userMessage}"],
                    ],
                ],
            ],
        ];

        $models = array_values(array_unique(array_filter([
            config('services.gemini.model'), // dari .env (GEMINI_MODEL)
            'gemini-3.5-flash-lite',         // cepat & murah, cocok untuk chat
            'gemini-3.6-flash',              // cadangan
            'gemini-3.8-flash',              // cadangan terbaru
        ])));

        $retryable = [429, 500, 503, 504];

        try {
            $lastStatus = 502;
            $lastDetail = 'Tidak ada respons dari layanan AI.';

            foreach ($models as $model) {
                for ($attempt = 1; $attempt <= 2; $attempt++) {
                    try {
                        $response = Http::connectTimeout(5)->timeout(12)->post(
                            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                            $payload
                        );
                    } catch (\Illuminate\Http\Client\ConnectionException $e) {
                        $lastStatus = 504;
                        $lastDetail = $e->getMessage();
                        continue 2; // timeout/koneksi gagal: coba model berikutnya
                    }

                    if ($response->successful()) {
                        $reply = data_get($response->json(), 'candidates.0.content.parts.0.text');
                        if (!empty($reply)) {
                            return response()->json([
                                'status'  => true,
                                'message' => 'Berhasil mendapatkan balasan.',
                                'data'    => [
                                    'reply' => trim($reply),
                                ],
                            ]);
                        }

                        $lastStatus = 502;
                        $lastDetail = 'Tidak ada balasan teks yang diterima dari Gemini AI.';
                        continue 2; // coba model lain
                    }

                    $lastStatus = $response->status();
                    $lastDetail = data_get($response->json(), 'error.message')
                        ?: $response->body()
                        ?: ('HTTP ' . $lastStatus);

                    if ($lastStatus === 404) {
                        continue 2; // model tidak ada, ganti model
                    }

                    if (in_array($lastStatus, $retryable, true)) {
                        if ($attempt < 2) {
                            usleep(800000); // tunggu 0,8 detik lalu ulangi
                            continue;
                        }
                        continue 2; // sudah 2x gagal, ganti model
                    }

                    break 2; // error lain (400/401/403): tidak perlu diulang
                }
            }

            \Log::warning("Gemini error {$lastStatus}: {$lastDetail}");

            $friendly = in_array($lastStatus, $retryable, true)
                ? 'Asisten AI sedang sibuk. Silakan coba lagi beberapa saat.'
                : 'Asisten AI sedang tidak dapat digunakan. Silakan hubungi petugas desa.';

            return response()->json([
                'status'  => false,
                'message' => $friendly,
            ], 502);
        } catch (\Throwable $e) {
            \Log::error('Chatbot error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Gagal menghubungi layanan AI. Silakan coba lagi.',
            ], 500);
        }
    }
}