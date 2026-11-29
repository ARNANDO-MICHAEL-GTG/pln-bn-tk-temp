@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - PLN Batubara Niaga')

{{-- Breadcrumb di navbar (item setelah "Beranda") --}}
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

{{-- CSS dashboard dimuat lewat entry JS (di-import dari dashboards-analytics.js) --}}
@section('page-style')
    @vite('resources/assets/js/dashboards-analytics.js')
@endsection

@section('content')

    @php
        // Perhitungan tampilan saja; seluruh data berasal dari Controller.
        $persen = fn($bagian, $total) => $total > 0 ? ($bagian / $total) * 100 : 0;
        $format1 = fn($angka) => number_format($angka, 1, ',', '.');

        // Tanggal ditampilkan dalam bahasa Indonesia dan zona waktu WIB (hanya untuk tampilan)
        $sekarang = \Carbon\Carbon::now('Asia/Jakarta')->locale('id');

        $persentaseTersedia = $persen($totalSouvenirTersedia, $totalJenisSouvenir);
        $persentaseHabis = $totalJenisSouvenir > 0 ? 100 - $persentaseTersedia : 0;
        $lebarMeter = number_format($persentaseTersedia, 1, '.', ''); // untuk CSS width

        // Persentase gender dihitung dari laki-laki + perempuan (sama dengan tooltip chart)
        $totalGender = $totalLakiLaki + $totalPerempuan;

        $statusLabels = $distribusiStatusPegawai
            ->map(fn($s) => $s->status_pegawai ?: 'Belum diisi')
            ->values()
            ->all();
        $statusValues = $distribusiStatusPegawai
            ->map(fn($s) => (int) $s->total)
            ->values()
            ->all();
        $ringkasanStatus = implode(', ', array_map(
            fn($label, $i) => $label . ' ' . $statusValues[$i],
            $statusLabels,
            array_keys($statusLabels)
        ));

        $badgeStatus = [
            'Draft' => 'dash-badge--neutral',
            'Review' => 'dash-badge--warning',
            'Approved' => 'dash-badge--info',
            'Published' => 'dash-badge--success',
        ];
    @endphp

    <div class="dash">

        {{-- HEADER --}}
        <div class="dash-header">
            <div>
                <h1 class="dash-title">Dashboard</h1>
                <p class="dash-subtitle">
                    Pusat informasi dan pemantauan data pegawai, persediaan souvenir, serta perencanaan konten PLN Batubara
                    Niaga.
                </p>
            </div>

            <div class="dash-date">
                <i class="bx bx-calendar"></i>
                {{ $sekarang->translatedFormat('l, d F Y') }}
            </div>
        </div>


        {{-- KPI UTAMA --}}
        <div class="row g-3 mb-3 mb-lg-4">

            {{-- Total Pegawai --}}
            <div class="col-12 col-sm-6 col-lg-4 col-xxl">
                <a href="{{ route('employee.index') }}" class="card dash-card dash-kpi text-decoration-none text-reset">

                    <div class="dash-kpi__body">
                        <div class="dash-kpi__top">
                            <p class="dash-kpi__label">Total Pegawai</p>
                            <span class="dash-kpi__icon">
                                <i class="bx bx-group"></i>
                            </span>
                        </div>

                        <p class="dash-kpi__value">
                            {{ number_format($totalEmployee, 0, ',', '.') }}
                        </p>

                        <div class="dash-kpi__support">
                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--primary"></span>
                                Laki-laki <strong>{{ $totalLakiLaki }}</strong>
                            </span>

                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--soft"></span>
                                Perempuan <strong>{{ $totalPerempuan }}</strong>
                            </span>
                        </div>
                    </div>

                </a>
            </div>

            {{-- Jenis Souvenir --}}
            <div class="col-12 col-sm-6 col-lg-4 col-xxl">
                <a href="{{ route('list_souvenir.index') }}"
                    class="card dash-card dash-kpi text-decoration-none text-reset">

                    <div class="dash-kpi__body">
                        <div class="dash-kpi__top">
                            <p class="dash-kpi__label">Jenis Souvenir</p>
                            <span class="dash-kpi__icon">
                                <i class="bx bx-gift"></i>
                            </span>
                        </div>

                        <p class="dash-kpi__value">
                            {{ number_format($totalJenisSouvenir, 0, ',', '.') }}
                        </p>

                        <div class="dash-kpi__support">
                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--success"></span>
                                Tersedia <strong>{{ $totalSouvenirTersedia }}</strong>
                            </span>

                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--danger"></span>
                                Habis <strong>{{ $totalSouvenirHabis }}</strong>
                            </span>
                        </div>
                    </div>

                </a>
            </div>

            {{-- Total Stok Tersisa --}}
            <div class="col-12 col-sm-6 col-lg-4 col-xxl">
                <a href="{{ route('monitoring-stok-souvenir.index') }}"
                    class="card dash-card dash-kpi text-decoration-none text-reset">

                    <div class="dash-kpi__body">
                        <div class="dash-kpi__top">
                            <p class="dash-kpi__label">Total Stok Tersisa</p>
                            <span class="dash-kpi__icon">
                                <i class="bx bx-store"></i>
                            </span>
                        </div>

                        <p class="dash-kpi__value">
                            {{ number_format($totalStokSouvenir, 0, ',', '.') }}
                            <span class="dash-kpi__unit">unit</span>
                        </p>

                        <div class="dash-kpi__support dash-kpi__support--stack">
                            <div class="dash-meter" role="img"
                                aria-label="{{ $format1($persentaseTersedia) }}% jenis souvenir tersedia">
                                <span class="dash-meter__bar" style="width: {{ $lebarMeter }}%;"></span>
                            </div>

                            <span>
                                <strong>{{ $format1($persentaseTersedia) }}%</strong>
                                jenis tersedia
                            </span>
                        </div>
                    </div>

                </a>
            </div>

            {{-- Total Pengeluaran Souvenir --}}
            <div class="col-12 col-sm-6 col-lg-4 col-xxl">
                <a href="{{ route('operationalsouvenir.index') }}"
                    class="card dash-card dash-kpi text-decoration-none text-reset">

                    <div class="dash-kpi__body">
                        <div class="dash-kpi__top">
                            <p class="dash-kpi__label">Total Pengeluaran Souvenir</p>
                            <span class="dash-kpi__icon">
                                <i class="bx bx-transfer-alt"></i>
                            </span>
                        </div>

                        <p class="dash-kpi__value">
                            {{ number_format($totalPengeluaranSouvenir, 0, ',', '.') }}
                            <span class="dash-kpi__unit">unit</span>
                        </p>

                        <div class="dash-kpi__support">
                            Total unit souvenir yang telah dikeluarkan
                        </div>
                    </div>

                </a>
            </div>

            {{-- Total Content Plan --}}
            <div class="col-12 col-sm-6 col-lg-4 col-xxl">
                <a href="{{ route('content_plan.index') }}" class="card dash-card dash-kpi text-decoration-none text-reset">

                    <div class="dash-kpi__body">
                        <div class="dash-kpi__top">
                            <p class="dash-kpi__label">Total Content Plan</p>
                            <span class="dash-kpi__icon">
                                <i class="bx bx-notepad"></i>
                            </span>
                        </div>

                        <p class="dash-kpi__value">
                            {{ number_format($totalContentPlan, 0, ',', '.') }}
                        </p>

                        <div class="dash-kpi__support"
                            style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px 12px;">
                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--draft"></span>
                                Draft <strong>{{ $totalDraft }}</strong>
                            </span>

                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--review"></span>
                                Review <strong>{{ $totalReview }}</strong>
                            </span>

                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--approved"></span>
                                Approved <strong>{{ $totalApproved }}</strong>
                            </span>

                            <span class="dash-kpi__stat">
                                <span class="dash-dot dash-dot--published"></span>
                                Published <strong>{{ $totalPublished }}</strong>
                            </span>
                        </div>
                    </div>

                </a>
            </div>

        </div>


        {{-- ANALITIK PEGAWAI --}}
        <div class="row g-3 g-lg-4 mb-3 mb-lg-4">

            <div class="col-12 col-lg-5">
                <div class="card dash-card">
                    <div class="dash-card__header">
                        <div>
                            <h2 class="dash-card__title">Komposisi Jenis Kelamin</h2>
                            <p class="dash-card__desc">Seluruh pegawai PLN Batubara Niaga</p>
                        </div>
                    </div>

                    <div class="dash-card__body dash-card__body--center">
                        @if ($totalEmployee > 0)
                            <div class="dash-split">
                                <div class="dash-split__chart">
                                    <div id="employeeGenderChart" class="dash-chart dash-chart--donut" role="img"
                                        aria-label="Komposisi jenis kelamin: laki-laki {{ $totalLakiLaki }}, perempuan {{ $totalPerempuan }}"
                                        data-laki-laki="{{ $totalLakiLaki }}" data-perempuan="{{ $totalPerempuan }}"></div>
                                </div>

                                <div class="dash-split__info">
                                    <ul class="dash-rows">
                                        <li>
                                            <span><span class="dash-dot dash-dot--primary"></span>Laki-laki</span>
                                            <span><strong>{{ $totalLakiLaki }}</strong>
                                                ({{ $format1($persen($totalLakiLaki, $totalGender)) }}%)</span>
                                        </li>
                                        <li>
                                            <span><span class="dash-dot dash-dot--soft"></span>Perempuan</span>
                                            <span><strong>{{ $totalPerempuan }}</strong>
                                                ({{ $format1($persen($totalPerempuan, $totalGender)) }}%)</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @else
                            <div class="dash-empty">
                                <i class="bx bx-group"></i>
                                <p>Belum ada data pegawai.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="card dash-card">
                    <div class="dash-card__header">
                        <div>
                            <h2 class="dash-card__title">Distribusi Status Pegawai</h2>
                            <p class="dash-card__desc">Jumlah pegawai berdasarkan status kepegawaian</p>
                        </div>
                        <a href="{{ route('employee.index') }}" class="dash-link">Lihat pegawai</a>
                    </div>

                    <div class="dash-card__body dash-card__body--center">
                        @if (count($statusValues) > 0)
                            <div id="employeeStatusChart" class="dash-chart" role="img"
                                aria-label="Distribusi status pegawai: {{ $ringkasanStatus }}"
                                data-labels="{{ json_encode($statusLabels) }}" data-values="{{ json_encode($statusValues) }}">
                            </div>
                        @else
                            <div class="dash-empty">
                                <i class="bx bx-group"></i>
                                <p>Belum ada data status pegawai.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        {{-- MONITORING SOUVENIR DAN CONTENT PLAN --}}
        <div class="row g-3 g-lg-4 mb-3 mb-lg-4">

            <div class="col-12 col-lg-6">
                <div class="card dash-card">
                    <div class="dash-card__header">
                        <div>
                            <h2 class="dash-card__title">Persediaan Souvenir</h2>
                            <p class="dash-card__desc">Kondisi stok berdasarkan jenis souvenir</p>
                        </div>
                        <a href="{{ route('list_souvenir.index') }}" class="dash-link">Lihat inventaris</a>
                    </div>

                    <div class="dash-card__body dash-card__body--center">
                        @if ($totalJenisSouvenir > 0)
                            <div class="dash-split">
                                <div class="dash-split__chart">
                                    <div id="souvenirStockChart" class="dash-chart dash-chart--donut" role="img"
                                        aria-label="Persediaan souvenir: {{ $totalSouvenirTersedia }} jenis tersedia, {{ $totalSouvenirHabis }} jenis habis"
                                        data-tersedia="{{ $totalSouvenirTersedia }}" data-habis="{{ $totalSouvenirHabis }}">
                                    </div>
                                </div>

                                <div class="dash-split__info">
                                    <ul class="dash-rows">
                                        <li>
                                            <span class="dash-badge dash-badge--success">Tersedia</span>
                                            <span><strong>{{ $totalSouvenirTersedia }}</strong> jenis
                                                ({{ $format1($persentaseTersedia) }}%)</span>
                                        </li>
                                        <li>
                                            <span class="dash-badge dash-badge--danger">Stok habis</span>
                                            <span><strong>{{ $totalSouvenirHabis }}</strong> jenis
                                                ({{ $format1($persentaseHabis) }}%)</span>
                                        </li>
                                        <li>
                                            <span>Total jenis souvenir</span>
                                            <strong>{{ $totalJenisSouvenir }}</strong>
                                        </li>
                                        <li>
                                            <span>Total stok tersisa</span>
                                            <strong>{{ number_format($totalStokSouvenir, 0, ',', '.') }} unit</strong>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @else
                            <div class="dash-empty">
                                <i class="bx bx-package"></i>
                                <p>Belum ada data souvenir.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card dash-card">
                    <div class="dash-card__header">
                        <div>
                            <h2 class="dash-card__title">Content Plan per Status</h2>
                            <p class="dash-card__desc">Distribusi konten berdasarkan status</p>
                        </div>
                        <span class="dash-badge dash-badge--primary">{{ $totalContentPlan }} Total Konten</span>
                    </div>

                    <div class="dash-card__body dash-card__body--center">
                        @if ($totalContentPlan > 0)
                            <div id="contentPlanStatusChart" class="dash-chart" role="img"
                                aria-label="Content plan per status: draft {{ $totalDraft }}, review {{ $totalReview }}, approved {{ $totalApproved }}, published {{ $totalPublished }}"
                                data-draft="{{ $totalDraft }}" data-review="{{ $totalReview }}"
                                data-approved="{{ $totalApproved }}" data-published="{{ $totalPublished }}"></div>
                        @else
                            <div class="dash-empty">
                                <i class="bx bx-notepad"></i>
                                <p>Belum ada Content Plan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        {{-- AKTIVITAS TERBARU --}}
        <div class="row g-3 g-lg-4">

            <div class="col-12 col-lg-7">
                <div class="card dash-card">
                    <div class="dash-card__header">
                        <div>
                            <h2 class="dash-card__title">Content Plan Terbaru</h2>
                            <p class="dash-card__desc">Konten yang terakhir dijadwalkan</p>
                        </div>
                        <a href="{{ route('content_plan.index') }}" class="dash-link">Lihat semua</a>
                    </div>

                    @if ($contentPlanTerbaru->count() > 0)
                        <div class="table-responsive">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Judul Konten</th>
                                        <th scope="col" class="d-none d-md-table-cell">Jenis</th>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contentPlanTerbaru as $konten)
                                        <tr>
                                            <td class="fw-medium">{{ $konten->judul_konten }}</td>
                                            <td class="d-none d-md-table-cell dash-table__muted">{{ $konten->jenis_konten }}</td>
                                            <td class="dash-table__muted">
                                                {{ \Carbon\Carbon::parse($konten->tanggal_upload)->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                <span
                                                    class="dash-badge {{ $badgeStatus[$konten->status] ?? 'dash-badge--neutral' }}">
                                                    {{ $konten->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="dash-empty">
                            <i class="bx bx-notepad"></i>
                            <p>Belum ada Content Plan.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="card dash-card">
                    <div class="dash-card__header">
                        <div>
                            <h2 class="dash-card__title">Ulang Tahun Pegawai</h2>
                            <p class="dash-card__desc">Sisa bulan ini</p>
                        </div>
                        <span class="dash-badge dash-badge--primary">
                            {{ $sekarang->translatedFormat('F') }}
                        </span>
                    </div>

                    @if ($upcomingBirthdays->count() > 0)
                        <ul class="dash-people">
                            @foreach ($upcomingBirthdays as $employee)
                                @php $tglLahir = \Carbon\Carbon::parse($employee->tanggal_lahir)->locale('id'); @endphp
                                <li>
                                    <span class="dash-avatar">{{ strtoupper(substr($employee->nama, 0, 1)) }}</span>

                                    <div class="dash-person">
                                        <p class="dash-person__name">{{ $employee->nama }}</p>
                                        <p class="dash-person__meta">
                                            <i class="bx bx-calendar me-1"></i>{{ $tglLahir->translatedFormat('d F') }}
                                        </p>
                                    </div>

                                    @if ($tglLahir->isBirthday($sekarang))
                                        <span class="dash-badge dash-badge--primary">Hari ini</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="dash-empty">
                            <i class="bx bx-calendar-check"></i>
                            <p>Tidak ada ulang tahun yang tersisa bulan ini.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

@endsection