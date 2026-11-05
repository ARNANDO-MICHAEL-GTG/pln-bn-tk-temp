@extends('layouts/contentNavbarLayout')

@section('title', 'Employee')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Employee</h5>
            <a href="{{ route('employee.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Pegawai
            </a>
        </div>

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="alert alert-success mx-4 mt-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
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

                <tbody>
                    @forelse ($data as $row)
                        <tr>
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

                            <td>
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

    </div>
</div>
@endsection
