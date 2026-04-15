<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FillUsernamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereNull('username')->orWhere('username', '')->get();
        foreach ($users as $user) {
            $local = strtolower(explode('@', $user->email)[0]);
            // sanitize: keep letters, numbers, dot and underscore
            $base = preg_replace('/[^a-z0-9._-]/', '', $local);
            if (empty($base)) {
                $base = 'user';
            }

            $candidate = $base;
            $i = 1;
            while (User::where('username', $candidate)->exists()) {
                $candidate = $base . $i;
                $i++;
            }

            $user->username = $candidate;
            $user->save();
            $this->command->info("Set username for {$user->email} => {$candidate}");
        }
    }
}
