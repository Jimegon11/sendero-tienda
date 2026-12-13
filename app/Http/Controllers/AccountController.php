<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function registerForm(): View
    {
        return view('account.auth', ['register' => true]);
    }

    public function loginForm(): View
    {
        return view('account.auth', ['register' => false]);
    }

    public function register(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);
        $user = User::create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)->max(72)],
        ]));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('products.index'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'max:72'],
        ]);
        $credentials['email'] = Str::lower($credentials['email']);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'El correo o la contraseña no son correctos.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('products.index'));
    }

    public function edit(): View
    {
        return view('account.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->normalizeEmail($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254', Rule::unique('users')->ignore($user)],
            'current_password' => ['bail', 'required', 'string', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)->max(72)],
        ]);

        $user->fill(['name' => $data['name'], 'email' => $data['email']]);

        if (filled($data['password'] ?? null)) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('status', 'Datos guardados.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['bail', 'required', 'string', 'current_password'],
        ]);

        $user = $request->user();
        $response = $this->logout($request);
        $user->delete();

        return $response->with('status', 'Cuenta eliminada.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index');
    }

    private function normalizeEmail(Request $request): void
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower($request->input('email'))]);
        }
    }
}
