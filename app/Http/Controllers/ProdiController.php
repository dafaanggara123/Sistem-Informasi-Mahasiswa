<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdiController extends Controller
{
    // Menampilkan dan mencari data program studi
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $prodis = Prodi::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('prodi.index', compact(
            'prodis',
            'search'
        ));
    }

    // Menampilkan formulir tambah
    public function create()
    {
        return view('prodi.create');
    }

    // Menyimpan data program studi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:prodi,kode',
            'nama' => 'required|string|max:255',
        ]);

        Prodi::create($validated);

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    // Menampilkan detail program studi
    public function show(string $id)
    {
        $prodi = Prodi::findOrFail($id);

        return view('prodi.show', compact('prodi'));
    }

    // Menampilkan formulir edit
    public function edit(string $id)
    {
        $prodi = Prodi::findOrFail($id);

        return view('prodi.edit', compact('prodi'));
    }

    // Memperbarui data program studi
    public function update(Request $request, string $id)
    {
        $prodi = Prodi::findOrFail($id);

        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('prodi', 'kode')->ignore($prodi->id),
            ],
            'nama' => 'required|string|max:255',
        ]);

        $prodi->update($validated);

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    // Menghapus data program studi
    public function destroy(string $id)
    {
        $prodi = Prodi::findOrFail($id);

        $prodi->delete();

        return redirect()->route('prodi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
