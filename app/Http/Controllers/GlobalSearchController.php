<?php

namespace App\Http\Controllers;

use App\Models\ContentPlanModel;
use App\Models\employeeModel;
use App\Models\ListSouvenirModel;
use App\Models\OperationalSouvenirModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GlobalSearchController extends Controller
{
    /** Jumlah hasil yang ditampilkan per kategori. */
    private const LIMIT = 5;

    private const MIN_CHARS = 2;

    private const MAX_WORDS = 4;

    /**
     * Pencarian global (hanya membaca data).
     * Aturan: AND antar kata, OR antar kolom, parsial, tidak peka huruf besar-kecil.
     */
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'max:100'],
            'scope' => [
                'sometimes',
                'in:all,employee,content_plan,list_souvenir,operational_souvenir',
            ],
        ]);

        $q = trim((string) preg_replace('/\s+/u', ' ', $validated['q']));

        if (mb_strlen($q) < self::MIN_CHARS) {
            return response()->json([
                'message' => 'Ketik minimal ' . self::MIN_CHARS . ' karakter untuk mencari.',
            ], 422);
        }

        $words = explode(' ', $q);

        if (count($words) > self::MAX_WORDS) {
            return response()->json([
                'message' => 'Pencarian maksimal ' . self::MAX_WORDS . ' kata.',
            ], 422);
        }

        // Pola LIKE per kata, dengan wildcard pengguna di-escape.
        $patterns = array_map(
            fn(string $word): string => '%' . $this->escapeLike(mb_strtolower($word)) . '%',
            $words
        );

        try {
            $scope = $validated['scope'] ?? 'all';

            $categories = match ($scope) {
                'employee' => [
                    $this->searchEmployees($patterns),
                ],
                'content_plan' => [
                    $this->searchContentPlans($patterns, $q),
                ],
                'list_souvenir' => [
                    $this->searchListSouvenirs($patterns),
                ],
                'operational_souvenir' => [
                    $this->searchOperationalSouvenirs($patterns),
                ],
                default => [
                    $this->searchEmployees($patterns),
                    $this->searchContentPlans($patterns, $q),
                    $this->searchListSouvenirs($patterns),
                    $this->searchOperationalSouvenirs($patterns),
                ],
            };
        } catch (\Throwable $e) {
            Log::error('Global search gagal: ' . $e->getMessage());

            return response()->json([
                'message' => 'Pencarian gagal. Silakan coba lagi.',
            ], 500);
        }

        return response()->json(['categories' => $categories]);
    }

    /** Pegawai: nama, nip, jabatan, status_pegawai, email (email hanya untuk pencarian). */
    private function searchEmployees(array $patterns): array
    {
        $query = employeeModel::query()
            ->select(['id', 'nama', 'nip', 'jabatan', 'status_pegawai']);

        $this->applyWordFilters($query, $patterns, [
            'nama',
            'nip',
            'jabatan',
            'status_pegawai',
            'email',
        ], 'employees');

        $rows = $query->orderBy('nama')->limit(self::LIMIT + 1)->get();

        $items = $rows->take(self::LIMIT)->map(function ($row) {
            $subtitle = collect([
                $row->nip ? 'NIP ' . $row->nip : null,
                $row->jabatan,
                $row->status_pegawai,
            ])->filter()->implode(' · ');

            return [
                'title' => (string) $row->nama,
                'subtitle' => $subtitle,
                'url' => route('employee.index'),
            ];
        })->values()->all();

        return $this->category('employee', 'Pegawai', $items, $rows->count() > self::LIMIT, route('employee.index'));
    }

    /** Content Plan: judul, status, jenis konten, tanggal upload. Brief dan caption hanya untuk pencarian. */
    private function searchContentPlans(array $patterns, string $q): array
    {
        $query = ContentPlanModel::query()
            ->select(['id', 'judul_konten', 'status', 'jenis_konten', 'tanggal_upload']);

        $this->applyWordFilters($query, $patterns, [
            'judul_konten',
            'brief',
            'caption',
        ], 'content_plans');

        $rows = $query->orderByDesc('tanggal_upload')->limit(self::LIMIT + 1)->get();

        $items = $rows->take(self::LIMIT)->map(function ($row) {
            $subtitle = collect([
                $row->status,
                $row->jenis_konten,
                $this->formatDate($row->tanggal_upload),
            ])->filter()->implode(' · ');

            return [
                'title' => (string) $row->judul_konten,
                'subtitle' => $subtitle,
                // Filter judul_konten yang sudah tersedia di halaman Content Plan.
                'url' => route('content_plan.index', ['judul_konten' => $row->judul_konten]),
            ];
        })->values()->all();

        return $this->category(
            'content_plan',
            'Content Plan',
            $items,
            $rows->count() > self::LIMIT,
            route('content_plan.index', ['judul_konten' => $q])
        );
    }

    /** List Souvenir: nama souvenir, vendor, sisa stok. */
    private function searchListSouvenirs(array $patterns): array
    {
        $query = ListSouvenirModel::query()
            ->select(['id', 'nama_souvenir', 'vendor', 'sisa']);

        $this->applyWordFilters($query, $patterns, [
            'nama_souvenir',
            'vendor',
        ], 'list_souvenirs');

        $rows = $query->orderBy('nama_souvenir')->limit(self::LIMIT + 1)->get();

        $items = $rows->take(self::LIMIT)->map(function ($row) {
            return [
                'title' => (string) $row->nama_souvenir,
                'subtitle' => collect([
                    $row->vendor,
                    'Sisa ' . (int) $row->sisa,
                ])->filter()->implode(' · '),
                'url' => route('list_souvenir.index'),
            ];
        })->values()->all();

        return $this->category('list_souvenir', 'List Souvenir', $items, $rows->count() > self::LIMIT, route('list_souvenir.index'));
    }

    /**
     * Operational Souvenir: tanggal, nama pemohon, nama souvenir.
     * Keperluan hanya untuk pencarian dan tidak dikirim ke frontend.
     */
    private function searchOperationalSouvenirs(array $patterns): array
    {
        $query = OperationalSouvenirModel::query()
            ->select(['id', 'tanggal', 'employee_id', 'souvenir_id']);

        foreach ($patterns as $pattern) {
            $query->where(function (Builder $w) use ($pattern) {
                $w->orWhereRaw('LOWER(operational_souvenirs.keperluan) LIKE ?', [$pattern])
                    ->orWhereHas('employee', function (Builder $e) use ($pattern) {
                        $e->whereRaw('LOWER(employees.nama) LIKE ?', [$pattern]);
                    })
                    ->orWhereHas('souvenir', function (Builder $s) use ($pattern) {
                        $s->whereRaw('LOWER(list_souvenirs.nama_souvenir) LIKE ?', [$pattern]);
                    });
            });
        }

        $rows = $query->with([
            'employee:id,nama',
            'souvenir:id,nama_souvenir',
        ])->orderByDesc('tanggal')->limit(self::LIMIT + 1)->get();

        $items = $rows->take(self::LIMIT)->map(function ($row) {
            return [
                'title' => (string) ($row->souvenir->nama_souvenir ?? '-'),
                'subtitle' => collect([
                    $row->employee->nama ?? null,
                    $this->formatDate($row->tanggal),
                ])->filter()->implode(' · '),
                // Filter souvenir_id yang sudah tersedia di halaman Operational Souvenir.
                'url' => route('operationalsouvenir.index', ['souvenir_id' => $row->souvenir_id]),
            ];
        })->values()->all();

        return $this->category(
            'operational_souvenir',
            'Operational Souvenir',
            $items,
            $rows->count() > self::LIMIT,
            route('operationalsouvenir.index')
        );
    }

    /**
     * Terapkan AND antar kata; di dalam satu kata, OR antar kolom.
     * Nama tabel dan kolom berasal dari konstanta kode, bukan input pengguna.
     */
    private function applyWordFilters(Builder $query, array $patterns, array $columns, string $table): void
    {
        foreach ($patterns as $pattern) {
            $query->where(function (Builder $w) use ($pattern, $columns, $table) {
                foreach ($columns as $column) {
                    $w->orWhereRaw("LOWER({$table}.{$column}) LIKE ?", [$pattern]);
                }
            });
        }
    }

    /** Escape wildcard LIKE (%, _) dan backslash untuk MySQL. */
    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    private function formatDate($value): string
    {
        if (empty($value)) {
            return '';
        }

        try {
            return Carbon::parse($value)->format('d/m/Y');
        } catch (\Throwable $e) {
            return '';
        }
    }

    private function category(string $key, string $label, array $items, bool $more, string $moreUrl): array
    {
        return [
            'key' => $key,
            'label' => $label,
            'items' => $items,
            'more' => $more,
            'more_url' => $more ? $moreUrl : null,
        ];
    }
}
