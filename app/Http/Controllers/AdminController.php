<?php

namespace App\Http\Controllers;

use App\Models\CrimeReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalReports = CrimeReport::count();
        $pendingReports = CrimeReport::where('status', 'pending')->count();
        $underInvestigationReports = CrimeReport::where('status', 'under_investigation')->count();
        $resolvedReports = CrimeReport::where('status', 'resolved')->count();

        $recentReports = CrimeReport::with('user')
            ->latest()
            ->take(5)
            ->get();

        $reportsByCategory = CrimeReport::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get();

        return view('admin.dashboard', compact(
            'totalReports',
            'pendingReports',
            'underInvestigationReports',
            'resolvedReports',
            'recentReports',
            'reportsByCategory'
        ));
    }

    public function reports(): View
    {
        $reports = CrimeReport::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.reports', compact('reports'));
    }

    public function updateReportStatus(Request $request, CrimeReport $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,under_investigation,resolved,closed'
        ]);

        $report->update($validated);

        return redirect()->back()->with('success', 'Status laporan berhasil diupdate!');
    }
}
