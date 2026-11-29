@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Content Plan')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">

            <div class="card-header">
                <h4>Edit Content Plan</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">

                        <strong>Data belum dapat diperbarui:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                <form action="{{ route('content_plan.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Tanggal Upload</label>

                        <input type="date" name="tanggal_upload" class="form-control"
                            value="{{ old('tanggal_upload', $data->tanggal_upload) }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Time Upload</label>

                        <input type="time" name="time_upload" class="form-control"
                            value="{{ old('time_upload', \Carbon\Carbon::parse($data->time_upload)->format('H:i')) }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Jenis Konten</label>

                        <select name="jenis_konten" class="form-control" required>

                            <option value="" disabled {{ old('jenis_konten', $data->jenis_konten) ? '' : 'selected' }}>
                                -- Pilih Jenis Konten --
                            </option>

                            <option value="Single" {{ old('jenis_konten', $data->jenis_konten) == 'Single' ? 'selected' : '' }}>
                                Single
                            </option>

                            <option value="Carousel" {{ old('jenis_konten', $data->jenis_konten) == 'Carousel' ? 'selected' : '' }}>
                                Carousel
                            </option>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Judul Konten</label>

                        <input type="text" name="judul_konten" class="form-control"
                            value="{{ old('judul_konten', $data->judul_konten) }}" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label>Brief</label>

                        <textarea name="brief" class="form-control" rows="4" maxlength="5000"
                            required>{{ old('brief', $data->brief) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Link Draft</label>

                        <input type="url" name="link_draft" class="form-control"
                            value="{{ old('link_draft', $data->link_draft) }}" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label>Caption</label>

                        <textarea name="caption" class="form-control" rows="4"
                            maxlength="5000">{{ old('caption', $data->caption) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Feedback</label>

                        <textarea name="feedback" class="form-control" rows="4" maxlength="5000"
                            required>{{ old('feedback', $data->feedback) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>

                        <select name="status" class="form-control" required>

                            <option value="" disabled {{ old('status', $data->status) ? '' : 'selected' }}>
                                -- Pilih Status --
                            </option>

                            <option value="Draft" {{ old('status', $data->status) == 'Draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="Review" {{ old('status', $data->status) == 'Review' ? 'selected' : '' }}>
                                Review
                            </option>

                            <option value="Approved" {{ old('status', $data->status) == 'Approved' ? 'selected' : '' }}>
                                Approved
                            </option>

                            <option value="Published" {{ old('status', $data->status) == 'Published' ? 'selected' : '' }}>
                                Published
                            </option>

                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('content_plan.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection