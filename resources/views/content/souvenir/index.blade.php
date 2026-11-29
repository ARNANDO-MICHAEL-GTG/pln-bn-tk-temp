@extends('layouts/contentNavbarLayout')

@section('title', 'List Souvenir')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">List Souvenir</h5>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('list_souvenir.create') }}" class="btn btn-primary">
                    Tambah Souvenir
                </a>
            @endif

        </div>

        <div class="table-responsive text-nowrap">

            <table class="table table-bordered">

                <thead class="text-center" style="background-color: #DCE7F3;">
                    <tr>
                        <th>No</th>
                        <th>Nama Souvenir</th>
                        <th>Tanggal Perolehan</th>
                        <th>Harga Perolehan</th>
                        <th>Vendor</th>
                        <th>Jumlah Beli</th>
                        <th>Sisa Stok</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <style>
                    .table thead th {
                        background-color: #DCE7F3 !important;
                        color: #24558A !important;
                        text-align: center !important;
                        vertical-align: middle !important;
                        font-weight: 600;
                    }
                </style>

                <style>
                    .table thead th {
                        background-color: #DCE7F3 !important;
                        color: #24558A !important;
                        text-align: center !important;
                        vertical-align: middle !important;
                        font-weight: 600;
                    }
                </style>

                <tbody>

                    @forelse($data as $key => $row)

                        <tr class="list-souvenir-row">

                            <td>{{ $key + 1 }}</td>

                            <td>{{ $row->nama_souvenir }}</td>

                            <td>{{ $row->tanggal_perolehan }}</td>

                            <td>
                                Rp {{ number_format($row->harga_perolehan, 0, ',', '.') }}
                            </td>

                            <td>{{ $row->vendor }}</td>

                            <td>
                                <span class="badge bg-label-primary">
                                    {{ $row->jumlah_beli }}
                                </span>
                            </td>

                            <td>

                                @if($row->sisa > 10)

                                    <span class="badge bg-label-success">
                                        {{ $row->sisa }}
                                    </span>

                                @elseif($row->sisa > 0)

                                    <span class="badge bg-label-warning">
                                        {{ $row->sisa }}
                                    </span>

                                @else

                                    <span class="badge bg-label-danger">
                                        Habis
                                    </span>

                                @endif

                            </td>

                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1 flex-nowrap">

                                    {{-- Tombol Detail --}}
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#souvenirDetail{{ $row->id }}">
                                        Detail
                                    </button>

                                    {{-- Edit dan Delete khusus Admin --}}
                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('list_souvenir.edit', $row->id) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('list_souvenir.destroy', $row->id) }}" method="POST" class="m-0">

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

                            <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="text-center">
                                Data souvenir belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- MODAL DETAIL LIST SOUVENIR --}}
        @foreach ($data as $row)
            <div class="modal fade" id="souvenirDetail{{ $row->id }}" tabindex="-1" aria-hidden="true">

                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Detail Data Souvenir</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Nama Souvenir</label>
                                    <p class="fw-semibold">{{ $row->nama_souvenir ?: '-' }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Vendor</label>
                                    <p class="fw-semibold">{{ $row->vendor ?: '-' }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Tanggal Perolehan</label>
                                    <p class="fw-semibold">
                                        {{ $row->tanggal_perolehan
                ? \Carbon\Carbon::parse($row->tanggal_perolehan)->format('d F Y')
                : '-' }}
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Harga Perolehan</label>
                                    <p class="fw-semibold">
                                        Rp {{ number_format($row->harga_perolehan, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Jumlah Beli</label>
                                    <p class="fw-semibold">{{ $row->jumlah_beli }} unit</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Sisa Stok</label>
                                    <p class="fw-semibold">
                                        @if ($row->sisa > 10)
                                            <span class="badge bg-label-success">
                                                {{ $row->sisa }} unit — Tersedia
                                            </span>
                                        @elseif ($row->sisa > 0)
                                            <span class="badge bg-label-warning">
                                                {{ $row->sisa }} unit — Stok Menipis
                                            </span>
                                        @else
                                            <span class="badge bg-label-danger">
                                                Habis
                                            </span>
                                        @endif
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
                <button type="button" id="toggleListSouvenirRows" class="btn btn-outline-primary btn-sm">
                    Lihat Selengkapnya
                </button>
            </div>
        @endif

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const souvenirRows = document.querySelectorAll('.list-souvenir-row');
            const toggleButton = document.getElementById('toggleListSouvenirRows');

            let showAllSouvenir = false;

            function updateSouvenirRows() {
                souvenirRows.forEach((row, index) => {
                    row.style.display = (!showAllSouvenir && index >= 5) ? 'none' : '';
                });

                if (toggleButton) {
                    toggleButton.textContent = showAllSouvenir
                        ? 'Tampilkan Lebih Sedikit'
                        : 'Lihat Selengkapnya';
                }
            }

            updateSouvenirRows();

            if (toggleButton) {
                toggleButton.addEventListener('click', function () {
                    showAllSouvenir = !showAllSouvenir;
                    updateSouvenirRows();
                });
            }
        });
    </script>

@endsection