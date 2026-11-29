@php
  $isAdmin = auth()->user()?->role === 'admin';
@endphp

<div class="modal fade" id="accountNotificationModal" tabindex="-1" aria-labelledby="accountNotificationModalLabel"
  aria-hidden="true" data-birthday-url="{{ route('notifications.birthdays') }}"
  data-is-admin="{{ $isAdmin ? 'true' : 'false' }}" @if ($isAdmin)
    data-list-url="{{ route('admin.account-approval.notifications') }}"
    data-approve-url="{{ route('admin.account-approval.approve', ['id' => '__ID__']) }}"
    data-reject-url="{{ route('admin.account-approval.reject', ['id' => '__ID__']) }}" data-csrf="{{ csrf_token() }}"
  data-delete-url="{{ route('admin.account-approval.delete', ['id' => '__ID__']) }}" @endif>
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <div>
          <h5 class="modal-title" id="accountNotificationModalLabel">
            Notifikasi
          </h5>
          <small class="text-muted">
            Informasi ulang tahun dan pemberitahuan akun
          </small>
        </div>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body">

        {{-- Notifikasi Ulang Tahun untuk Admin dan Karyawan --}}
        <div class="mb-4">
          <h6 class="mb-3">
            <i class="bx bx-cake me-1"></i>
            Ulang Tahun Pegawai
            <span class="badge bg-primary ms-1" id="birthdayTabCount">0</span>
          </h6>

          <div id="birthdayNotificationList">
            <div class="text-center py-4 text-muted">
              Memuat data ulang tahun...
            </div>
          </div>

          <div id="birthdayNotificationMessage" class="alert alert-danger d-none mt-2" role="alert">
          </div>
        </div>

        {{-- Notifikasi Persetujuan Akun khusus Admin --}}
        @if ($isAdmin)

          <hr class="my-4">

          <h6 class="mb-3">
            <i class="bx bx-user-check me-1"></i>
            Persetujuan Pendaftaran Akun
          </h6>

          <ul class="nav nav-tabs mb-4" role="tablist">

            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-panel"
                type="button" role="tab">
                Pending
                <span class="badge bg-danger ms-1" id="pendingTabCount">0</span>
              </button>
            </li>

            <li class="nav-item" role="presentation">
              <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved-panel"
                type="button" role="tab">
                Approved
                <span class="badge bg-success ms-1" id="approvedTabCount">0</span>
              </button>
            </li>

            <li class="nav-item" role="presentation">
              <button class="nav-link" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejected-panel"
                type="button" role="tab">
                Rejected
                <span class="badge bg-secondary ms-1" id="rejectedTabCount">0</span>
              </button>
            </li>

          </ul>

          <div id="accountNotificationMessage" class="alert alert-danger d-none" role="alert">
          </div>

          <div class="tab-content">

            <div class="tab-pane fade show active" id="pending-panel" role="tabpanel">
              <div id="pendingAccountList">
                <div class="text-center py-4 text-muted">
                  Memuat data...
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="approved-panel" role="tabpanel">
              <div id="approvedAccountList">
                <div class="text-center py-4 text-muted">
                  Memuat data...
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="rejected-panel" role="tabpanel">
              <div id="rejectedAccountList">
                <div class="text-center py-4 text-muted">
                  Memuat data...
                </div>
              </div>
            </div>

          </div>

        @endif

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
          Tutup
        </button>
      </div>

    </div>
  </div>
</div>