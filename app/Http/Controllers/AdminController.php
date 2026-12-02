<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        return view('admin.dashboard', compact('totalCourses', 'totalParticipants', 'totalEnrollments'));
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi input
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id, // Abaikan email milik sendiri
            'password' => 'nullable|min:6|confirmed', // confirmed = harus ada input password_confirmation
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
        ]);

        // Update Nama & Email
        $user->name = $data['name'];
        $user->email = $data['email'];

        // Update Password (hanya jika diisi)
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('success', 'Profil dan password berhasil diperbarui!');
    }
}