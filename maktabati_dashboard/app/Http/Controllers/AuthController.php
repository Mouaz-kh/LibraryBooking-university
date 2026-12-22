<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Mock owner account until the backend provides a login API.
    private const MOCK_PHONE = '0900000000';

    private const MOCK_PASSWORD = '123456';

    public function showLogin()
    {
        if (session()->has('admin')) {
            return redirect()->route('books.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if ($data['phone'] !== self::MOCK_PHONE || $data['password'] !== self::MOCK_PASSWORD) {
            return back()->withInput($request->only('phone'))
                ->withErrors(['phone' => __('Wrong phone number or password.')]);
        }

        $request->session()->regenerate();
        $request->session()->put('admin', ['name' => 'صاحب المكتبة', 'phone' => $data['phone']]);

        return redirect()->route('books.index');
    }

    public function logout(Request $request)
    {
        // keep the chosen language after logout
        $locale = $request->session()->get('locale');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($locale) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->route('login');
    }

    public function switchLocale(string $locale)
    {
        abort_unless(in_array($locale, ['ar', 'en']), 404);
        session()->put('locale', $locale);

        return back();
    }
}
