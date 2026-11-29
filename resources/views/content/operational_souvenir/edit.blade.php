@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Operational Souvenir')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card">

        <div class="card-header">
            <h4>Edit Operational Souvenir</h4>
        </div>

        <div class="card-body">

            {{-- Pesan error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('operationalsouvenir.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Tanggal --}}
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control @error('tanggal') is-invalid @enderror"
                        value="{{ old('tanggal', $data->tanggal) }}"
                        required
                    >

                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pemohon --}}
                <div class="mb-3">
                    <label class="form-label">Pemohon</label>

                    <select
                        name="employee_id"
                        class="form-control @error('employee_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Pemohon --</option>

                        @foreach($employees as $employee)
                            <option
                                value="{{ $employee->id }}"
                                {{ old('employee_id', $data->employee_id) == $employee->id ? 'selected' : '' }}
                            >
                                {{ $employee->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('employee_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Keperluan --}}
                <div class="mb-3">
                    <label class="form-label">Keperluan</label>

                    <textarea
                        name="keperluan"
                        class="form-control @error('keperluan') is-invalid @enderror"
                        rows="3"
                        required
                    >{{ old('keperluan', $data->keperluan) }}</textarea>

                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Souvenir --}}
                <div class="mb-3">
                    <label class="form-label">Jenis Souvenir</label>

                    <select
                        name="souvenir_id"
                        class="form-control @error('souvenir_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Souvenir --</option>

                        @foreach($souvenirs as $souvenir)
                            <option
                                value="{{ $souvenir->id }}"
                                {{ old('souvenir_id', $data->souvenir_id) == $souvenir->id ? 'selected' : '' }}
                            >
                                {{ $souvenir->nama_souvenir }}
                                (Sisa: {{ $souvenir->sisa }})
                            </option>
                        @endforeach
                    </select>

                    @error('souvenir_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jumlah --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>

                    <input
                        type="number"
                        name="jumlah"
                        min="1"
                        step="1"
                        class="form-control @error('jumlah') is-invalid @enderror"
                        value="{{ old('jumlah', $data->jumlah) }}"
                        required
                    >

                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('operationalsouvenir.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
