<?php

namespace App\Imports;

use App\Models\Alternatif;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class AlternatifImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Simpan ke tabel alternatifs
        $alternatif = Alternatif::create([
            'nama_lengkap' => $row['nama_lengkap'],
            'username'     => $row['username'],
            'email'        => $row['email'],
        ]);

        // Simpan ke tabel users (role Alternatif = 3)
        User::create([
            'nama_lengkap' => $row['nama_lengkap'],
            'username'     => $row['username'],
            'email'        => $row['email'],
            'password'     => Hash::make('password123'), // password default saat import
            'role_id'      => 3,
        ]);

        return $alternatif;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:191',
            'username'     => 'required|string|max:191|unique:users,username|unique:alternatifs,username',
            'email'        => 'required|email|unique:users,email|unique:alternatifs,email',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'username.unique' => 'Username :input sudah digunakan.',
            'email.unique'    => 'Email :input sudah digunakan.',
        ];
    }
}