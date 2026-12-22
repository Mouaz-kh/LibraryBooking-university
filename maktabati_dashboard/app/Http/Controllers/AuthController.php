<?php

namespace App\Http\Controllers;

use App\Services\LibraryService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function showLogin()
    {
        if (session()->has('token')) {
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

        $result = $this->library->login($data['phone'], $data['password']);

        if (! $result) {
            return back()->withInput($request->only('phone'))
                ->withErrors(['phone' => __('Wrong phone number or password.')]);
        }

        [$user, $token] = $result;
        $request->session()->regenerate();
        $request->session()->put(['admin' => $user, 'token' => $token]);

        return redirect()->route('books.index');
    }

    public function logout(Request $request)
    {
        $this->library->logout();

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
