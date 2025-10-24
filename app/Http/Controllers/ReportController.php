<?php

namespace App\Http\Controllers;


use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'agent') {
            // Agent: hanya lihat laporan sendiri
            $reports = Report::where('user_id', $user->id)->get();
        } elseif ($user->role === 'manager') {
            // Manager: input (create) + lihat semua laporan
            $reports = Report::all();
        } elseif ($user->role === 'admin') {
            // Admin: hanya input (create), tidak lihat laporan
            $reports = collect();  // Empty
        }
        return view('reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'manager'])) {
            abort(403);  // Unauthorized
        }
        return view('reports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'manager'])) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Report::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $user->id,
        ]);

        return redirect()->route('reports.index')->with('success', 'Report created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'manager']) || $report->user_id !== $user->id) {
            abort(403);
        }
        return view('reports.edit', compact('report'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'manager']) || $report->user_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            // Same as store
        ]);

        $report->update($request->only(['title', 'description']));
        return redirect()->route('reports.index')->with('success', 'Report updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'manager']) || $report->user_id !== $user->id) {
            abort(403);
        }
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Report deleted!');
    }
}
