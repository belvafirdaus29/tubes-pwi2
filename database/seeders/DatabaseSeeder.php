<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Departments
        $departments = [
            ['name' => 'IT Development', 'code' => 'IT', 'description' => 'Information Technology Department'],
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'Human Resources Department'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Finance Department'],
            ['name' => 'Marketing', 'code' => 'MKT', 'description' => 'Marketing Department'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // Create Admin User
        Employee::create([
            'nip' => 'ADMIN001',
            'name' => 'Admin User',
            'email' => 'admin@faceattend.com',
            'phone' => '081234567890',
            'department_id' => 1,
            'position' => 'System Administrator',
            'join_date' => now(),
            'status' => 'active',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // Create Sample Employees
        $employees = [
            [
                'nip' => '2021001234',
                'name' => 'Andi Pratama',
                'email' => 'andi@company.com',
                'phone' => '081234567891',
                'department_id' => 1,
                'position' => 'Software Engineer',
                'join_date' => '2021-01-15',
            ],
            [
                'nip' => '2021001235',
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@company.com',
                'phone' => '081234567892',
                'department_id' => 2,
                'position' => 'HR Manager',
                'join_date' => '2021-02-01',
            ],
            [
                'nip' => '2021001236',
                'name' => 'Budi Santoso',
                'email' => 'budi@company.com',
                'phone' => '081234567893',
                'department_id' => 3,
                'position' => 'Accountant',
                'join_date' => '2021-03-10',
            ],
            [
                'nip' => '2021001237',
                'name' => 'Rina Wijaya',
                'email' => 'rina@company.com',
                'phone' => '081234567894',
                'department_id' => 4,
                'position' => 'Marketing Staff',
                'join_date' => '2021-04-20',
                'status' => 'inactive',
            ],
            [
                'nip' => '2021001238',
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@company.com',
                'phone' => '081234567895',
                'department_id' => 1,
                'position' => 'UI/UX Designer',
                'join_date' => '2021-05-15',
            ],
        ];

        foreach ($employees as $emp) {
            Employee::create(array_merge($emp, [
                'password' => Hash::make('123456'),
                'role' => 'employee',
                'status' => $emp['status'] ?? 'active',
            ]));
        }

        // Create Settings
        $settings = [
            ['key' => 'work_start_time', 'value' => '08:00', 'type' => 'time', 'description' => 'Jam masuk kerja'],
            ['key' => 'work_end_time', 'value' => '17:00', 'type' => 'time', 'description' => 'Jam pulang kerja'],
            ['key' => 'late_tolerance', 'value' => '15', 'type' => 'integer', 'description' => 'Toleransi keterlambatan (menit)'],
            ['key' => 'company_name', 'value' => 'FaceAttend', 'type' => 'string', 'description' => 'Nama perusahaan'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}