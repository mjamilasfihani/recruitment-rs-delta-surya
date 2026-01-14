<?php

namespace Database\Seeders;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(UserRepository $users): void
    {
        // // admin
        // $users->store([
        //     'type' => User::TYPE_ADMIN,
        //     'name' => 'Admin',
        //     'email' => 'admin@example.net',
        //     'password' => 'password',
        // ])
        // ->markEmailAsVerified();

        // doctor
        $users->store([
            'type' => User::TYPE_DOCTOR,
            'name' => 'Dokter',
            'email' => 'dokter@example.net',
            'password' => 'password',
        ])
            ->markEmailAsVerified();

        // pharmacist
        $users->store([
            'type' => User::TYPE_PHARMACIST,
            'name' => 'Apoteker',
            'email' => 'apoteker@example.net',
            'password' => 'password',
        ])
            ->markEmailAsVerified();

        // // client
        // $users->store([
        //     'type' => User::TYPE_CLIENT,
        //     'name' => 'User',
        //     'email' => 'user@example.net',
        //     'password' => 'password',
        // ])
        // ->markEmailAsVerified();
    }
}
