<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Document;
use App\Models\Approval;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $approvals = Approval::with(['document.user', 'approver'])
            ->where('approver_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        return Inertia::render('Approvals/Index', [
            'approvals' => $approvals
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Approval $approval)
    {
        $approval->load(['document.user', 'approver']);

        return Inertia::render('Approvals/Show', [
            'approval' => $approval
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Approval $approval)
    {
        if ($approval->approver_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'comments' => 'nullable|string|max:1000'
        ]);

        $approval->update($validated);

        $document = $approval->document;
        
        if ($approval->status === 'rejected') {
            $document->update(['status' => 'rejected']);
        } elseif ($document->isFullyApproved()) {
            $document->update(['status' => 'approved']);
        }

        return redirect()->route('approvals.index')
            ->with('success', 'Document ' . $validated['status'] . ' successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
