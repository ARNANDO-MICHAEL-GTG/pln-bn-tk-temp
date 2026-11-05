@extends('layouts/contentNavbarLayout')

@section('title', 'Create Employee')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card">
        <h5 class="card-header">Employee Input</h5>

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

            <form action="{{ route('employee.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="nama" class="form-label">Nama</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        placeholder="Nama pegawai"
                        value="{{ old('nama') }}"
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
                        value="{{ old('tanggal_lahir') }}"
                    >
                </div>

                <div class="mb-4">
                    <label for="nip" class="form-label">NIP (Opsional)</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nip"
                        name="nip"
                        placeholder="NIP pegawai"
                        value="{{ old('nip') }}"
                    >
                </div>

                <div class="mb-4">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input
                        type="text"
                        class="form-control"
                        id="jabatan"
                        name="jabatan"
                        placeholder="Jabatan pegawai"
                        value="{{ old('jabatan') }}"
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
                        placeholder="Status pegawai"
                        value="{{ old('status_pegawai') }}"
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
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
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
                        placeholder="email@email.com"
                        value="{{ old('email') }}"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Save
                </button>

                <a href="{{ route('employee.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</div>
@endsection
