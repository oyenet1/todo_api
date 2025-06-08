<?php

namespace Database\Seeders;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
  public function run(): void
  {
    $users = User::all();

    if ($users->isEmpty()) {
      $users = User::factory(3)->create();
    }

    foreach ($users as $user) {
      Todo::create([
        'user_id' => $user->id,
        'title' => 'Complete Laravel project',
        'completed_at' => null,
      ]);

      Todo::create([
        'user_id' => $user->id,
        'title' => 'Write unit tests',
        'completed_at' => now(),
      ]);

      Todo::create([
        'user_id' => $user->id,
        'title' => 'Review code documentation',
        'completed_at' => null,
      ]);

      Todo::create([
        'user_id' => $user->id,
        'title' => 'Deploy to production',
        'completed_at' => null,
      ]);

      Todo::create([
        'user_id' => $user->id,
        'title' => 'Update dependencies',
        'completed_at' => now(),
      ]);
    }
  }
}
