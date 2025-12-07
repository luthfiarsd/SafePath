<?php

namespace App\Http\Controllers;

use App\Models\CrimeReport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CrimeReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $reports = CrimeReport::with('user')
            ->when(!Auth::user()->canManageReports(), function ($query) {
                return $query->where('user_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('crime-reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('crime-reports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'category' => 'required|in:theft,assault,vandalism,fraud,drug_related,other',
            'is_anonymous' => 'boolean',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $validated['user_id'] = $request->boolean('is_anonymous') ? null : Auth::id();
        $validated['is_anonymous'] = $request->boolean('is_anonymous');

        CrimeReport::create($validated);

        return redirect()->route('crime-reports.index')
            ->with('success', 'Laporan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CrimeReport $crimeReport): View
    {
        // Check if user can view this report
        if (!Auth::user()->canManageReports() && $crimeReport->user_id !== Auth::id()) {
            abort(403);
        }

        return view('crime-reports.show', compact('crimeReport'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CrimeReport $crimeReport): View
    {
        // Check if user can edit this report
        if (!Auth::user()->canManageReports() && $crimeReport->user_id !== Auth::id()) {
            abort(403);
        }

        return view('crime-reports.edit', compact('crimeReport'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CrimeReport $crimeReport): RedirectResponse
    {
        // Check if user can update this report
        if (!Auth::user()->canManageReports() && $crimeReport->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'category' => 'required|in:theft,assault,vandalism,fraud,drug_related,other',
            'status' => Auth::user()->canManageReports() ? 'required|in:pending,under_investigation,resolved,closed' : 'nullable',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        // Only admin/officer can update status
        if (!Auth::user()->canManageReports()) {
            unset($validated['status']);
        }

        $crimeReport->update($validated);

        return redirect()->route('crime-reports.index')
            ->with('success', 'Laporan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CrimeReport $crimeReport): RedirectResponse
    {
        // Check if user can delete this report
        if (!Auth::user()->canManageReports() && $crimeReport->user_id !== Auth::id()) {
            abort(403);
        }

        $crimeReport->delete();

        return redirect()->route('crime-reports.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}
