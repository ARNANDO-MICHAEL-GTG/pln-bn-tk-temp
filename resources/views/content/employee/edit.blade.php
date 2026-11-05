@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Employee')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card">
        <h5 class="card-header">Edit Employee</h5>

        <div class="card-body">

            {{-- Menampilkan pesan error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang kamu masukkan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('employee.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nama" class="form-label">Nama</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $data->nama) }}"
                        placeholder="Nama pegawai"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tanggal_lahir"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', $data->tanggal_lahir ? \Carbon\Carbon::parse($data->tanggal_lahir)->format('Y-m-d') : '') }}"
                    >
                </div>

                <div class="mb-4">
                    <label for="nip" class="form-label">NIP (Opsional)</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nip"
                        name="nip"
                        value="{{ old('nip', $data->nip) }}"
                        placeholder="NIP pegawai"
                    >
                </div>

                <div class="mb-4">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input
                        type="text"
                        class="form-control"
                        id="jabatan"
                        name="jabatan"
                        value="{{ old('jabatan', $data->jabatan) }}"
                        placeholder="Jabatan pegawai"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="status_pegawai" class="form-label">Status Pegawai</label>
                    <input
                        type="text"
                        class="form-control"
                        id="status_pegawai"
                        name="status_pegawai"
                        value="{{ old('status_pegawai', $data->status_pegawai) }}"
                        placeholder="Status pegawai"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select
                        class="form-select"
                        id="jenis_kelamin"
                        name="jenis_kelamin"
                    >
                        <option value="">-- Pilih Jenis Kelamin --</option>

                        <option value="L"
                            {{ old('jenis_kelamin', $data->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="P"
                            {{ old('jenis_kelamin', $data->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Email (Opsional)</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email', $data->email) }}"
                        placeholder="email@email.com"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('employee.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</div>
@endsection
