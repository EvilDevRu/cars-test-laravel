<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * @param Request $request
     * @return array
     */
    public function __invoke(Request $request): array
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Попытка аутентификации
        if (!Auth::attempt($credentials)) {
            throw new \RuntimeException('Неверный email и/или пароль');
        }

        $user = Auth::user();

        return [
            'token' => $user->createToken('auth-token')->plainTextToken,
        ];
    }
}
