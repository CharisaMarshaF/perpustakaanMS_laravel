<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = Staff::orderBy('created_at', 'desc')->get();
        return view('staff', compact('staffs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:staff,username',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Admin,Staff',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100|unique:staff,email',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['join_date'] = now();

        Staff::create($validated);

        return redirect()->route('staff.index')->with('success', 'Staff berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:staff,username,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:Admin,Staff',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100|unique:staff,email,' . $id,
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $staff->update($validated);

        return redirect()->route('staff.index')->with('success', 'Staff berhasil diupdate.');
    }

    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Staff berhasil dihapus.');
    }
}
