<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Menampilkan daftar Manager (Role 1)
     */
    public function index()
    {
        $users = User::where('role', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('master.user.index', compact('users'));
    }

    /**
     * Menyimpan Manager Baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nik'   => 'nullable|numeric|digits:16|unique:users,nik',
            'no_hp' => 'nullable|string|max:15',
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email ini sudah digunakan.',
            'nik.unique'     => 'NIK sudah terdaftar.',
            'nik.digits'     => 'NIK harus 16 digit angka.',
            'nik.numeric'    => 'NIK harus berupa angka.',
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
                'role'     => 1,
                'password' => Hash::make('12345678'), // Password default untuk Manager
            ]);

            return redirect()->route('master.user.index')
                ->with('success', 'Akun Manager berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan sistem saat menyimpan data.');
        }
    }

    /**
     * Update Data Manager
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            // Ignore ID ini agar email/nik lama tidak dianggap duplikat saat update
            'email' => 'required|email|unique:users,email,' . $id,
            'nik'   => 'nullable|numeric|digits:16|unique:users,nik,' . $id,
            'no_hp' => 'nullable|string|max:15',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.unique'  => 'Email sudah digunakan oleh akun lain.',
            'nik.unique'    => 'NIK sudah terdaftar.',
            'nik.digits'    => 'NIK harus 16 digit.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
                'nik'   => $request->nik,
                'no_hp' => $request->no_hp,
            ]);

            return redirect()->route('master.user.index')
                ->with('success', 'Data Manager berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui data.');
        }
    }

    /**
     * Menghapus Data Manager
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return redirect()->route('master.user.index')
                ->with('success', 'Akun Manager berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data. Pastikan data tidak terikat dengan transaksi lain.');
        }
    }
}
