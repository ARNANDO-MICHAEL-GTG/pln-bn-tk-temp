@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - PLN Batubara Niaga')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    {{-- HEADER DASHBOARD --}}
    <div class="card border-0 shadow-sm mb-6"
         style="background: linear-gradient(110deg, #142D4E, #24558A);">
        <div class="card-body p-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-white text-primary mb-3">
                        INTERNAL DASHBOARD
                    </span>

                    <h3 class="text-white mb-2">
                        Dashboard Monitoring
                    </h3>

                    <p class="text-white mb-0 opacity-75">
                        PLN Batubara Niaga
                        <br>
                        Ringkasan informasi pegawai, persediaan souvenir,
                        dan pengelolaan content plan.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-4 mt-md-0">
                    <div class="text-white opacity-75 mb-1">
                        Hari ini
                    </div>

                    <h5 class="text-white mb-0">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </h5>
                </div>
            </div>
        </div>
    </div>

    
{{-- KPI EMPLOYEE --}}
<div class="row g-4 mb-5">

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <p class="text-body-secondary mb-2">
                            Total Employee
                        </p>

                        <h3 class="mb-1">
                            {{ number_format($totalEmployee, 0, ',', '.') }}
                        </h3>

                        <small class="text-body-secondary">
                            Seluruh data pegawai
                        </small>
                    </div>

                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-group fs-3"></i>
                        </span>
                    </div>

                </div>

                <div class="mt-3">
                    <a href="{{ route('employee.index') }}"
                       class="btn btn-sm btn-outline-primary">
                        Lihat Employee
                        <i class="bx bx-right-arrow-alt ms-1"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>


{{-- EMPLOYEE OVERVIEW --}}
<div class="card border-0 shadow-sm mb-5">

    <div class="card-header">
        <h5 class="mb-1">Employee Overview</h5>
        <small class="text-body-secondary">
            Komposisi dan distribusi pegawai PLN Batubara Niaga
        </small>
    </div>

    <div class="card-body">

        <div class="row g-4">

           {{-- KOMPOSISI JENIS KELAMIN --}}
            <div class="col-12 col-lg-6">

            <h6 class="mb-3">Komposisi Jenis Kelamin</h6>

            <div
                id="employeeGenderChart"
                data-laki-laki="{{ $totalLakiLaki }}"
                data-perempuan="{{ $totalPerempuan }}"
            ></div>

            <div class="d-flex justify-content-center gap-4 mt-3">
                <div>
                     <span class="badge me-1" style="background-color: #696CFF;"> </span>
                    Laki-laki: <strong>{{ $totalLakiLaki }}</strong>
                </div>

                <div>
                    <span class="badge me-1" style="background-color: #D66AA8;"> </span>
                    Perempuan: <strong>{{ $totalPerempuan }}</strong>
                </div>
            </div>
</div>


            {{-- DISTRIBUSI STATUS PEGAWAI --}}
            <div class="col-12 col-lg-6">

                <h6 class="mb-4">Distribusi Status Pegawai</h6>

                @forelse ($distribusiStatusPegawai as $status)

                    @php
                        $persentaseStatus = $totalEmployee > 0
                            ? ($status->total / $totalEmployee) * 100
                            : 0;
                    @endphp

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $status->status_pegawai ?: 'Belum diisi' }}</span>

                            <strong>
                                {{ $status->total }} Pegawai
                            </strong>
                        </div>

                        <div class="progress" style="height: 12px;">
                            <div
                                class="progress-bar bg-success"
                                role="progressbar"
                                style="width: {{ $persentaseStatus }}%">
                            </div>
                        </div>

                        <small class="text-body-secondary">
                            {{ number_format($persentaseStatus, 1) }}%
                        </small>

                    </div>

                @empty

                    <p class="text-body-secondary">
                        Belum ada data status pegawai.
                    </p>

                @endforelse

            </div>

        </div>

    </div>
</div>
    
{{-- SOUVENIR INVENTORY MONITORING --}}
<div class="card border-0 shadow-sm mb-5">

    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1">Souvenir Inventory Monitoring</h5>
            <small class="text-body-secondary">
                Monitoring kondisi persediaan souvenir
            </small>
        </div>

        <a href="{{ route('list_souvenir.index') }}"
           class="btn btn-sm btn-outline-primary">
            Lihat Inventaris
        </a>
    </div>

    <div class="card-body">

        {{-- RINGKASAN STOK --}}
        <div class="row g-3 mb-4">

            <div class="col-12 col-md-4">
                <div class="p-3 rounded bg-label-primary h-100">
                    <small class="d-block mb-2">
                        Total Jenis Souvenir
                    </small>
                    <h3 class="mb-0">
                        {{ $totalJenisSouvenir }}
                    </h3>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="p-3 rounded bg-label-success h-100">
                    <small class="d-block mb-2">
                        Jenis Souvenir Tersedia
                    </small>
                    <h3 class="mb-0">
                        {{ $totalSouvenirTersedia }}
                    </h3>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="p-3 rounded bg-label-danger h-100">
                    <small class="d-block mb-2">
                        Jenis Souvenir Habis
                    </small>
                    <h3 class="mb-0">
                        {{ $totalSouvenirHabis }}
                    </h3>
                </div>
            </div>

        </div>

        {{-- TOTAL STOK --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-medium">
                    Total Stok Tersisa
                </span>

                <h4 class="mb-0 text-primary">
                    {{ number_format($totalStokSouvenir, 0, ',', '.') }}
                    <small class="fs-6 text-body-secondary">unit</small>
                </h4>
            </div>

            @php
                $persentaseTersedia = $totalJenisSouvenir > 0
                    ? ($totalSouvenirTersedia / $totalJenisSouvenir) * 100
                    : 0;
            @endphp

            <div class="progress" style="height: 14px;">
                <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    style="width: {{ $persentaseTersedia }}%;"
                    aria-valuenow="{{ $persentaseTersedia }}"
                    aria-valuemin="0"
                    aria-valuemax="100">
                </div>
            </div>

            <small class="text-body-secondary">
                {{ number_format($persentaseTersedia, 1) }}%
                jenis souvenir masih memiliki stok
            </small>
        </div>

        <hr>

        {{-- KONDISI PERSEDIAAN --}}
        <h6 class="mb-3">Kondisi Persediaan</h6>

        <div class="d-flex justify-content-between mb-2">
            <span>
                <span class="badge bg-label-success me-2">Tersedia</span>
                {{ $totalSouvenirTersedia }} jenis
            </span>
            <span class="fw-medium">
                {{ number_format($persentaseTersedia, 1) }}%
            </span>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span>
                <span class="badge bg-label-danger me-2">Stok Habis</span>
                {{ $totalSouvenirHabis }} jenis
            </span>
            <span class="fw-medium">
                {{ number_format(100 - $persentaseTersedia, 1) }}%
            </span>
        </div>

        <div class="progress" style="height: 12px;">
            <div
                class="progress-bar bg-success"
                style="width: {{ $persentaseTersedia }}%">
            </div>

            <div
                class="progress-bar bg-danger"
                style="width: {{ 100 - $persentaseTersedia }}%">
            </div>
        </div>

    </div>
</div>


    {{-- JUDUL BAGIAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-1">Overview</h5>
            <small class="text-body-secondary">
                Ringkasan aktivitas dan informasi terkini
            </small>
        </div>
    </div>

    
{{-- CONTENT PLAN ANALYTICS --}}
<div class="card border-0 shadow-sm mb-5">

    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1">Content Plan Analytics</h5>
            <small class="text-body-secondary">
                Distribusi konten berdasarkan status
            </small>
        </div>

        <span class="badge bg-label-primary">
            {{ $totalContentPlan }} Total Konten
        </span>
    </div>

    <div class="card-body">

        @php
            $totalKonten = max($totalContentPlan, 1);
        @endphp

        {{-- DRAFT --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-medium">Draft</span>
                <span class="text-body-secondary">{{ $totalDraft }} Konten</span>
            </div>

            <div class="progress" style="height: 12px;">
                <div class="progress-bar bg-secondary"
                     role="progressbar"
                     style="width: {{ ($totalDraft / $totalKonten) * 100 }}%">
                </div>
            </div>
        </div>

        {{-- REVIEW --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-medium">Review</span>
                <span class="text-body-secondary">{{ $totalReview }} Konten</span>
            </div>

            <div class="progress" style="height: 12px;">
                <div class="progress-bar bg-warning"
                     role="progressbar"
                     style="width: {{ ($totalReview / $totalKonten) * 100 }}%">
                </div>
            </div>
        </div>

        {{-- APPROVED --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-medium">Approved</span>
                <span class="text-body-secondary">{{ $totalApproved }} Konten</span>
            </div>

            <div class="progress" style="height: 12px;">
                <div class="progress-bar bg-info"
                     role="progressbar"
                     style="width: {{ ($totalApproved / $totalKonten) * 100 }}%">
                </div>
            </div>
        </div>

        {{-- PUBLISHED --}}
        <div>
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-medium">Published</span>
                <span class="text-body-secondary">{{ $totalPublished }} Konten</span>
            </div>

            <div class="progress" style="height: 12px;">
                <div class="progress-bar bg-success"
                     role="progressbar"
                     style="width: {{ ($totalPublished / $totalKonten) * 100 }}%">
                </div>
            </div>
        </div>

    </div>
</div>

    <div class="row g-4 align-items-stretch">

        {{-- EMPLOYEE --}}
        <div class="col-12 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">

                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-cake fs-4"></i>
                            </span>
                        </div>

                        <div>
                            <h5 class="mb-1">Employee</h5>
                            <small class="text-body-secondary">
                                Upcoming Birthdays
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-body-secondary">
                            Ulang tahun bulan ini
                        </span>

                        <span class="badge bg-label-primary">
                            {{ \Carbon\Carbon::now()->translatedFormat('F') }}
                        </span>
                    </div>

                    @forelse ($upcomingBirthdays as $employee)

                        <div class="d-flex align-items-center mb-4">

                            <div class="avatar me-3">
                                <span class="avatar-initial rounded-circle bg-label-primary">
                                    {{ strtoupper(substr($employee->nama, 0, 1)) }}
                                </span>
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    {{ $employee->nama }}
                                </h6>

                                <small class="text-body-secondary">
                                    <i class="bx bx-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($employee->tanggal_lahir)->translatedFormat('d F') }}
                                </small>
                            </div>

                        </div>

                    @empty

                        <div class="text-center py-5">
                            <i class="bx bx-calendar-check fs-1 text-muted"></i>

                            <p class="text-body-secondary mt-2 mb-0">
                                Tidak ada ulang tahun yang tersisa bulan ini.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>
        </div>


        {{-- SOUVENIR --}}
        <div class="col-12 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">

                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-package fs-4"></i>
                            </span>
                        </div>

                        <div>
                            <h5 class="mb-1">Souvenir</h5>
                            <small class="text-body-secondary">
                                Inventory Monitoring
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-body d-flex flex-column">

                    <div class="p-3 rounded bg-label-primary mb-3">
                        <small class="d-block mb-1">
                            Jenis Souvenir
                        </small>

                        <h3 class="mb-0">
                            {{ $totalJenisSouvenir }}
                        </h3>
                    </div>

                    <div class="p-3 rounded bg-label-success mb-3">
                        <small class="d-block mb-1">
                            Total Stok Tersisa
                        </small>

                        <h3 class="mb-0">
                            {{ number_format($totalStokSouvenir, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="p-3 rounded bg-label-danger mb-4">
                        <small class="d-block mb-1">
                            Jenis Souvenir Stok Habis
                        </small>

                        <h3 class="mb-0">
                            {{ $totalSouvenirHabis }}
                        </h3>
                    </div>

                    <div class="mt-auto">
                        <a href="{{ route('list_souvenir.index') }}"
                           class="btn btn-outline-primary w-100">
                            <i class="bx bx-package me-1"></i>
                            Lihat Daftar Souvenir
                        </a>
                    </div>

                </div>
            </div>
        </div>


        {{-- CONTENT PLAN --}}
        <div class="col-12 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">

                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-notepad fs-4"></i>
                            </span>
                        </div>

                        <div>
                            <h5 class="mb-1">Content Plan</h5>
                            <small class="text-body-secondary">
                                Content Monitoring
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-body d-flex flex-column">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-body-secondary">
                            Total Konten
                        </span>

                        <h3 class="mb-0">
                            {{ $totalContentPlan }}
                        </h3>
                    </div>

                    {{-- STATUS CONTENT --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>
                            <span class="badge bg-label-secondary me-2">Draft</span>
                        </span>
                        <h5 class="mb-0">{{ $totalDraft }}</h5>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>
                            <span class="badge bg-label-warning me-2">Review</span>
                        </span>
                        <h5 class="mb-0">{{ $totalReview }}</h5>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>
                            <span class="badge bg-label-info me-2">Approved</span>
                        </span>
                        <h5 class="mb-0">{{ $totalApproved }}</h5>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span>
                            <span class="badge bg-label-success me-2">Published</span>
                        </span>
                        <h5 class="mb-0">{{ $totalPublished }}</h5>
                    </div>

                    <hr>

                    {{-- KONTEN TERBARU --}}
                    <h6 class="mb-3">
                        <i class="bx bx-time-five me-1"></i>
                        Konten Terbaru
                    </h6>

                    @forelse ($contentPlanTerbaru as $konten)

                        <div class="mb-3">

                            <div class="d-flex justify-content-between align-items-start gap-2">

                                <div class="flex-grow-1">
                                    <p class="mb-1 fw-medium">
                                        {{ $konten->judul_konten }}
                                    </p>

                                    <small class="text-body-secondary">
                                        {{ \Carbon\Carbon::parse($konten->tanggal_upload)->format('d/m/Y') }}
                                    </small>
                                </div>

                                <span class="badge
                                    @if ($konten->status === 'Draft') bg-label-secondary
                                    @elseif ($konten->status === 'Review') bg-label-warning
                                    @elseif ($konten->status === 'Approved') bg-label-info
                                    @elseif ($konten->status === 'Published') bg-label-success
                                    @else bg-label-secondary
                                    @endif">
                                    {{ $konten->status }}
                                </span>

                            </div>

                        </div>

                    @empty

                        <p class="text-body-secondary">
                            Belum ada Content Plan.
                        </p>

                    @endforelse

                    <div class="mt-auto pt-2">
                        <a href="{{ route('content_plan.index') }}"
                           class="btn btn-outline-primary w-100">
                            <i class="bx bx-right-arrow-alt me-1"></i>
                            Lihat Content Plan
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('page-script')
    @vite('resources/assets/js/dashboards-analytics.js')
@endsection