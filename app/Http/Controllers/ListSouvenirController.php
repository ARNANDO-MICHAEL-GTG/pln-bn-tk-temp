<?php

namespace App\Http\Controllers;

use App\Models\ListSouvenirModel;
use App\Models\OperationalSouvenirModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ListSouvenirController extends Controller
{
    public function index()
    {
        $data = ListSouvenirModel::all();

        return view('content.souvenir.index', compact('data'));
    }

    public function create()
    {
        return view('content.souvenir.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        DB::transaction(function () use ($validated) {
            ListSouvenirModel::create([
                'nama_souvenir' => $validated['nama_souvenir'],
                'tanggal_perolehan' => $validated['tanggal_perolehan'],
                'harga_perolehan' => $validated['harga_perolehan'],
                'vendor' => $validated['vendor'],
                'jumlah_beli' => $validated['jumlah_beli'],
                'sisa' => $validated['jumlah_beli'],
            ]);
        });

        return redirect()->route('list_souvenir.index');
    }

    public function edit($id)
    {
        $data = ListSouvenirModel::findOrFail($id);

        // Informasi batas jumlah beli untuk ditampilkan pada form
        [$totalKeluar, $jumlahBeliMinimal] = $this->batasJumlahBeli($data);

        return view(
            'content.souvenir.edit',
            compact('data', 'totalKeluar', 'jumlahBeliMinimal')
        );
    }

    public function update(Request $request, $id)
    {
        // Field 'sisa' sengaja TIDAK divalidasi dan TIDAK dibaca dari request.
        // Sisa stok hanya boleh berubah melalui Operasional Souvenir.
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        $jumlahBeli = (int) $validated['jumlah_beli'];

        $error = DB::transaction(function () use ($id, $validated, $jumlahBeli) {
            // Kunci baris souvenir agar konsisten dengan perubahan stok dari operasional
            $data = ListSouvenirModel::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Batas jumlah beli hanya diperiksa bila jumlah beli memang diubah,
            // sehingga mengedit nama, tanggal, harga, atau vendor tidak terblokir.
            if ($jumlahBeli !== (int) $data->jumlah_beli) {
                [$totalKeluar, $jumlahBeliMinimal] = $this->batasJumlahBeli($data);

                if ($jumlahBeli < $jumlahBeliMinimal) {
                    return [
                        'jumlah_beli' => "Jumlah beli minimal {$jumlahBeliMinimal} unit "
                            . "(sisa stok {$data->sisa} ditambah {$totalKeluar} unit yang sudah keluar lewat operasional).",
                    ];
                }
            }

            // Hitung ulang sisa stok berdasarkan jumlah beli terbaru
            // dikurangi seluruh pengeluaran operasional.
            $totalKeluar = (int) OperationalSouvenirModel::where('souvenir_id', $data->id)
                ->sum('jumlah');

            $sisaBaru = $jumlahBeli - $totalKeluar;

            // Pastikan jumlah beli tidak lebih kecil dari total yang sudah keluar.
            if ($sisaBaru < 0) {
                return [
                    'jumlah_beli' => "Jumlah beli tidak boleh kurang dari total pengeluaran operasional ({$totalKeluar} unit).",
                ];
            }

            $data->update([
                'nama_souvenir' => $validated['nama_souvenir'],
                'tanggal_perolehan' => $validated['tanggal_perolehan'],
                'harga_perolehan' => $validated['harga_perolehan'],
                'vendor' => $validated['vendor'],
                'jumlah_beli' => $jumlahBeli,
                'sisa' => $sisaBaru,
            ]);

            return null;
        });

        if ($error) {
            return back()->withInput()->withErrors($error);
        }

        return redirect()->route('list_souvenir.index');
    }

    public function destroy($id)
    {
        $error = DB::transaction(function () use ($id) {

            // Kunci data souvenir
            $data = ListSouvenirModel::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa riwayat operasional
            $memilikiRiwayat = OperationalSouvenirModel::where(
                'souvenir_id',
                $id
            )->exists();

            if ($memilikiRiwayat) {
                return true;
            }

            // Hapus jika belum memiliki riwayat
            $data->delete();

            return false;
        });

        if ($error) {
            return back()->with(
                'error',
                'Souvenir tidak dapat dihapus karena masih memiliki riwayat operasional.'
            );
        }

        return redirect()->route('list_souvenir.index')
            ->with('success', 'Data Souvenir berhasil dihapus.');
    }

    /**
     * Total souvenir yang sudah keluar lewat operasional dan batas minimal jumlah beli.
     * Jumlah beli tidak boleh lebih kecil dari sisa stok ditambah total yang sudah keluar.
     *
     * @return array{0:int,1:int} [total keluar, jumlah beli minimal]
     */
    private function batasJumlahBeli(ListSouvenirModel $data): array
    {
        $totalKeluar = (int) OperationalSouvenirModel::where('souvenir_id', $data->id)
            ->sum('jumlah');

        return [$totalKeluar, (int) $data->sisa + $totalKeluar];
    }

    private function rules(): array
    {
        return [
            'nama_souvenir' => ['required', 'string', 'max:255'],
            'tanggal_perolehan' => ['required', 'date'],
            'harga_perolehan' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'vendor' => ['required', 'string', 'max:255'],
            'jumlah_beli' => ['required', 'integer', 'min:1', 'max:1000000'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'min' => [
                'numeric' => ':attribute minimal :min.',
                'string' => ':attribute minimal :min karakter.',
            ],
            'max' => [
                'numeric' => ':attribute maksimal :max.',
                'string' => ':attribute maksimal :max karakter.',
            ],
        ];
    }

    private function attributes(): array
    {
        return [
            'nama_souvenir' => 'Nama souvenir',
            'tanggal_perolehan' => 'Tanggal perolehan',
            'harga_perolehan' => 'Harga perolehan',
            'vendor' => 'Vendor',
            'jumlah_beli' => 'Jumlah beli',
        ];
    }
}