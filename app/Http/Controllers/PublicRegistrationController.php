<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Storage;

class PublicRegistrationController extends Controller
{
    public function create()
    {
        $courses = Course::where('status', 'open')->get();
        return view('public.register', compact('courses'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Dasar
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Cek apakah Course yang dipilih statusnya OPEN (Sesuai Tabel Uji)
        $course = Course::find($data['course_id']);
        if ($course->status !== 'open') {
            return back()->withErrors(['course_id' => 'Pendaftaran ditolak. Kursus ini sudah ditutup (Closed).'])->withInput();
        }

        // 3. Cek Participant (Email baru atau lama)
        $participant = Participant::where('email', $data['email'])->first();
        $photoPath = $participant ? $participant->photo : null; // Ambil foto lama jika ada

        // 4. Logika Upload / Ganti Foto
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada (agar tidak menumpuk di storage)
            if ($participant && $participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }
            // Simpan foto baru
            $photoPath = $request->file('photo')->store('participants', 'public');
        }

        // 5. Buat atau Update Participant
        if (!$participant) {
            $participant = Participant::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'photo' => $photoPath,
            ]);
        } else {
            // Update data dan foto jika dia participant lama
            $participant->update([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'photo' => $photoPath,
            ]);
        }

        // 6. Cek Duplikasi Enrollment
        $isEnrolled = Enrollment::where('participant_id', $participant->id)
                                ->where('course_id', $data['course_id'])
                                ->exists();

        if ($isEnrolled) {
            return back()->withErrors(['email' => 'Email ini sudah terdaftar pada kursus yang dipilih.'])->withInput();
        }

        // 7. Simpan Enrollment
        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $data['course_id'],
            'status' => 'registered',
        ]);

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil!');
    }
}