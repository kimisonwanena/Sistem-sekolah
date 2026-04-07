<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('admin.profil.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->password && $request->password_confirmation) {
            if ($request->password === $request->password_confirmation) {
                $user->update([
                    'password' => Hash::make($request->password),
                ]);
            }
        }

        return redirect()->route('admin.profil.index')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updateFoto(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/foto_admin', $filename);
            
            if ($user->foto && file_exists(storage_path('app/public/foto_admin/' . $user->foto))) {
                unlink(storage_path('app/public/foto_admin/' . $user->foto));
            }

            $user->update(['foto' => $filename]);
        }

        return redirect()->route('admin.profil.index')->with('success', 'Foto profil berhasil diperbarui!');
    }
}

