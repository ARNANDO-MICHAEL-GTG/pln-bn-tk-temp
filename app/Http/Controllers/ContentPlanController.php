<?php

namespace App\Http\Controllers;

use App\Models\ContentPlanModel;
use Illuminate\Http\Request;

class ContentPlanController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter Content Plan
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['nullable', 'in:Draft,Review,Approved,Published'],
            'jenis_konten' => ['nullable', 'in:Single,Carousel'],
            'judul_konten' => ['nullable', 'string', 'max:255'],
        ], [
            'tanggal_mulai.date' => 'Tanggal mulai harus berupa tanggal yang valid.',
            'tanggal_selesai.date' => 'Tanggal selesai harus berupa tanggal yang valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'jenis_konten.in' => 'Jenis konten yang dipilih tidak valid.',
            'judul_konten.string' => 'Pencarian judul harus berupa teks.',
            'judul_konten.max' => 'Pencarian judul maksimal 255 karakter.',
        ]);

        // Membuat query dasar untuk mengambil data Content Plan
        $query = ContentPlanModel::query();

        // Filter berdasarkan status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan jenis konten
        if ($request->jenis_konten) {
            $query->where('jenis_konten', $request->jenis_konten);
        }

        // Filter berdasarkan judul konten
        if ($request->judul_konten) {
            $query->where('judul_konten', 'like', '%' . $request->judul_konten . '%');
        }

        // Filter berdasarkan tanggal mulai
        if ($request->tanggal_mulai) {
            $query->whereDate('tanggal_upload', '>=', $request->tanggal_mulai);
        }

        // Filter berdasarkan tanggal selesai
        if ($request->tanggal_selesai) {
            $query->whereDate('tanggal_upload', '<=', $request->tanggal_selesai);
        }

        // Menjalankan query dan mengambil hasilnya
        $data = $query->get();

        // Mengirim data ke halaman Content Plan
        return view('content.content_plan.index', compact('data'));
    }

    public function create()
    {
        return view('content.content_plan.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->contentPlanRules());

        ContentPlanModel::create([
            'tanggal_upload' => $request->tanggal_upload,
            'time_upload' => $request->time_upload,
            'jenis_konten' => $request->jenis_konten,
            'judul_konten' => $request->judul_konten,
            'brief' => $request->brief,
            'link_draft' => $request->link_draft,
            'caption' => $request->caption,
            'feedback' => $request->feedback,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('content_plan.index')
            ->with('success', 'Content Plan berhasil ditambahkan.');
    }


    private function contentPlanRules(): array
    {
        return [
            'tanggal_upload' => ['required', 'date'],
            'time_upload' => ['required', 'date_format:H:i'],
            'jenis_konten' => ['required', 'in:Single,Carousel'],
            'judul_konten' => ['required', 'string', 'max:255'],
            'brief' => ['required', 'string', 'max:5000'],
            'link_draft' => ['required', 'url', 'max:255'],
            'caption' => ['nullable', 'string', 'max:5000'],
            'feedback' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'in:Draft,Review,Approved,Published'],
        ];
    }


    public function edit($id)
    {
        $data = ContentPlanModel::findOrFail($id);

        return view('content.content_plan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->contentPlanRules());

        $data = ContentPlanModel::findOrFail($id);

        $data->update([
            'tanggal_upload' => $request->tanggal_upload,
            'time_upload' => $request->time_upload,
            'jenis_konten' => $request->jenis_konten,
            'judul_konten' => $request->judul_konten,
            'brief' => $request->brief,
            'link_draft' => $request->link_draft,
            'caption' => $request->caption,
            'feedback' => $request->feedback,
            'status' => $request->status,
        ]);

        return redirect()->route('content_plan.index');
    }

    public function destroy($id)
    {
        $data = ContentPlanModel::findOrFail($id);

        $data->delete();

        return redirect()
            ->route('content_plan.index')
            ->with('success', 'Data Content Plan berhasil dihapus.');
    }
}