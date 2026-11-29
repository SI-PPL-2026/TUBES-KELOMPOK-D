<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman kelola profil / akun (Read).
     */
    public function edit()
    {
        $user = Auth::user();

        $campuses = [
            'Universitas Jenderal Soedirman (UNSOED)',
            'UIN Prof. K.H. Saifuddin Zuhri (UIN Saizu)',
            'Universitas Muhammadiyah Purwokerto (UMP)',
            'Institut Teknologi Telkom Purwokerto',
            'Universitas Amikom Purwokerto',
            'Universitas Harapan Bangsa (UHB)',
            'Universitas Perwira Purbalingga (UNPERBA)',
            'STIE YPPI Purbalingga',
            'STKIP Purbalingga',
            'Politeknik Purbalingga',
            'Lainnya (Area Purwokerto / Purbalingga)',
        ];

        $stats = [
            'aid_requests' => $user->aidRequests()->count(),
            'donations' => $user->donations()->count(),
            'total_donated' => $user->donations()->where('status', 'verified')->sum('amount'),
        ];

        return view('profile.index', compact('user', 'campuses', 'stats'));
    }

    /**
     * Perbarui data profil pengguna (Update).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20'],
            'university' => ['nullable', 'string', 'max:255'],
            'student_id' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'phone.required' => 'Nomor WhatsApp / Telepon wajib diisi.',
            'profile_photo.image' => 'File foto profil harus berupa gambar.',
            'profile_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Upload Foto Profil jika ada
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                $oldPath = ltrim(str_replace('/storage/', '', $user->profile_photo), '/');
                Storage::disk('public')->delete($oldPath);
            }

            $file = $request->file('profile_photo');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('avatars', $filename, 'public');
            $validated['profile_photo'] = '/storage/' . $path;
        }

        /** @var User $user */
        $user->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Data profil Anda berhasil diperbarui!');
    }

    /**
     * Perbarui kata sandi pengguna (Update Password).
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Kata sandi Anda berhasil diperbarui!');
    }

    /**
     * Hapus akun pengguna secara permanen (Delete).
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password_delete' => ['required', 'current_password'],
        ], [
            'password_delete.required' => 'Silakan masukkan kata sandi Anda untuk konfirmasi.',
            'password_delete.current_password' => 'Kata sandi yang Anda masukkan salah.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($user->profile_photo) {
            $oldPath = ltrim(str_replace('/storage/', '', $user->profile_photo), '/');
            Storage::disk('public')->delete($oldPath);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Akun Anda telah berhasil dihapus secara permanen dari sistem SIDAPUR.');
    }
}
