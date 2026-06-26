<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereHas('roles', fn($q) => $q->where('name', 'user'))
                     ->with('roles')
                     ->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")
                                       ->orWhere('email', 'like', "%$s%"));
        }

        $customers = $query->paginate(20)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'address'  => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'address'  => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        $role = Role::where('name', 'user')->first();
        if ($role) $user->roles()->sync([$role->id]);

        return redirect()->route('admin.customers.index')
            ->with('success', "Customer {$user->name} berhasil dibuat.");
    }

    public function edit(User $user)
    {
        // Pastikan yang diedit memang customer
        if (!$user->hasRole('user')) {
            abort(403, 'Bukan akun customer.');
        }
        return view('admin.customers.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (!$user->hasRole('user')) {
            abort(403, 'Bukan akun customer.');
        }

        $rules = [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'address' => 'nullable|string|max:500',
        ];
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $validated = $request->validate($rules, [
            'name.required'  => 'Nama wajib diisi.',
            'email.unique'   => 'Email sudah digunakan.',
            'password.min'   => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'address' => $validated['address'] ?? null,
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.customers.index')
            ->with('success', "Data customer {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if (!$user->hasRole('user')) {
            abort(403, 'Bukan akun customer.');
        }

        $user->roles()->detach();
        $user->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }
}
