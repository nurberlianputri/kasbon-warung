<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::where('role', 'karyawan')->orderBy('name')->get();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::forceCreate([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'karyawan',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('employees.index')
            ->with('status', 'Akun karyawan berhasil dibuat.');
    }

    public function edit(User $employee)
    {
        $this->ensureEmployee($employee);

        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, User $employee)
    {
        $this->ensureEmployee($employee);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $employee->id],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $employee->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (filled($data['password'] ?? null)) {
            $employee->forceFill(['password' => Hash::make($data['password'])]);
        }

        $employee->save();

        return redirect()->route('employees.index')
            ->with('status', 'Data karyawan diperbarui.');
    }

    public function toggle(User $employee)
    {
        $this->ensureEmployee($employee);

        $employee->forceFill(['is_active' => ! $employee->is_active])->save();

        return redirect()->route('employees.index')
            ->with('status', $employee->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }

    private function ensureEmployee(User $user): void
    {
        abort_unless($user->role === 'karyawan', 404);
    }
}