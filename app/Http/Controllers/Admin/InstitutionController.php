<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function index()
    {
        $institutions = Institution::latest()->paginate(10);
        return view('admin.institutions.index', compact('institutions'));
    }

    public function create()
    {
        return view('admin.institutions.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:institutions,name',
        ]);

        Institution::create($validated);

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Master Institusi berhasil ditambahkan.');
    }

    public function edit(Institution $institution)
    {
        return view('admin.institutions.form', compact('institution'));
    }

    public function update(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:institutions,name,' . $institution->id,
        ]);

        $institution->update($validated);

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Master Institusi berhasil diperbarui.');
    }

    public function destroy(Institution $institution)
    {
        $institution->delete();

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Master Institusi berhasil dihapus.');
    }
}