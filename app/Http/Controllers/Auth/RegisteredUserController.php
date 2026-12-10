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
     * @throws ValidationException
     */
        public function store(Request $request): RedirectResponse{
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class.',username'],
            'password' => ['required', 'string'],
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        // $user という新しいユーザーが登録された（Registered）という出来事をシステムに通知
        event(new Registered($user));

        // 「今作成した $user を、ログイン済みの状態にしてセッションに記録する」処理
        Auth::login($user);

        return redirect()->route('stores.index');
    }
}
