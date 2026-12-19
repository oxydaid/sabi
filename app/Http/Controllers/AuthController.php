<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:100'],
            'no_absen' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'string', 'in:co,ce'],
        ]);

        $class = SchoolClass::where('code', Str::upper(trim($data['kode_kelas'])))->first();

        if (! $class || ! $class->is_active) {
            return back()
                ->withInput()
                ->withErrors(['kode_kelas' => $class
                    ? 'Kelas ini sedang ditutup. Tanyakan kepada gurumu.'
                    : 'Kode kelas tidak ditemukan. Periksa lagi kode dari gurumu.']);
        }

        $name = trim($data['name']);
        $noAbsen = isset($data['no_absen']) && trim($data['no_absen']) !== '' ? trim($data['no_absen']) : null;
        $avatar = $data['avatar'] ?? 'co';

        $user = null;

        if (!empty($noAbsen)) {
            $userByAbsen = User::where('is_admin', 0)->where('school_class_id', $class->id)->where('no_absen', $noAbsen)->first();

            if ($userByAbsen) {
                if (strcasecmp($userByAbsen->name, $name) === 0) {
                    $user = $userByAbsen;
                } else {
                    return back()
                        ->withInput()
                        ->withErrors(['no_absen' => 'Nomor absen ' . $noAbsen . ' sudah digunakan oleh ' . $userByAbsen->name . '. Silakan gunakan nomor absenmu sendiri!']);
                }
            } else {
                $userByName = User::where('is_admin', 0)->where('school_class_id', $class->id)->where('name', $name)->first();

                if ($userByName) {
                    $userByName->update(['no_absen' => $noAbsen]);
                    $user = $userByName;
                } else {
                    $user = User::create([
                        'name' => $name,
                        'no_absen' => $noAbsen,
                        'school_class_id' => $class->id,
                        'email' => Str::uuid().'@sabi.local',
                        'password' => bcrypt('sabi123'),
                        'avatar' => $avatar,
                    ]);
                }
            }
        } else {
            $user = User::where('is_admin', 0)->where('school_class_id', $class->id)->where('name', $name)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $name,
                    'no_absen' => null,
                    'school_class_id' => $class->id,
                    'email' => Str::uuid().'@sabi.local',
                    'password' => bcrypt('sabi123'),
                    'avatar' => $avatar,
                ]);
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('menu'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to('/');
    }
}
