@extends('layouts/contentNavbarLayout')

@section('title', 'Monitoring Stok Souvenir')

@section('content')

  <div class="mb-4">
    <h4 class="mb-1">Monitoring Stok Souvenir</h4>
    <p class="text-muted mb-0">
      Pantau jumlah pengadaan, pengeluaran, dan sisa stok souvenir.
    </p>
  </div>

  {{-- RINGKASAN STOK --}}
  <div class="row g-3 mb-4">

    <div class="col-12 col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <p class="text-muted mb-1">Total Jenis Souvenir</p>
          <h3 class="mb-0">
            {{ number_format($totalJenisSouvenir, 0, ',', '.') }}
            <small class="fs-6 text-muted">jenis</small>
          </h3>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <p class="text-muted mb-1">Total Stok Tersisa</p>
          <h3 class="mb-0">
            {{ number_format($totalStokTersisa, 0, ',', '.') }}
            <small class="fs-6 text-muted">unit</small>
          </h3>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <p class="text-muted mb-1">Total Souvenir Keluar</p>
          <h3 class="mb-0">
            {{ number_format($totalSouvenirKeluar, 0, ',', '.') }}
            <small class="fs-6 text-muted">unit</small>
          </h3>
        </div>
      </div>
    </div>

  </div>

  {{-- TABEL MONITORING --}}
  <div class="card">

    <div class="card-header">
      <h5 class="mb-0">Detail Monitoring Stok</h5>
    </div>

    <div class="table-responsive">

      <table class="table table-bordered mb-0">

        <thead>
          <tr>
            <th>No</th>
            <th>Nama Souvenir</th>
            <th>Stok Pengadaan</th>
            <th>Sudah Keluar</th>
            <th>Sisa Stok</th>
            <th>Status Ketersediaan</th>
          </tr>
        </thead>

        <tbody>

          @forelse ($souvenirs as $key => $row)

            @php
              $totalKeluar = (int) ($totalKeluarPerSouvenir[$row->id] ?? 0);
            @endphp

            <tr>
              <td>{{ $key + 1 }}</td>

              <td>{{ $row->nama_souvenir }}</td>

              <td class="text-center">
                <span class="badge bg-label-primary">
                  {{ number_format($row->jumlah_beli, 0, ',', '.') }}
                </span>
              </td>

              <td class="text-center">
                {{ number_format($totalKeluar, 0, ',', '.') }}
              </td>

              <td class="text-center">
                {{ number_format($row->sisa, 0, ',', '.') }}
              </td>

              <td class="text-center">
                @if ($row->sisa > 10)
                  <span class="badge bg-label-success">Tersedia</span>
                @elseif ($row->sisa > 0)
                  <span class="badge bg-label-warning">Stok Menipis</span>
                @else
                  <span class="badge bg-label-danger">Habis</span>
                @endif
              </td>
            </tr>

          @empty

            <tr>
              <td colspan="6" class="text-center py-4">
                Data souvenir belum tersedia
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>
  </div>

@endsection