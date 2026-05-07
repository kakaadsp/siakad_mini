<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('prodi')) {
            $query->where('prodi', $request->prodi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mahasiswa = $query->latest()->paginate(10)->withQueryString();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:10|unique:mahasiswa,nim',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:mahasiswa,email',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'prodi' => 'required|string|max:50',
            'angkatan' => 'required|integer|min:2000|max:' . date('Y'),
            'ipk' => 'nullable|numeric|min:0|max:4',
            'status' => 'required|in:aktif,cuti,lulus,do',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('mahasiswa', 'public');
            $validated['foto'] = $path;
        }

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        // Update akan kita isi nanti
        $validated = $request->validate([
        'nim' => 'required|string|max:10|unique:mahasiswa,nim,' . $mahasiswa->id,
        'nama' => 'required|string|max:100',
        'email' => 'required|email|unique:mahasiswa,email,' . $mahasiswa->id,
        'jenis_kelamin' => 'required|in:L,P',
        'tanggal_lahir' => 'nullable|date',
        'alamat' => 'nullable|string',
        'no_hp' => 'nullable|string|max:15',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'prodi' => 'required|string|max:50',
        'angkatan' => 'required|integer|min:2000|max:' . date('Y'),
        'ipk' => 'nullable|numeric|min:0|max:4',
        'status' => 'required|in:aktif,cuti,lulus,do',
    ]);

    // Jika upload foto baru
    if ($request->hasFile('foto')) {
        // Hapus foto lama jika ada
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }
        $path = $request->file('foto')->store('mahasiswa', 'public');
        $validated['foto'] = $path;
    } else {
        // Jangan ubah foto jika tidak ada upload baru
        unset($validated['foto']);
    }

    $mahasiswa->update($validated);

    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil diubah.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        // Delete akan diisi nanti
        // Hapus file foto jika ada
    if ($mahasiswa->foto) {
        Storage::disk('public')->delete($mahasiswa->foto);
    }
    
    $mahasiswa->delete();
    
    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}