<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function showRegister(): View
    {
        return view('users.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $this->analytics->track(
            key: Analytic::KEY_USER_REGISTERED,
            metadata: ['email' => $user->email],
            userId: $user->id,
            request: $request,
        );

        return redirect()->route('products.index')
            ->with('success', '¡Cuenta creada correctamente! Bienvenido a la tienda.');
    }

    public function showLogin(): View
    {
        return view('users.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales introducidas no son correctas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $this->analytics->track(
            key: Analytic::KEY_USER_LOGIN,
            metadata: ['email' => Auth::user()->email],
            userId: Auth::id(),
            request: $request,
        );

        return redirect()->intended(route('products.index'))
            ->with('success', 'Sesión iniciada correctamente.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        if ($userId) {
            $this->analytics->track(
                key: Analytic::KEY_USER_LOGOUT,
                userId: $userId,
                request: $request,
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index')
            ->with('success', 'Has cerrado sesión.');
    }

    public function edit(Request $request): View
    {
        $user = $request->user();
        $recentOrders = $user->orders()->with('items')->take(5)->get();

        return view('users.profile', compact('user', 'recentOrders'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->address = $validated['address'] ?? null;
        $user->city = $validated['city'] ?? null;
        $user->postal_code = $validated['postal_code'] ?? null;

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        $this->analytics->track(
            key: Analytic::KEY_USER_UPDATED,
            metadata: ['updated_fields' => array_keys(array_filter($validated))],
            userId: $user->id,
            request: $request,
        );

        return redirect()->route('profile.edit')
            ->with('success', 'Tus datos han sido actualizados.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (! Hash::check($request->input('current_password'), $user->password)) {
            return back()
                ->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
        }

        $this->analytics->track(
            key: Analytic::KEY_USER_DELETED,
            metadata: ['email' => $user->email],
            userId: $user->id,
            request: $request,
        );

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('products.index')
            ->with('success', 'Tu cuenta ha sido eliminada permanentemente.');
    }
}
