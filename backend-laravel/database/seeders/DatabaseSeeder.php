<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedItems();
    }

    private function seedUsers(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'a@e.com', 'password' => 'a', 'role' => UserRole::ADMIN, 'status' => UserStatus::ACTIVE],
            ['name' => 'Mike', 'email' => 'mikehock@mail.com', 'password' => 'password123', 'role' => UserRole::USER, 'status' => UserStatus::ACTIVE],
            ['name' => 'John', 'email' => 'john.doe@example.com', 'password' => 'secure456', 'role' => UserRole::USER, 'status' => UserStatus::ACTIVE],
            ['name' => 'Alice', 'email' => 'alice.smith@example.com', 'password' => 'test789', 'role' => UserRole::PENDING, 'status' => UserStatus::PENDING],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make($u['password']),
                    'role' => $u['role'],
                    'status' => $u['status'],
                ]
            );
        }
    }

    private function seedItems(): void
    {
        if (Item::count() > 0) {
            return;
        }

        // 1x1 red PNG
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        $disk = Storage::disk('uploads');

        for ($i = 1; $i <= 3; $i++) {
            $filename = Str::uuid()->toString().'.png';
            $disk->put($filename, $png);

            Item::create([
                'name' => "Test Image $i",
                'description' => 'A sample red pixel image for testing',
                'file_name' => "sample-$i.png",
                'content_type' => 'png',
                'file_path' => $filename,
                'file_size' => strlen($png),
            ]);
        }
    }
}
