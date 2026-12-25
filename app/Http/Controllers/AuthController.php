<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Форма регистрации
    public function create()#
    {
        return view('auth.signin');
    }

    // Сохранение пользователя в БД
    public function registration(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);
        $user = new User([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        $user->role_id = Role::where('name', 'reader')->value('id');
        $user->save();
        

        return redirect('/login')->with('success', 'Регистрация прошла успешно. Войдите в систему.');
    }

    // Форм вх
    public function login()
    {
        return view('auth.login');
    }

    // Ау и выд то
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Неверный email или пароль'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $token = $request->user()->createToken('web-token')->plainTextToken;
        $request->session()->put('api_token', $token);

        return redirect('/');
    }

    // Вы
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}