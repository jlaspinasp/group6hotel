<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Admin User', 'admin@hotel.test', 'admin'],
            ['Front Desk Staff', 'staff@hotel.test', 'staff'],
            ['Sample Guest', 'guest@hotel.test', 'guest'],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'), 'role' => $role, 'email_verified_at' => now()]
            );
        }

        $types = [
            ['Standard', 'Comfortable room with essentials.', 1500, 2],
            ['Deluxe', 'Spacious room with city view.', 2500, 3],
            ['Suite', 'Premium suite with living area.', 4500, 4],
        ];

        foreach ($types as $i => [$name, $desc, $price, $capacity]) {
            $type = RoomType::firstOrCreate(
                ['name' => $name],
                ['description' => $desc, 'base_price' => $price, 'capacity' => $capacity]
            );

            for ($n = 1; $n <= 3; $n++) {
                $floor = $i + 1;
                Room::firstOrCreate(
                    ['room_number' => $floor . '0' . $n],
                    ['room_type_id' => $type->id, 'floor' => $floor, 'status' => 'available']
                );
            }
        }
    }
}