<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class RegisterController extends Controller
{
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'confirmed', 'min:8', 'regex:/^[A-Z](?=.*[a-z])(?=.*\d).+$/'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus diawali huruf kapital serta mengandung huruf kecil dan angka.',
        ]);
    }

    protected function create(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => 'pembeli',
            'password' => Hash::make($data['password']),
        ]);

        Role::firstOrCreate(['name' => 'pembeli', 'guard_name' => 'web']);
        $user->assignRole('pembeli');

        return $user;
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $this->validator($request->all())->validate();
        $user = $this->create($validated);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('home');
    }
}
