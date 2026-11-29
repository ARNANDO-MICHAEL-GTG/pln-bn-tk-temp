@extends('layouts/contentNavbarLayout')

@section('title', 'Operational Souvenir')

@section('content')

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">Operational Souvenir</h5>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('operationalsouvenir.create') }}" class="btn btn-primary">
                    Tambah Operasional
                </a>
            @endif

        </div>

        {{-- FILTER --}}
        <div class="card-body border-top">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('operationalsouvenir.index') }}" method="GET" class="row g-3 align-items-end">

                {{-- TANGGAL MULAI --}}
                <div class="col-md-3">
                    <label for="tanggal_mulai" class="form-label">
                        Tanggal Mulai
                    </label>

                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                        value="{{ request('tanggal_mulai') }}">
                </div>

                {{-- TANGGAL SELESAI --}}
                <div class="col-md-3">
                    <label for="tanggal_selesai" class="form-label">
                        Tanggal Selesai
                    </label>

                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                        value="{{ request('tanggal_selesai') }}">
                </div>

                {{-- PEMOHON --}}
                <div class="col-md-3">
                    <label for="employee_id" class="form-label">
                        Pemohon
                    </label>

                    <select name="employee_id" id="employee_id" class="form-select">

                        <option value="">Semua Pemohon</option>

                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->nama }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- NAMA SOUVENIR --}}
                <div class="col-md-3">
                    <label for="souvenir_id" class="form-label">
                        Nama Souvenir
                    </label>

                    <select name="souvenir_id" id="souvenir_id" class="form-select">

                        <option value="">Semua Souvenir</option>

                        @foreach ($souvenirs as $souvenir)
                            <option value="{{ $souvenir->id }}" {{ request('souvenir_id') == $souvenir->id ? 'selected' : '' }}>
                                {{ $souvenir->nama_souvenir }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- TOMBOL --}}
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('operationalsouvenir.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>
        </div>


        <div class="table-responsive text-nowrap">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Keperluan</th>
                        <th>Nama Souvenir</th>
                        <th>Jumlah</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($data as $key => $row)

                        <tr class="operational-souvenir-row">

                            <td>{{ $key + 1 }}</td>

                            <td>{{ $row->tanggal }}</td>

                            <td>
                                {{ $row->employee->nama ?? '-' }}
                            </td>

                            <td style="min-width:220px; max-width:220px; white-space:normal;">
                                {{ $row->keperluan }}
                            </td>

                            <td>
                                <span class="badge bg-label-info">
                                    {{ $row->souvenir->nama_souvenir ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-label-primary">
                                    {{ $row->jumlah }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2 flex-nowrap">

                                    {{-- Tombol Detail --}}
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#operationalDetail{{ $row->id }}">
                                        Detail
                                    </button>

                                    {{-- Edit dan Delete khusus Admin --}}
                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('operationalsouvenir.edit', $row->id) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('operationalsouvenir.destroy', $row->id) }}" method="POST"
                                            class="m-0">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin hapus data ini?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">
                                Data operasional souvenir belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- MODAL DETAIL OPERATIONAL SOUVENIR --}}
        @foreach ($data as $row)
            <div class="modal fade" id="operationalDetail{{ $row->id }}" tabindex="-1" aria-hidden="true">

                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Detail Operasional Souvenir</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Tanggal Operasional</label>
                                    <p class="fw-semibold">
                                        {{ $row->tanggal
                ? \Carbon\Carbon::parse($row->tanggal)->format('d F Y')
                : '-' }}
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Nama Pemohon</label>
                                    <p class="fw-semibold">
                                        {{ $row->employee->nama ?? '-' }}
                                    </p>
                                </div>

                                <div class="col-12">
                                    <label class="form-label text-muted mb-2">Keperluan</label>

                                    <div class="p-3 rounded text-start"
                                        style="
                                                                                                                                                                                    background-color: #f5f7fa;
                                                                                                                                                                                    border: 1px solid #e5e9ef;
                                                                                                                                                                                    text-align: left !important;
                                                                                                                                                                                    white-space: pre-wrap;
                                                                                                                                                                                    overflow-wrap: anywhere;
                                                                                                                                                                                    line-height: 1.7;
                                                                                                                                                                                    color: #566a7f;
                                                                                                                                                                                    min-height: 60px;
                                                                                                                                                                                ">
                                        {{ $row->keperluan ?: '-' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Nama Souvenir</label>
                                    <p class="fw-semibold">
                                        {{ $row->souvenir->nama_souvenir ?? '-' }}
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Jumlah Dikeluarkan</label>
                                    <p class="fw-semibold">
                                        {{ $row->jumlah }} unit
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

        @if ($data->count() > 5)
            <div class="text-center py-3">
                <button type="button" id="toggleOperationalSouvenirRows" class="btn btn-outline-primary btn-sm">
                    Lihat Selengkapnya
                </button>
            </div>
        @endif

    </div>

    <style>
        .table thead th {
            background-color: #DCE7F3 !important;
            color: #24558A !important;
            text-align: center !important;
            vertical-align: middle !important;
            font-weight: 600;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const operationalRows = document.querySelectorAll('.operational-souvenir-row');
            const toggleButton = document.getElementById('toggleOperationalSouvenirRows');

            let showAllOperational = false;

            function updateOperationalRows() {
                operationalRows.forEach((row, index) => {
                    row.style.display = (!showAllOperational && index >= 5) ? 'none' : '';
                });

                if (toggleButton) {
                    toggleButton.textContent = showAllOperational
                        ? 'Tampilkan Lebih Sedikit'
                        : 'Lihat Selengkapnya';
                }
            }

            updateOperationalRows();

            if (toggleButton) {
                toggleButton.addEventListener('click', function () {
                    showAllOperational = !showAllOperational;
                    updateOperationalRows();
                });
            }
        });
    </script>

@endsection