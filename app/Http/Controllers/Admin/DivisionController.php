<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DivisionRequest;
use App\Models\Division;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function index(): View
    {
        $divisions = Division::query()
            ->withCount('vacancies')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.divisions.index', [
            'divisions' => $divisions,
        ]);
    }

    public function create(): View
    {
        return view('admin.divisions.form', [
            'division' => new Division(['is_active' => true]),
        ]);
    }

    public function store(DivisionRequest $request): RedirectResponse
    {
        Division::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.divisions.index')
            ->with('status', 'Data master divisi berhasil ditambahkan.');
    }

    public function edit(Division $division): View
    {
        return view('admin.divisions.form', [
            'division' => $division,
        ]);
    }

    public function update(DivisionRequest $request, Division $division): RedirectResponse
    {
        $division->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.divisions.index')
            ->with('status', 'Data master divisi berhasil diperbarui.');
    }

    public function destroy(Division $division): RedirectResponse
    {
        $division->delete();

        return redirect()->route('admin.divisions.index')
            ->with('status', 'Data master divisi berhasil dihapus.');
    }
}
