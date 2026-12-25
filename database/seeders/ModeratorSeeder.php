<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ModeratorSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'moderator')->first();

        $user = User::where('email', 'moderator@example.com')->first() ?? new User();
        $user->name = 'Модератор';
        $user->email = 'moderator@example.com';
        $user->password = Hash::make('password123');
        $user->role_id = $role->id;
        $user->save();
    }
}