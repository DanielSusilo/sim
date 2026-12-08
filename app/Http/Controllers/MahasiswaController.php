<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of students (filtered & paginated).
     * Students (role mahasiswa) only see their own academic record.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $prodiId = $request->query('prodi_id', '');
        $angkatan = $request->query('angkatan', '');

        $query = Mahasiswa::query()->with('programStudi');

        if ($user->isMahasiswa()) {
            $query->where(function ($sub) use ($user) {
                $sub->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            });
        } else {
            if ($search !== '') {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nim', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($prodiId !== '') {
                $query->where('prodi_id', $prodiId);
            }

            if ($angkatan !== '') {
                $query->where('angkatan', $angkatan);
            }
        }

        $mahasiswa = $query->orderBy('nim')->paginate(10)->withQueryString();
        $prodis = Prodi::orderBy('nama')->get();
        $angkatans = Mahasiswa::query()
            ->whereNotNull('angkatan')
            ->where('angkatan', '!=', '')
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan');

        return view('mahasiswa.index', compact(
            'mahasiswa',
            'prodis',
            'angkatans',
            'search',
            'prodiId',
            'angkatan'
        ));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create(Request $request): View
    {
        $this->authorizeStaff($request->user());

        $prodis = Prodi::orderBy('nama')->get();

        return view('mahasiswa.create', compact('prodis'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeStaff($request->user());

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:30', 'unique:mahasiswas,nim'],
            'nama' => ['required', 'string', 'max:150'],
            'prodi_id' => ['required', 'exists:prodis,id'],
            'angkatan' => ['required', 'string', 'max:10'],
            'email' => ['required', 'email', 'max:150', 'unique:mahasiswas,email'],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'prodi_id.required' => 'Program studi wajib dipilih.',
            'prodi_id.exists' => 'Program studi tidak valid.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh mahasiswa lain.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        $prodi = Prodi::findOrFail($validated['prodi_id']);
        $linkedUser = User::where('email', $validated['email'])->first();

        $mhs = Mahasiswa::create([
            'user_id' => $linkedUser?->id,
            'nim' => trim($validated['nim']),
            'nama' => trim($validated['nama']),
            'prodi_id' => $prodi->id,
            'prodi' => $prodi->nama,
            'angkatan' => trim($validated['angkatan']),
            'email' => trim($validated['email']),
            'alamat' => trim($validated['alamat']),
        ]);

        ActivityLog::record('create', "Menambahkan data mahasiswa {$mhs->nama} ({$mhs->nim})", $mhs);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified student.
     */
    public function show(Request $request, string $id): View
    {
        $mahasiswa = Mahasiswa::with(['programStudi', 'user'])->findOrFail($id);
        $user = $request->user();

        if ($user->isMahasiswa() && $mahasiswa->user_id !== $user->id && $mahasiswa->email !== $user->email) {
            abort(403, 'Anda hanya dapat melihat informasi akademik milik Anda sendiri.');
        }

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Request $request, string $id): View
    {
        $this->authorizeStaff($request->user());

        $mahasiswa = Mahasiswa::findOrFail($id);
        $prodis = Prodi::orderBy('nama')->get();

        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $this->authorizeStaff($request->user());

        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:30', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)],
            'nama' => ['required', 'string', 'max:150'],
            'prodi_id' => ['required', 'exists:prodis,id'],
            'angkatan' => ['required', 'string', 'max:10'],
            'email' => ['required', 'email', 'max:150', Rule::unique('mahasiswas', 'email')->ignore($mahasiswa->id)],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'prodi_id.required' => 'Program studi wajib dipilih.',
            'prodi_id.exists' => 'Program studi tidak valid.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh mahasiswa lain.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        $prodi = Prodi::findOrFail($validated['prodi_id']);
        $linkedUser = User::where('email', $validated['email'])->first();

        $mahasiswa->update([
            'user_id' => $mahasiswa->user_id ?? $linkedUser?->id,
            'nim' => trim($validated['nim']),
            'nama' => trim($validated['nama']),
            'prodi_id' => $prodi->id,
            'prodi' => $prodi->nama,
            'angkatan' => trim($validated['angkatan']),
            'email' => trim($validated['email']),
            'alamat' => trim($validated['alamat']),
        ]);

        ActivityLog::record('update', "Memperbarui data mahasiswa {$mahasiswa->nama} ({$mahasiswa->nim})", $mahasiswa);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Request $request, string $id): RedirectResponse
    {
        $this->authorizeStaff($request->user());

        $mahasiswa = Mahasiswa::findOrFail($id);
        $label = "{$mahasiswa->nama} ({$mahasiswa->nim})";
        $mahasiswa->delete();

        ActivityLog::record('delete', "Menghapus data mahasiswa {$label}");

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function authorizeStaff(User $user): void
    {
        if (! $user->isStaff()) {
            abort(403, 'Hanya Admin atau Operator yang dapat mengelola data mahasiswa.');
        }
    }
}
