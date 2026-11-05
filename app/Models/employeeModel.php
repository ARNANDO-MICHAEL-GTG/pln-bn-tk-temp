<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employeeModel extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'nip',
        'jabatan',
        'status_pegawai',
        'jenis_kelamin',
        'email',
        'password',
        'role_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION ROLE
    |--------------------------------------------------------------------------
    */

    public function role()
    {
        return $this->belongsTo(
            MasterRoleModel::class,
            'role_id'
        );
    }
}
