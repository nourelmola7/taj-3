<?php

namespace Database\Seeders;

use App\Models\Site;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin user
        $admin = User::create([
            'username' => 'admin',
            'pin_hash' => Hash::make('1234'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create sample sites
        $site1 = Site::create(['name' => 'موقع المشروع الأول']);
        $site2 = Site::create(['name' => 'موقع المشروع الثاني']);
        $site3 = Site::create(['name' => 'موقع المشروع الثالث']);

        // Assign all sites to admin
        $admin->sites()->attach([$site1->id, $site2->id, $site3->id]);

        // Create sample tools
        $tools = [
            'مطرقة', 'مثقاب كهربائي', 'منشار دائري', 'خلاطة خرسانة',
            'رافعة يدوية', 'سلم ألمنيوم', 'مولد كهرباء', 'ضاغط هواء',
            'لحام كهربائي', 'قاطع حديد', 'عربة يدوية', 'خرطوم مياه',
            'مفك كهربائي', 'ميزان ليزر', 'شنيور',
        ];

        foreach ($tools as $toolName) {
            Tool::create([
                'name' => $toolName,
                'has_qr' => false,
            ]);
        }
    }
}
