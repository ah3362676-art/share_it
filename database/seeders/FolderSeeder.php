<?php

namespace Database\Seeders;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Seeder;

class FolderSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function ($user) {

            Folder::factory(5)->create([
                'user_id' => $user->id,
                'parent_id' => null,
            ]);

        });
    }
}
