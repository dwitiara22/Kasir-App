<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class KasirController extends Controller
{
    public function index()
    {
        // Mengambil user dengan role 2 (Kasir)
        // Diurutkan berdasarkan no_loket agar rapi (Kasir 01, Kasir 02, dst)
        $users = User::where('role', 2)
            ->orderBy('no_loket', 'asc')
            ->get();

        return view('master.kasir.index', compact('users'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'nik'      => 'nullable|numeric|digits:16|unique:users,nik',
            'no_hp'    => 'nullable|string|max:15',
            'no_loket' => 'nullable|string|max:50', // Validasi loket
        ], [
            // Pesan error kustom (Opsional)
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email sudah terdaftar.',
            'nik.digits'     => 'NIK harus tepat 16 digit angka.',
            'nik.unique'     => 'NIK sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'nik'      => $request->nik,
                'no_hp'    => $request->no_hp,
                'no_loket' => $request->no_loket, // Simpan No Loket
                'role'     => 2, // Tetapkan sebagai Kasir
                'password' => Hash::make('kasir123'), // Password default
            ]);

            return redirect()->route('master.kasir.index')
                ->with('success', 'Petugas Kasir ' . $request->name . ' berhasil didaftarkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'nik'      => 'nullable|numeric|digits:16|unique:users,nik,' . $id,
            'no_hp'    => 'nullable|string|max:15',
            'no_loket' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $user->update([
                'name'     => $request->name,
                'email'    => $request->email,
                'nik'      => $request->nik,
                'no_hp'    => $request->no_hp,
                'no_loket' => $request->no_loket, // Update No Loket
            ]);

            return redirect()->route('master.kasir.index')
                ->with('success', 'Data Kasir ' . $request->name . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui data.');
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $nama = $user->name;
            $user->delete();

            return redirect()->route('master.kasir.index')
                ->with('success', 'Akun Kasir ' . $nama . ' telah dihapus dari sistem.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data.');
        }
    }
}
