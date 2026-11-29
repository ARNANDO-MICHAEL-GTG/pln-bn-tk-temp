<?php

namespace App\Http\Controllers;

use App\Models\employeeModel;
use App\Models\ListSouvenirModel;
use App\Models\OperationalSouvenirModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperationalSouvenirController extends Controller
{

    public function index(Request $request)
    {
        // Validasi filter
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'employee_id' => 'nullable|exists:employees,id',
            'souvenir_id' => 'nullable|exists:list_souvenirs,id',
        ]);

        // Query data operasional souvenir
        $query = OperationalSouvenirModel::with([
            'employee',
            'souvenir',
        ]);

        // Filter tanggal mulai
        $query->when($request->tanggal_mulai, function ($query, $tanggal) {
            $query->whereDate('tanggal', '>=', $tanggal);
        });

        // Filter tanggal selesai
        $query->when($request->tanggal_selesai, function ($query, $tanggal) {
            $query->whereDate('tanggal', '<=', $tanggal);
        });

        // Filter pemohon
        $query->when($request->employee_id, function ($query, $employeeId) {
            $query->where('employee_id', $employeeId);
        });

        // Filter nama souvenir
        $query->when($request->souvenir_id, function ($query, $souvenirId) {
            $query->where('souvenir_id', $souvenirId);
        });

        // Ambil data terbaru
        $data = $query->orderByDesc('tanggal')->get();

        // Data untuk pilihan filter
        $employees = employeeModel::orderBy('nama')->get();
        $souvenirs = ListSouvenirModel::orderBy('nama_souvenir')->get();

        return view(
            'content.operational_souvenir.index',
            compact('data', 'employees', 'souvenirs')
        );
    }


    public function create()
    {
        $employees = employeeModel::all();

        $souvenirs = ListSouvenirModel::all();

        return view(
            'content.operational_souvenir.create',
            compact('employees', 'souvenirs')
        );
    }


    public function store(Request $request)
    {
        // Validasi input dari server
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'employee_id' => ['required', 'exists:employees,id'],
            'keperluan' => ['required', 'string', 'max:5000'],
            'souvenir_id' => ['required', 'exists:list_souvenirs,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],

        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'employee_id.required' => 'Pemohon wajib dipilih.',
            'employee_id.exists' => 'Pemohon tidak ditemukan.',
            'keperluan.required' => 'Keperluan wajib diisi.',
            'souvenir_id.required' => 'Souvenir wajib dipilih.',
            'souvenir_id.exists' => 'Souvenir tidak ditemukan.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah minimal 1 unit.',
            'keperluan.max' => 'Keperluan maksimal 5000 karakter.',
            'jumlah.max' => 'Jumlah maksimal 2147483647 unit.',
        ]);

        // Proses pencatatan dan pengurangan stok dalam satu transaksi
        $error = DB::transaction(function () use ($validated) {

            // Kunci data souvenir agar tidak diubah bersamaan
            $souvenir = ListSouvenirModel::whereKey($validated['souvenir_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa ketersediaan stok
            if ($validated['jumlah'] > $souvenir->sisa) {
                return [
                    'jumlah' => 'Stok tidak mencukupi. Stok yang tersedia: '
                        . $souvenir->sisa . ' unit.'
                ];
            }

            // Simpan data operasional
            OperationalSouvenirModel::create($validated);

            // Kurangi stok
            $souvenir->sisa -= (int) $validated['jumlah'];
            $souvenir->save();

            return null;
        });

        // Tampilkan pesan jika stok tidak mencukupi
        if ($error) {
            return back()->withInput()->withErrors($error);
        }

        return redirect()->route('operationalsouvenir.index');
    }


    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            // Kunci data operasional
            $data = OperationalSouvenirModel::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kunci data souvenir terkait
            $souvenir = ListSouvenirModel::whereKey($data->souvenir_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kembalikan stok
            $souvenir->sisa += (int) $data->jumlah;
            $souvenir->save();

            // Hapus data operasional
            $data->delete();
        });

        return redirect()->route('operationalsouvenir.index')
            ->with('success', 'Data Operational Souvenir berhasil dihapus.');
    }

    public function edit($id)
    {
        $data = OperationalSouvenirModel::findOrFail($id);

        $employees = employeeModel::all();

        $souvenirs = ListSouvenirModel::all();

        return view(
            'content.operational_souvenir.edit',
            compact(
                'data',
                'employees',
                'souvenirs'
            )
        );
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'employee_id' => ['required', 'exists:employees,id'],
            'keperluan' => ['required', 'string', 'max:5000'],
            'souvenir_id' => ['required', 'exists:list_souvenirs,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'employee_id.required' => 'Pemohon wajib dipilih.',
            'employee_id.exists' => 'Pemohon tidak ditemukan.',
            'keperluan.required' => 'Keperluan wajib diisi.',
            'souvenir_id.required' => 'Souvenir wajib dipilih.',
            'souvenir_id.exists' => 'Souvenir tidak ditemukan.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah minimal 1 unit.',
            'keperluan.max' => 'Keperluan maksimal 5000 karakter.',
            'jumlah.max' => 'Jumlah maksimal 2147483647 unit.',
        ]);

        // Proses perubahan stok dan data dalam satu transaksi
        $error = DB::transaction(function () use ($id, $validated) {

            $data = OperationalSouvenirModel::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldSouvenirId = $data->souvenir_id;
            $newSouvenirId = $validated['souvenir_id'];

            // Kunci baris souvenir berdasarkan urutan ID
            $souvenirIds = collect([$oldSouvenirId, $newSouvenirId])
                ->unique()
                ->sort()
                ->values();

            $souvenirs = ListSouvenirModel::whereIn('id', $souvenirIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldSouvenir = $souvenirs->get($oldSouvenirId);
            $newSouvenir = $souvenirs->get($newSouvenirId);

            if (!$oldSouvenir || !$newSouvenir) {
                abort(404, 'Data souvenir tidak ditemukan.');
            }

            // Hitung stok tersedia tanpa mengubah database terlebih dahulu
            $stokTersedia = (int) $newSouvenir->sisa;

            if ($oldSouvenirId == $newSouvenirId) {
                $stokTersedia += (int) $data->jumlah;
            }

            // Periksa stok sebelum melakukan perubahan
            if ($validated['jumlah'] > $stokTersedia) {
                return [
                    'jumlah' => 'Stok tidak mencukupi. Stok yang tersedia: '
                        . $stokTersedia . ' unit.'
                ];
            }

            // Jika souvenir yang dipilih tetap sama
            if ($oldSouvenirId == $newSouvenirId) {
                $newSouvenir->sisa = $stokTersedia - $validated['jumlah'];
                $newSouvenir->save();
            } else {
                // Kembalikan stok souvenir lama
                $oldSouvenir->sisa += (int) $data->jumlah;
                $oldSouvenir->save();

                // Kurangi stok souvenir baru
                $newSouvenir->sisa -= (int) $validated['jumlah'];
                $newSouvenir->save();
            }

            // Update data operasional
            $data->update($validated);

            return null;
        });

        if ($error) {
            return back()->withInput()->withErrors($error);
        }

        return redirect()->route('operationalsouvenir.index');
    }

}
