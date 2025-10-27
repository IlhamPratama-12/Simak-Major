<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     *  halaman profil user
     */
    public function show(): View
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    /**
     *  halaman edit profil
     */
    public function edit(): View
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    /**
     * Update data profil 
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->nip = $request->nip;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;
        $user->tempat_lahir = $request->tempat_lahir;
        $user->tanggal_lahir = $request->tanggal_lahir;
        $user->jenis_kelamin = $request->jenis_kelamin;
        $user->agama = $request->agama;
        $user->alamat = $request->alamat;
        $user->mata_pelajaran = $request->mata_pelajaran;
        $user->kelas_diampu = $request->kelas_diampu;
        $user->jabatan = $request->jabatan;
        $user->tanggal_masuk = $request->tanggal_masuk;
        $user->pendidikan = $request->pendidikan;
        $user->status_kepegawaian = $request->status_kepegawaian;

        // Update foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $user->foto = file_get_contents($file->getRealPath());
        }

        $user->save();

        return Redirect::route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update password 
     */
        public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return Redirect::back()->with('error', 'Password lama salah!');
        }
        $user->password = Hash::make($request->new_password);
        $user->last_password_changed_at = now();
        $user->save();
        $user->refresh();
        Auth::setUser($user);

        return redirect()->route('profile.show')->with('success', 'Password berhasil diganti!');
    }
    /**
     *  avatar user (foto profil)
     */
    public function avatar($id)
    {
        $user = \App\Models\User::findOrFail($id);

        if ($user->foto) {
            return response($user->foto)->header('Content-Type', 'image/jpeg');
        }

        return redirect('https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=435ebe&color=fff');
    }
}
