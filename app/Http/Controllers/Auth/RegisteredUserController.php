<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $nombre = $request->input('nombre');
        $apellido = $request->input('apellido');

        if (! $nombre && ! $apellido && $request->filled('name')) {
            $partes = preg_split('/\s+/', trim($request->input('name')), 2);
            $nombre = $partes[0] ?? '';
            $apellido = $partes[1] ?? '';
        }

        $request->validate([
            'nombre' => ['nullable', 'string', 'max:100', 'required_without:name'],
            'apellido' => ['nullable', 'string', 'max:100'],
            'name' => ['nullable', 'string', 'max:255', 'required_without:nombre'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => trim(($nombre ?? '').' '.($apellido ?? '')) ?: $request->input('name'),
            'nombre' => $nombre ?: $request->input('name'),
            'apellido' => $apellido ?? '',
            'telefono' => $request->telefono ?? '',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'admin' => false,
            'confirmado' => true,
            'token' => null,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
