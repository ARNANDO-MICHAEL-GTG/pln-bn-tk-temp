@extends('layouts/contentNavbarLayout')

@section('title', 'Content Plan')

@section('content')

    <div class="card mb-4">

        {{-- HEADER --}}
        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">Content Plan</h5>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('content_plan.create') }}" class="btn btn-primary">
                    Tambah Content Plan
                </a>
            @endif

        </div>

    </div>


    {{-- FILTER --}}
    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>
        @endif

        <form action="{{ route('content_plan.index') }}" method="GET" class="row g-3 align-items-end">

            {{-- FILTER STATUS --}}
            <div class="col-md-4">

                <label for="status" class="form-label">
                    Status
                </label>

                <select name="status" id="status" class="form-select">

                    <option value="">
                        Semua Status
                    </option>

                    <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="Review" {{ request('status') == 'Review' ? 'selected' : '' }}>
                        Review
                    </option>

                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="Published" {{ request('status') == 'Published' ? 'selected' : '' }}>
                        Published
                    </option>

                </select>

            </div>

            <div class="col-md-4">

                <label for="tanggal_mulai" class="form-label">
                    Tanggal Mulai
                </label>

                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                    value="{{ request('tanggal_mulai') }}">

            </div>

            <div class="col-md-4">

                <label for="tanggal_selesai" class="form-label">
                    Tanggal Selesai
                </label>

                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                    value="{{ request('tanggal_selesai') }}">

            </div>


            {{-- FILTER JENIS KONTEN --}}
            <div class="col-md-4">

                <label for="jenis_konten" class="form-label">
                    Jenis Konten
                </label>

                <select name="jenis_konten" id="jenis_konten" class="form-select">

                    <option value="">
                        Semua Jenis Konten
                    </option>

                    <option value="Single" {{ request('jenis_konten') == 'Single' ? 'selected' : '' }}>
                        Single
                    </option>

                    <option value="Carousel" {{ request('jenis_konten') == 'Carousel' ? 'selected' : '' }}>
                        Carousel
                    </option>

                </select>

            </div>

            {{-- FILTER JUDUL KONTEN --}}
            <div class="col-md-4">

                <label for="judul_konten" class="form-label">
                    Cari Judul Konten
                </label>

                <input type="text" name="judul_konten" id="judul_konten" class="form-control"
                    placeholder="Masukkan judul konten" value="{{ request('judul_konten') }}">

            </div>


            {{-- BUTTON --}}
            <div class="col-md-auto">

                <button type="submit" class="btn btn-primary">
                    Filter
                </button>

                <a href="{{ route('content_plan.index') }}" class="btn btn-secondary">
                    Reset
                </a>

            </div>

        </form>

    </div>



    {{-- TABLE --}}
    <style>
        .content-plan-table {
            width: 100%;
            min-width: 1460px;
            table-layout: fixed;
            margin-bottom: 0;
        }

        .content-plan-table th,
        .content-plan-table td {
            padding: 14px 12px;
            vertical-align: middle;
        }

        .content-plan-table th {
            white-space: normal;
            text-align: center;
            vertical-align: middle;
            background-color: #DCE7F3 !important;
            color: #24558A !important;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.5;
        }

        .content-plan-preview {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            overflow-wrap: break-word;
            line-height: 1.5;
        }

        .btn-detail-content {
            display: inline-block;
            margin-top: 7px;
            padding: 0;
            border: none;
            background: none;
            color: #2164ad;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-detail-content:hover {
            text-decoration: underline;
        }

        .content-plan-table .col-date {
            width: 115px;
            white-space: nowrap;
        }

        .content-plan-table .col-time {
            width: 90px;
            white-space: nowrap;
        }

        .content-plan-table .col-type {
            width: 110px;
        }

        .content-plan-table .col-title {
            width: 180px;
            overflow-wrap: break-word;
        }

        .content-plan-table .col-draft {
            width: 110px;
            text-align: center;
        }

        .content-plan-table .col-caption {
            width: 300px;
            vertical-align: top;
            line-height: 1.55;
            overflow-wrap: break-word;
            word-break: normal;
        }

        .content-plan-table .col-feedback {
            width: 300px;
            vertical-align: top;
            line-height: 1.55;
            overflow-wrap: break-word;
            word-break: normal;
        }

        .content-plan-table .col-status {
            width: 110px;
        }

        .content-plan-table .col-action {
            width: 170px;
            white-space: nowrap;
        }

        .content-plan-table .text-long {
            padding-top: 16px;
            padding-bottom: 16px;
        }
    </style>

    <div class="table-responsive mt-3">

        <table class="table table-bordered content-plan-table">

            <colgroup>
                <col class="col-date">
                <col class="col-time">
                <col class="col-type">
                <col class="col-title">
                <col class="col-draft">
                <col class="col-caption">
                <col class="col-feedback">
                <col class="col-status">
                <col class="col-action">
            </colgroup>

            <thead>
                <tr>
                    <th>Tanggal Upload</th>
                    <th>Jam Upload</th>
                    <th>Jenis Konten</th>
                    <th>Judul Konten</th>
                    <th>Link Draft</th>
                    <th>Caption</th>
                    <th>Feedback</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($data as $row)

                        <tr class="content-plan-row">
                            {{-- TANGGAL --}}
                            <td>
                                {{ $row->tanggal_upload }}
                            </td>

                            {{-- JAM --}}
                            <td>
                                {{ $row->time_upload }}
                            </td>

                            {{-- JENIS KONTEN --}}
                            <td>
                                <span class="badge bg-label-info">
                                    {{ $row->jenis_konten }}
                                </span>
                            </td>

                            {{-- JUDUL --}}
                            <td>
                                {{ $row->judul_konten }}
                            </td>

                            {{-- LINK DRAFT --}}
                            <td class="text-center">
                                <a href="{{ $row->link_draft }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Open Draft
                                </a>
                            </td>

                            {{-- CAPTION --}}
                            <td class="col-caption text-long">

                                <div class="content-plan-preview">
                                    {{ $row->caption }}
                                </div>

                                @if(strlen($row->caption ?? '') > 150)
                                    <button type="button" class="btn-detail-content" data-bs-toggle="modal"
                                        data-bs-target="#contentDetailModal" data-title="Caption" data-content="{{ $row->caption }}">
                                        Lihat selengkapnya
                                    </button>
                                @endif

                            </td>


                            {{-- FEEDBACK --}}
                            <td class="col-feedback text-long">

                                <div class="content-plan-preview">
                                    {{ $row->feedback }}
                                </div>

                                @if(strlen($row->feedback ?? '') > 150)
                                    <button type="button" class="btn-detail-content" data-bs-toggle="modal"
                                        data-bs-target="#contentDetailModal" data-title="Feedback" data-content="{{ $row->feedback }}">
                                        Lihat selengkapnya
                                    </button>
                                @endif

                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($row->status == 'Draft')

                                    <span class="badge bg-label-secondary">
                                        Draft
                                    </span>

                                @elseif($row->status == 'Review')

                                    <span class="badge bg-label-warning">
                                        Review
                                    </span>

                                @elseif($row->status == 'Approved')

                                    <span class="badge bg-label-success">
                                        Approved
                                    </span>

                                @elseif($row->status == 'Published')

                                    <span class="badge bg-label-primary">
                                        Published
                                    </span>

                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1 flex-nowrap">

                                    <button type="button" class="btn btn-primary btn-sm" style="{{ auth()->user()->role === 'admin'
                    ? 'padding: 5px 7px; font-size: 11px;'
                    : 'padding: 7px 12px; font-size: 13px;' }}" data-bs-toggle="modal"
                                        data-bs-target="#contentPlanDetail{{ $row->id }}">
                                        Detail
                                    </button>

                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('content_plan.edit', $row->id) }}" class="btn btn-warning btn-sm"
                                            style="padding: 5px 7px; font-size: 11px;">
                                            Edit
                                        </a>

                                        <form action="{{ route('content_plan.destroy', $row->id) }}" method="POST" class="m-0">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                style="padding: 5px 7px; font-size: 11px;"
                                                onclick="return confirm('Yakin hapus data ini?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center">
                            Data belum tersedia
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if ($data->count() > 5)
        <div class="text-center py-3">
            <button type="button" id="toggleContentPlanRows" class="btn btn-outline-primary btn-sm">
                Lihat Selengkapnya
            </button>
        </div>
    @endif

    {{-- MODAL DETAIL CAPTION DAN FEEDBACK --}}
    <div class="modal fade" id="contentDetailModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="contentDetailTitle">
                        Detail Konten
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="contentDetailBody"
                    style="white-space: pre-wrap; overflow-wrap: break-word; line-height: 1.7;">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>

            </div>

        </div>

    </div>

    {{-- MODAL DETAIL CONTENT PLAN --}}
    @foreach ($data as $row)
        <div class="modal fade" id="contentPlanDetail{{ $row->id }}" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Detail Content Plan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label text-muted">Tanggal Upload</label>
                                <p class="fw-semibold">{{ $row->tanggal_upload ?: '-' }}</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted">Jam Upload</label>
                                <p class="fw-semibold">{{ $row->time_upload ?: '-' }}</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted">Jenis Konten</label>
                                <p class="fw-semibold">{{ $row->jenis_konten ?: '-' }}</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted">Status</label>
                                <p class="fw-semibold">{{ $row->status ?: '-' }}</p>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-muted">Judul Konten</label>
                                <p class="fw-semibold">{{ $row->judul_konten ?: '-' }}</p>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-muted">Link Draft</label>
                                <div>
                                    @if ($row->link_draft)
                                        <a href="{{ $row->link_draft }}" target="_blank" rel="noopener noreferrer">
                                            Buka Draft
                                        </a>
                                    @else
                                        <p class="fw-semibold">-</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-muted">Caption</label>
                                <div class="p-3 bg-light rounded"
                                    style="white-space: pre-wrap; overflow-wrap: anywhere; line-height: 1.7;">
                                    {{ $row->caption ?: '-' }}
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-muted">Feedback</label>
                                <div class="p-3 bg-light rounded"
                                    style="white-space: pre-wrap; overflow-wrap: anywhere; line-height: 1.7;">
                                    {{ $row->feedback ?: '-' }}
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('contentDetailModal');

            const contentPlanRows = document.querySelectorAll('.content-plan-row');
            const toggleContentPlanButton = document.getElementById('toggleContentPlanRows');

            let showAllContentPlan = false;

            function updateContentPlanRows() {
                contentPlanRows.forEach((row, index) => {
                    row.style.display = (!showAllContentPlan && index >= 5) ? 'none' : '';
                });

                if (toggleContentPlanButton) {
                    toggleContentPlanButton.textContent = showAllContentPlan
                        ? 'Tampilkan Lebih Sedikit'
                        : 'Lihat Selengkapnya';
                }
            }

            updateContentPlanRows();

            if (toggleContentPlanButton) {
                toggleContentPlanButton.addEventListener('click', function () {
                    showAllContentPlan = !showAllContentPlan;
                    updateContentPlanRows();
                });
            }

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                document.getElementById('contentDetailTitle').textContent =
                    button.getAttribute('data-title');

                document.getElementById('contentDetailBody').textContent =
                    button.getAttribute('data-content');
            });
        });
    </script>

    </div>

@endsection