<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use App\Models\Gedung;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RuangController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'gedung_id' => ['nullable', 'integer', 'exists:gedungs,id'],
        ]);

        $cari = trim((string) ($filter['cari'] ?? ''));
        $gedungId = $filter['gedung_id'] ?? null;
        $gedungs = Gedung::orderBy('nama')->get();

        $ruangs = Ruang::with('gedung')
            ->when($cari !== '', fn ($query) =>
                $query->where('nama', 'like', '%'.$cari.'%'))
            ->when($gedungId, fn ($query, $id) =>
                $query->where('gedung_id', $id))
            ->orderBy('kode')
            ->get();

        return view('ruang.index', compact(
            'ruangs', 'gedungs', 'cari', 'gedungId'
        ));
    }

    public function create(): View
    {
        return view('ruang.form', [
            'ruang' => new Ruang(),
            'gedungs' => Gedung::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:10', 'unique:ruangs,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'gedung_id' => ['required', 'integer', 'exists:gedungs,id'],
        ]);

        Ruang::create($data);

        return redirect()->route('ruang.index')->with('status', 'Ruang berhasil ditambahkan.');
    }

    public function edit(Ruang $ruang): View
    {
        return view('ruang.form', [
            'ruang' => $ruang,
            'gedungs' => Gedung::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Ruang $ruang): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('ruangs', 'kode')->ignore($ruang->id)],
            'nama' => ['required', 'string', 'max:255'],
            'gedung_id' => ['required', 'integer', 'exists:gedungs,id'],
        ]);

        $ruang->update($data);

        return redirect()->route('ruang.index')->with('status', 'Ruang berhasil diperbarui.');
    }

    public function destroy(Ruang $ruang): RedirectResponse
    {
        $ruang->delete();

        return redirect()->route('ruang.index')->with('status', 'Ruang berhasil dihapus.');
    }
}
