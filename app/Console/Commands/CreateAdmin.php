<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'user:create';

    protected $description = 'Membuat akun admin aplikasi';

    public function handle(): int
    {
        $name = $this->ask('Masukkan nama admin');
        $email = $this->ask('Masukkan email admin');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());
            return self::FAILURE;
        }

        $password = $this->secret('Masukkan password admin');
        $passwordConfirmation = $this->secret('Konfirmasi password');

        if (strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');
            return self::FAILURE;
        }

        if ($password !== $passwordConfirmation) {
            $this->error('Konfirmasi password tidak cocok.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info('Akun admin berhasil dibuat!');
        $this->line('Nama: ' . $name);
        $this->line('Email: ' . $email);

        return self::SUCCESS;
    }
}
