@extends('layouts/contentNavbarLayout')

@section('title', 'Edit List Souvenir')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">

            <div class="card-header">
                <h4>Edit List Souvenir</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('list_souvenir.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Souvenir</label>

                        <input type="text" name="nama_souvenir"
                            class="form-control @error('nama_souvenir') is-invalid @enderror"
                            value="{{ old('nama_souvenir', $data->nama_souvenir) }}" required>
                        @error('nama_souvenir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Perolehan</label>

                        <input type="date" name="tanggal_perolehan"
                            class="form-control @error('tanggal_perolehan') is-invalid @enderror"
                            value="{{ old('tanggal_perolehan', $data->tanggal_perolehan) }}" required>
                        @error('tanggal_perolehan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Perolehan</label>

                        <input type="number" name="harga_perolehan"
                            class="form-control @error('harga_perolehan') is-invalid @enderror"
                            value="{{ old('harga_perolehan', $data->harga_perolehan) }}" min="0" step="1" required>
                        @error('harga_perolehan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Vendor</label>

                        <input type="text" name="vendor" class="form-control @error('vendor') is-invalid @enderror"
                            value="{{ old('vendor', $data->vendor) }}" required>
                        @error('vendor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="jumlah_beli">Jumlah Beli</label>

                        {{-- min="1" disengaja: batas minimal sebenarnya divalidasi di server,
                        agar data lama yang sudah di bawah batas tetap bisa disimpan
                        saat hanya mengubah nama, tanggal, harga, atau vendor. --}}
                        <input type="number" id="jumlah_beli" name="jumlah_beli"
                            class="form-control @error('jumlah_beli') is-invalid @enderror"
                            value="{{ old('jumlah_beli', $data->jumlah_beli) }}" min="1" step="1" required
                            aria-describedby="jumlahBeliHelp">
                        @error('jumlah_beli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div id="jumlahBeliHelp" class="form-text">
                            Sudah keluar lewat operasional: <strong>{{ $totalKeluar }}</strong> unit.
                            Jumlah beli minimal: <strong>{{ $jumlahBeliMinimal }}</strong> unit
                            (sisa stok {{ $data->sisa }} + sudah keluar {{ $totalKeluar }}).
                            Batas ini diperiksa saat jumlah beli diubah.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="sisa_stok">Sisa Stok</label>

                        {{-- Hanya informasi: tanpa atribut name dan disabled, sehingga tidak ikut terkirim. --}}
                        <input type="number" id="sisa_stok" class="form-control" value="{{ $data->sisa }}" disabled
                            aria-describedby="sisaHelp">
                        <div id="sisaHelp" class="form-text">
                            Hanya informasi. Sisa stok berubah otomatis melalui Operasional Souvenir.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('list_souvenir.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection