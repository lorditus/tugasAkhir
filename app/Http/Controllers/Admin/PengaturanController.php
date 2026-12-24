<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('teacherProfile');

        return view('admin.pengaturan.index', [
            'user'    => $user,
            'profile' => $user->teacherProfile,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user()->load('teacherProfile');

        $validated = $request->validate([
            'username'  => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users')->ignore($user->id)],
            'full_name' => ['required', 'string', 'max:150'],
            'email'     => ['required', 'string', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone'     => ['nullable', 'string', 'max:30', 'regex:/^\\+?[0-9][0-9\\s().-]*$/'],
            'bio'       => ['nullable', 'string'],
            'photo'     => ['nullable', 'image', 'max:2048'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip.',
        ]);

        $user->update([
            'username' => $validated['username'],
            'email' => $validated['email'],
        ]);

        $profileData = [
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('photos/admins', 'public');
            if ($user->teacherProfile?->photo) {
                Storage::disk('public')->delete($user->teacherProfile->photo);
            }
            $profileData['photo'] = $newPhotoPath;
        }

        TeacherProfile::updateOrCreate(['user_id' => $user->id], $profileData);

        return back()->with('success', 'Profil administrator berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password administrator berhasil diubah.');
    }
}
