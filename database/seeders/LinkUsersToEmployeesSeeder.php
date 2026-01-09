<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;

class LinkUsersToEmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users without employee_id
        $users = User::whereNull('employee_id')->get();
        
        $linked = 0;
        $notFound = 0;
        
        foreach ($users as $user) {
            // Try to find matching employee by email
            $employee = Employee::where('email', $user->email)->first();
            
            if ($employee) {
                // Link user to employee
                $user->employee_id = $employee->id;
                $user->role = $employee->role;
                $user->photo = $employee->photo;
                $user->save();
                
                $linked++;
                Log::info("Linked user {$user->email} to employee ID {$employee->id}");
            } else {
                $notFound++;
                Log::warning("No matching employee found for user {$user->email}");
            }
        }
        
        $this->command->info("Linked {$linked} users to employees");
        if ($notFound > 0) {
            $this->command->warn("{$notFound} users could not be linked (no matching employee found)");
        }
    }
}