<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const COURSES = [
        'Курсы повышения квалификации',
        'Курсы профессиональной переподготовки',
        'Курсы по охране труда',
    ];

    public function run(): void
    {
        $admin = User::firstOrNew(['login' => 'Admin26']);
        $admin->fill([
            'password' => 'Demo20',
            'full_name' => 'Администратор',
            'phone' => '+7 (000) 000-00-00',
            'email' => 'admin@uchus.rf',
        ]);
        $admin->is_admin = true;
        $admin->save();

        foreach (self::COURSES as $title) {
            Course::firstOrCreate(['title' => $title]);
        }
    }
}
