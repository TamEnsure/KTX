<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tạo 1 tài khoản Admin
        User::create([
            'name' => 'Quản trị viên KTX',
            'email' => 'admin@ktx.edu.vn',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'student_code' => null,
            'phone' => '0901234567',
            'gender' => null,
        ]);

        // 2. Tạo 5 tài khoản Sinh viên (3 nam, 2 nữ)
        $students = [
            [
                'name' => 'Nguyễn Văn An',
                'email' => 'an.nv@ktx.edu.vn',
                'student_code' => 'SV2024001',
                'phone' => '0911111111',
                'gender' => 'male',
            ],
            [
                'name' => 'Trần Minh Bảo',
                'email' => 'bao.tm@ktx.edu.vn',
                'student_code' => 'SV2024002',
                'phone' => '0922222222',
                'gender' => 'male',
            ],
            [
                'name' => 'Lê Hoàng Cường',
                'email' => 'cuong.lh@ktx.edu.vn',
                'student_code' => 'SV2024003',
                'phone' => '0933333333',
                'gender' => 'male',
            ],
            [
                'name' => 'Phạm Thị Dung',
                'email' => 'dung.pt@ktx.edu.vn',
                'student_code' => 'SV2024004',
                'phone' => '0944444444',
                'gender' => 'female',
            ],
            [
                'name' => 'Võ Ngọc Hà',
                'email' => 'ha.vn@ktx.edu.vn',
                'student_code' => 'SV2024005',
                'phone' => '0955555555',
                'gender' => 'female',
            ],
        ];

        foreach ($students as $student) {
            User::create([
                ...$student,
                'password' => Hash::make('12345678'),
                'role' => 'student',
            ]);
        }

        // 3. Tạo 2 Tòa nhà (Khu Nam & Khu Nữ)
        $buildingA = Building::create([
            'name' => 'Khu A',
            'gender_type' => 'male',
            'description' => 'Ký túc xá nam - gần sân bóng và nhà ăn.',
        ]);

        $buildingB = Building::create([
            'name' => 'Khu B',
            'gender_type' => 'female',
            'description' => 'Ký túc xá nữ - khu vực yên tĩnh, gần thư viện.',
        ]);

        // 4. Tạo 6 Phòng mẫu (3 phòng Khu A, 3 phòng Khu B)
        $rooms = [
            // Khu A (Nam)
            [
                'building_id' => $buildingA->id,
                'room_number' => 'A101',
                'capacity' => 4,
                'current_occupancy' => 0,
                'price' => 1200000.00,
                'status' => 'available',
            ],
            [
                'building_id' => $buildingA->id,
                'room_number' => 'A102',
                'capacity' => 6,
                'current_occupancy' => 6,
                'price' => 850000.00,
                'status' => 'full',
            ],
            [
                'building_id' => $buildingA->id,
                'room_number' => 'A103',
                'capacity' => 8,
                'current_occupancy' => 2,
                'price' => 600000.00,
                'status' => 'available',
            ],
            // Khu B (Nữ)
            [
                'building_id' => $buildingB->id,
                'room_number' => 'B201',
                'capacity' => 4,
                'current_occupancy' => 1,
                'price' => 1200000.00,
                'status' => 'available',
            ],
            [
                'building_id' => $buildingB->id,
                'room_number' => 'B202',
                'capacity' => 6,
                'current_occupancy' => 0,
                'price' => 850000.00,
                'status' => 'maintenance',
            ],
            [
                'building_id' => $buildingB->id,
                'room_number' => 'B203',
                'capacity' => 8,
                'current_occupancy' => 4,
                'price' => 600000.00,
                'status' => 'available',
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
