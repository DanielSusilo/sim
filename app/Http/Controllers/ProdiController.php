<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdiController extends Controller
{
    /**
     * Display a listing of study programs.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $prodis = Prodi::query()
            ->withCount('mahasiswas')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('prodi.index', compact('prodis', 'search'));
    }

    /**
     * Show the form for creating a new study program.
     */
    public function create(): View
    {
        return view('prodi.create');
    }

    /**
     * Store a newly created study program.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:prodis,kode'],
            'nama' => ['required', 'string', 'max:150'],
        ], [
            'kode.required' => 'Kode program studi wajib diisi.',
            'kode.unique' => 'Kode program studi sudah digunakan.',
            'nama.required' => 'Nama program studi wajib diisi.',
        ]);

        $prodi = Prodi::create([
            'kode' => Str::upper(trim($validated['kode'])),
            'nama' => trim($validated['nama']),
        ]);

        ActivityLog::record('create', "Menambahkan program studi {$prodi->kode} - {$prodi->nama}", $prodi);

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified study program.
     */
    public function edit(Prodi $prodi): View
    {
        return view('prodi.edit', compact('prodi'));
    }

    /**
     * Update the specified study program.
     */
    public function update(Request $request, Prodi $prodi): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('prodis', 'kode')->ignore($prodi->id)],
            'nama' => ['required', 'string', 'max:150'],
        ], [
            'kode.required' => 'Kode program studi wajib diisi.',
            'kode.unique' => 'Kode program studi sudah digunakan.',
            'nama.required' => 'Nama program studi wajib diisi.',
        ]);

        $prodi->update([
            'kode' => Str::upper(trim($validated['kode'])),
            'nama' => trim($validated['nama']),
        ]);

        // Keep legacy string column in sync for linked students
        $prodi->mahasiswas()->update(['prodi' => $prodi->nama]);

        ActivityLog::record('update', "Memperbarui program studi {$prodi->kode} - {$prodi->nama}", $prodi);

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    /**
     * Remove the specified study program.
     */
    public function destroy(Prodi $prodi): RedirectResponse
    {
        $nama = "{$prodi->kode} - {$prodi->nama}";
        $prodi->delete();

        ActivityLog::record('delete', "Menghapus program studi {$nama}");

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
