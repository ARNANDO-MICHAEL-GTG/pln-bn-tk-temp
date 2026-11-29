<?php

namespace App\Http\Controllers;

use App\Models\employeeModel;
use App\Models\OperationalSouvenirModel;
use Illuminate\Http\Request;


class EmployeeController extends Controller
{
    public function index()
    {
        $data = employeeModel::all();

        return view('content.employee.index', compact('data'));
    }

    public function create()
    {
        return view('content.employee.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date|before_or_equal:today',
            'nip' => 'nullable|string|max:255|unique:employees,nip',
            'jabatan' => 'required|string|max:255',
            'status_pegawai' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|string|max:10',
            'email' => 'nullable|email|max:255|unique:employees,email',
        ]);

        employeeModel::create($validated);

        return redirect()->route('employee.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = employeeModel::findOrFail($id);

        return view('content.employee.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = employeeModel::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date|before_or_equal:today',
            'nip' => 'nullable|string|max:255|unique:employees,nip,' . $data->id,
            'jabatan' => 'required|string|max:255',
            'status_pegawai' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|string|max:10',
            'email' => 'nullable|email|max:255|unique:employees,email,' . $data->id,
        ]);

        $data->update($validated);

        return redirect()->route('employee.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = employeeModel::findOrFail($id);

        // Periksa apakah pegawai memiliki riwayat operasional
        $memilikiRiwayat = OperationalSouvenirModel::where(
            'employee_id',
            $id
        )->exists();

        if ($memilikiRiwayat) {
            return back()->with(
                'error',
                'Pegawai tidak dapat dihapus karena masih memiliki riwayat operasional.'
            );
        }

        $data->delete();

        return redirect()->route('employee.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
