@extends('layouts/contentNavbarLayout')

@section('title', 'Operational Souvenir')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Operational Souvenir</h5>

        <a href="{{ route('operationalsouvenir.create') }}"
            class="btn btn-primary">
            Tambah Operasional
        </a>

    </div>

{{-- FILTER --}}
<div class="card-body border-top">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('operationalsouvenir.index') }}"
        method="GET"
        class="row g-3 align-items-end">

        {{-- TANGGAL MULAI --}}
        <div class="col-md-3">
            <label for="tanggal_mulai" class="form-label">
                Tanggal Mulai
            </label>

            <input type="date"
                name="tanggal_mulai"
                id="tanggal_mulai"
                class="form-control"
                value="{{ request('tanggal_mulai') }}">
        </div>

        {{-- TANGGAL SELESAI --}}
        <div class="col-md-3">
            <label for="tanggal_selesai" class="form-label">
                Tanggal Selesai
            </label>

            <input type="date"
                name="tanggal_selesai"
                id="tanggal_selesai"
                class="form-control"
                value="{{ request('tanggal_selesai') }}">
        </div>

        {{-- PEMOHON --}}
        <div class="col-md-3">
            <label for="employee_id" class="form-label">
                Pemohon
            </label>

            <select name="employee_id"
                id="employee_id"
                class="form-select">

                <option value="">Semua Pemohon</option>

                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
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

            <select name="souvenir_id"
                id="souvenir_id"
                class="form-select">

                <option value="">Semua Souvenir</option>

                @foreach ($souvenirs as $souvenir)
                    <option value="{{ $souvenir->id }}"
                        {{ request('souvenir_id') == $souvenir->id ? 'selected' : '' }}>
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

            <a href="{{ route('operationalsouvenir.index') }}"
                class="btn btn-secondary">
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
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($data as $key => $row)

                <tr>

                    <td>{{ $key + 1 }}</td>

                    <td>{{ $row->tanggal }}</td>

                    <td>
                        {{ $row->employee->nama ?? '-' }}
                    </td>

                    <td style="max-width:250px; white-space:normal;">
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

                    <td>

                        <a href="{{ route('operationalsouvenir.edit', $row->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('operationalsouvenir.destroy', $row->id) }}"
                            method="POST"
                            style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data ini?')">
                                Delete
                            </button>

                        </form>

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

</div>

@endsection