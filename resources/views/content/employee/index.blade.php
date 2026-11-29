@extends('layouts/contentNavbarLayout')

@section('title', 'Employee')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Data Employee</h5>

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('employee.create') }}" class="btn btn-primary">
            Tambah Employee
        </a>
    @endif
</div>

            {{-- Pesan sukses --}}
            @if (session('success'))
                <div class="alert alert-success mx-4 mt-3">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan error --}}
            @if (session('error'))
                <div class="alert alert-danger mx-4 mt-3">
                    {{ session('error') }}
                </div>
            @endif

            <div class="table-responsive text-nowrap">
                <table class="table" id="employeeTable">
                    <thead class="text-center">
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal Lahir</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Status Pegawai</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>Aksi</th>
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

    .table-responsive {
        overflow-x: auto;
        cursor: grab;
        user-select: text;
        scrollbar-width: none;
    }

    .table-responsive::-webkit-scrollbar {
        display: none;
    }

    .table-responsive.dragging {
        cursor: grabbing;
        user-select: none;
    }
</style>

                    <tbody>
                        @forelse ($data as $row)
    <tr class="employee-row">
        <td>{{ $row->nama }}</td>
                                            <td>
                                                {{ $row->tanggal_lahir
                            ? \Carbon\Carbon::parse($row->tanggal_lahir)->format('d/m/Y')
                            : '-' }}
                                            </td>

                                            <td>{{ $row->nip ?: '-' }}</td>

                                            <td>{{ $row->jabatan ?: '-' }}</td>

                                            <td>{{ $row->status_pegawai ?: '-' }}</td>

                                            <td>
                                                @if ($row->jenis_kelamin == 'L')
                                                    Laki-laki
                                                @elseif ($row->jenis_kelamin == 'P')
                                                    Perempuan
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>{{ $row->email ?: '-' }}</td>

                                           <td class="text-center">
    {{-- Tombol Detail --}}
    <button type="button" class="btn btn-primary btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#employeeDetail{{ $row->id }}">
        Detail
    </button>

    {{-- Tombol Edit dan Hapus khusus Admin --}}
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('employee.edit', $row->id) }}"
            class="btn btn-warning btn-sm">
            Edit
        </a>

        <form action="{{ route('employee.destroy', $row->id) }}"
            method="POST"
            style="display:inline;"
            onsubmit="return confirm('Yakin ingin menghapus data pegawai ini?')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger btn-sm">
                Hapus
            </button>
        </form>
    @endif
</td>
    </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada data pegawai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

            {{-- MODAL DETAIL EMPLOYEE --}}
@foreach ($data as $row)
    <div class="modal fade" id="employeeDetail{{ $row->id }}"
        tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Detail Data Pegawai</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label text-muted">Nama Pegawai</label>
                            <p class="fw-semibold">{{ $row->nama ?: '-' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">NIP</label>
                            <p class="fw-semibold">{{ $row->nip ?: '-' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Tanggal Lahir</label>
                            <p class="fw-semibold">
                                {{ $row->tanggal_lahir
                                    ? \Carbon\Carbon::parse($row->tanggal_lahir)->format('d F Y')
                                    : '-' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Jenis Kelamin</label>
                            <p class="fw-semibold">
                                @if ($row->jenis_kelamin == 'L')
                                    Laki-laki
                                @elseif ($row->jenis_kelamin == 'P')
                                    Perempuan
                                @else
                                    -
                                @endif
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Jabatan</label>
                            <p class="fw-semibold">{{ $row->jabatan ?: '-' }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted">Status Pegawai</label>
                            <p class="fw-semibold">{{ $row->status_pegawai ?: '-' }}</p>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted">Email</label>
                            <p class="fw-semibold">{{ $row->email ?: '-' }}</p>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>
@endforeach

@if ($data->count() > 5)
    <div class="text-center py-3">
        <button type="button" id="toggleEmployeeRows" class="btn btn-outline-primary btn-sm">
            Lihat Selengkapnya
        </button>
    </div>
@endif
            
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slider = document.querySelector('.table-responsive');

        const employeeRows = document.querySelectorAll('.employee-row');
const toggleButton = document.getElementById('toggleEmployeeRows');

let showAllEmployees = false;

function updateEmployeeRows() {
    employeeRows.forEach((row, index) => {
        row.style.display = (!showAllEmployees && index >= 5) ? 'none' : '';
    });

    if (toggleButton) {
        toggleButton.textContent = showAllEmployees
            ? 'Tampilkan Lebih Sedikit'
            : 'Lihat Selengkapnya';
    }
}

updateEmployeeRows();

if (toggleButton) {
    toggleButton.addEventListener('click', function () {
        showAllEmployees = !showAllEmployees;
        updateEmployeeRows();
    });
}

        if (!slider) return;

        let isDown = false;
        let isDragging = false;
        let startX = 0;
        let scrollLeft = 0;

        slider.addEventListener('mousedown', function (e) {
            if (e.button !== 0) return;

            if (e.target.closest('a, button, input, select, textarea, form')) {
                return;
            }

            isDown = true;
            isDragging = false;

            startX = e.pageX;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mousemove', function (e) {
            if (!isDown) return;

            const distance = e.pageX - startX;

            if (!isDragging && Math.abs(distance) > 5) {
                isDragging = true;
                slider.classList.add('dragging');
            }

            if (isDragging) {
                e.preventDefault();
                slider.scrollLeft = scrollLeft - distance;
            }
        });

        window.addEventListener('mouseup', function () {
            isDown = false;
            isDragging = false;
            slider.classList.remove('dragging');
        });
    });
</script>
    
@endsection