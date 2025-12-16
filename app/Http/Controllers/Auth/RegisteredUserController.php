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
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
public function store(Request $request): \Illuminate\Http\RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:users'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:6', 'confirmed'],
        'full_name' => [
            'required',
            'string',
            'max:255',
            'regex:/^[а-яА-ЯёЁ\s]+$/u'  // Только кириллица и пробелы
        ],
        'phone' => ['required', 'string', 'max:20'],
    ]);

    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'full_name' => $request->full_name,  // ✅ Обязательно!
        'phone' => $request->phone,          // ✅ Обязательно!
    ]);

//        event(new Registered($user));

    \Illuminate\Support\Facades\Auth::login($user);

    return redirect(route('dashboard'));
}
}