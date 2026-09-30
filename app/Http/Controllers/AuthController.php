<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if ($request->filled('name') || $request->filled('no_absen')) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:100'],
                'no_absen' => ['nullable', 'string', 'max:20'],
                'avatar' => ['nullable', 'string', 'in:co,ce'],
            ]);

            $name = trim($data['name']);
            $noAbsen = isset($data['no_absen']) && trim($data['no_absen']) !== '' ? trim($data['no_absen']) : null;
            $avatar = $data['avatar'] ?? 'co';

            $user = null;

            if (!empty($noAbsen)) {
                $userByAbsen = User::where('is_admin', 0)->where('no_absen', $noAbsen)->first();

                if ($userByAbsen) {
                    if (strcasecmp($userByAbsen->name, $name) === 0) {
                        $user = $userByAbsen;
                    } else {
                        return back()
                            ->withInput()
                            ->withErrors(['no_absen' => 'Nomor absen ' . $noAbsen . ' sudah digunakan oleh ' . $userByAbsen->name . '. Silakan gunakan nomor absenmu sendiri!']);
                    }
                } else {
                    $userByName = User::where('is_admin', 0)->where('name', $name)->first();

                    if ($userByName) {
                        $userByName->update(['no_absen' => $noAbsen]);
                        $user = $userByName;
                    } else {
                        $cleanName = strtolower(preg_replace('/[^a-z0-9]/', '', $name)) ?: 'siswa';
                        $emailPrefix = "absen_{$noAbsen}_{$cleanName}";
                        $email = $emailPrefix . '@sabi.local';

                        if (User::where('email', $email)->exists()) {
                            $email = $emailPrefix . '_' . time() . '@sabi.local';
                        }

                        $user = User::create([
                            'name' => $name,
                            'no_absen' => $noAbsen,
                            'email' => $email,
                            'password' => bcrypt('sabi123'),
                            'avatar' => $avatar,
                        ]);
                    }
                }
            } else {
                $user = User::where('is_admin', 0)->where('name', $name)->first();

                if (! $user) {
                    $cleanName = strtolower(preg_replace('/[^a-z0-9]/', '', $name)) ?: 'siswa';
                    $email = "{$cleanName}_" . time() . '@sabi.local';

                    $user = User::create([
                        'name' => $name,
                        'no_absen' => null,
                        'email' => $email,
                        'password' => bcrypt('sabi123'),
                        'avatar' => $avatar,
                    ]);
                }
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('menu'));
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('menu'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $data['avatar'] = 'co';

        $user = User::create($data);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('menu');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to('/');
    }
}
