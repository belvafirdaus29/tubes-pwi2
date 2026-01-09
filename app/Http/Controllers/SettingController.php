<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Department;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        // FIX: Menambahkan withCount untuk menghitung jumlah pegawai aktif per departemen
        $departments = Department::withCount(['employees' => function($query) {
            $query->where('status', 'active');
        }])->get();
        
        return view('pengaturan.index', compact('settings', 'departments'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'late_tolerance' => 'required|integer|min:0|max:60',
            'company_name' => 'required|string|max:255',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui');
    }

    public function storeDepartment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departments,code',
            'description' => 'nullable|string',
        ]);

        Department::create($request->all());

        return redirect()->route('settings.index')
            ->with('success', 'Departemen berhasil ditambahkan');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $department->update($request->all());

        return redirect()->route('settings.index')
            ->with('success', 'Departemen berhasil diperbarui');
    }

    public function destroyDepartment(Department $department)
    {
        if ($department->employees()->count() > 0) {
            return redirect()->route('settings.index')
                ->with('error', 'Tidak dapat menghapus departemen yang masih memiliki pegawai');
        }

        $department->delete();

        return redirect()->route('settings.index')
            ->with('success', 'Departemen berhasil dihapus');
    }
}