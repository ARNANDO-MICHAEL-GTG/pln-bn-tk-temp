@extends('layouts/contentNavbarLayout')

@section('title', 'Manajemen Akun Admin')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    {{-- Pesan sukses --}}
    @if (session('success'))
      <div class="alert alert-success alert-dismissible mb-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible mb-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
      <div class="alert alert-danger mb-3">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form Tambah Admin --}}
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Tambah Akun Admin</h5>
        <small class="text-muted">
          Buat akun Admin baru untuk mengakses dashboard PLN BBN.
        </small>
      </div>

      <div class="card-body">
        <form action="{{ route('admin.management.store') }}" method="POST" autocomplete="off">
          @csrf

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}"
                placeholder="Masukkan username" maxlength="255" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                placeholder="Masukkan email" maxlength="255" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 karakter"
                required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="password_confirmation" class="form-label">
                Konfirmasi Password
              </label>
              <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                placeholder="Ulangi password" required>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="bx bx-user-plus me-1"></i>
            Tambah Admin
          </button>
        </form>
      </div>
    </div>

    {{-- Daftar Admin --}}
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Daftar Akun Admin</h5>
      </div>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th class="text-center">No.</th>
              <th>Username</th>
              <th>Email</th>
              <th class="text-center">Status</th>
              <th>Tanggal Dibuat</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>

          <tbody>
            @forelse ($admins as $admin)
                    <tr>
                      <td class="text-center">{{ $loop->iteration }}</td>
                      <td>{{ $admin->name }}</td>
                      <td>{{ $admin->email }}</td>
                      <td class="text-center">
                        <span class="badge bg-label-success">
                          Aktif
                        </span>
                      </td>
                      <td>
                        {{ $admin->created_at
              ? $admin->created_at->format('d/m/Y H:i')
              : '-' }}
                      </td>

                      <td class="text-center">
                        @if ($admin->id !== auth()->id())
                          <div class="d-flex justify-content-center gap-2">
                            {{-- Kembalikan menjadi Karyawan --}}
                            <form action="{{ route('admin.management.demote', $admin->id) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan Admin ini menjadi Karyawan?')">
                              @csrf
                              @method('PATCH')

                              <button type="submit" class="btn btn-warning btn-sm">
                                <i class="bx bx-user me-1"></i> Kembalikan
                              </button>
                            </form>

                            {{-- Hapus Admin --}}
                            <form action="{{ route('admin.management.destroy', $admin->id) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun Admin ini secara permanen?')">
                              @csrf
                              @method('DELETE')

                              <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bx bx-trash me-1"></i> Hapus
                              </button>
                            </form>
                          </div>
                        @else
                          <span class="badge bg-label-secondary">Akun Anda</span>
                        @endif
                      </td>
                    </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4">
                  Belum ada akun Admin.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Daftar Karyawan yang Disetujui --}}
    <div class="card mt-4">
      <div class="card-header">
        <h5 class="mb-0">Akun Karyawan yang Disetujui</h5>
        <small class="text-muted">
          Pilih akun Karyawan yang akan diberikan akses sebagai Admin.
        </small>
      </div>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th class="text-center">No.</th>
              <th>Username</th>
              <th>Email</th>
              <th>Tanggal Dibuat</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($approvedEmployees as $employee)
                    <tr>
                      <td class="text-center">{{ $loop->iteration }}</td>
                      <td>{{ $employee->name }}</td>
                      <td>{{ $employee->email }}</td>
                      <td>
                        {{ $employee->created_at
              ? $employee->created_at->format('d/m/Y H:i')
              : '-' }}
                      </td>
                      <td class="text-center">
                        <form action="{{ route('admin.management.promote', $employee->id) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin mengubah akun Karyawan ini menjadi Admin?')">
                          @csrf
                          @method('PATCH')

                          <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bx bx-user-check me-1"></i>
                            Jadikan Admin
                          </button>
                        </form>
                      </td>
                    </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-4">
                  Tidak ada akun Karyawan yang disetujui.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
@endsection