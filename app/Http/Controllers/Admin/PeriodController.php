<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternshipPeriod;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    public function index()
    {
        $periods = InternshipPeriod::latest()->paginate(10);
        return view('admin.periods.index', compact('periods'));
    }

    public function create(): View
{
    return view('admin.periods.form', [
        'period' => new InternshipPeriod(),
    ]);
}

   public function store(Request $request): RedirectResponse
{
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:internship_periods,name'],
    ]);

    InternshipPeriod::create($data);

    return redirect()->route('admin.periods.index')
        ->with('status', 'Periode magang berhasil dibuat.');
}

    public function edit(InternshipPeriod $period)
    {
        return view('admin.periods.form', compact('period'));
    }

    public function update(Request $request, InternshipPeriod $period)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:internship_periods,name,' . $period->id,
        ]);

        $period->update($validated);

        return redirect()->route('admin.periods.index')
            ->with('success', 'Master Periode Magang berhasil diperbarui.');
    }

    public function destroy(InternshipPeriod $period)
    {
        $period->delete();

        return redirect()->route('admin.periods.index')
            ->with('success', 'Master Periode Magang berhasil dihapus.');
    }
}