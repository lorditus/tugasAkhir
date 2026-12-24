<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function index()
    {
        $student = Auth::user()->load('studentProfile');

        return view('murid.pengaturan.index', [
            'user'    => $student,
            'profile' => $student->studentProfile,
        ]);
    }

    public function update(Request $request)
    {
        $student = Auth::user();

        $validated = $request->validate([
            'username'  => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($student->id)],
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($student->id)],
            'phone'     => ['nullable', 'string', 'max:30', 'regex:/^\\+?[0-9][0-9\\s().-]*$/'],
            'bio'       => ['nullable', 'string'],
            'photo'     => ['nullable', 'image', 'max:2048'],
        ], [
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berupa huruf, angka, strip (-), atau garis bawah (_).',
            'username.unique'     => 'Username ini sudah digunakan oleh akun lain.',
            'email.unique'        => 'Email ini sudah digunakan oleh akun lain.',
            'phone.regex'         => 'Nomor telepon hanya boleh berisi angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip.',
        ]);

        $userUpdate = [];
        if ($student->email !== $validated['email']) {
            $userUpdate['email'] = $validated['email'];
        }
        if ($student->username !== $validated['username']) {
            $userUpdate['username'] = $validated['username'];
        }
        if (!empty($userUpdate)) {
            $student->update($userUpdate);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            if ($student->studentProfile?->photo) {
                Storage::disk('public')->delete($student->studentProfile->photo);
            }
            $photoPath = $request->file('photo')->store('photos/students', 'public');
        }

        $profileData = [
            'full_name' => $validated['full_name'],
            'phone'     => $validated['phone'] ?? null,
            'bio'       => $validated['bio'] ?? null,
        ];

        if ($photoPath) {
            $profileData['photo'] = $photoPath;
        }

        StudentProfile::updateOrCreate(
            ['user_id' => $student->id],
            $profileData
        );

        return back()->with('success', 'Profil dan username berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->with('error', 'Password saat ini tidak sesuai.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}
