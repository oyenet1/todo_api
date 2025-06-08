<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
  public function run(): void
  {
    User::create([
      'name' => 'Test User',
      'email' => 'test@example.com',
      'email_verified_at' => now(),
      'password' => Hash::make('password'),
    ]);

    User::create([
      'name' => 'John Doe',
      'email' => 'john@example.com',
      'email_verified_at' => now(),
      'password' => Hash::make('password'),
    ]);

    User::create([
      'name' => 'Jane Smith',
      'email' => 'jane@example.com',
      'email_verified_at' => now(),
      'password' => Hash::make('password'),
    ]);

    User::factory(7)->create();
  }
}
