<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginOtpStoreRequest;
use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginOtpController extends Controller
{
    public function create(Request $request): View
    {
        return view('login-otp.create', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function store(LoginOtpStoreRequest $request): RedirectResponse
    {
        $loginOtp = LoginOtp::create($request->validated());

        return redirect()->route('login-otps.show', $loginOtp);
    }

    public function show(Request $request, LoginOtp $loginOtp): View
    {
        $loginOtp->load('user');

        return view('login-otp.show', [
            'loginOtp' => $loginOtp,
        ]);
    }
}
