<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Services\BranchService;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    protected $branchService;

    public function __construct(BranchService $branchService)
    {
        $this->branchService = $branchService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branches = Branch::withCount(['warehouses', 'users', 'cashboxes'])->latest()->paginate(10);
        return view('dashboard.branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.branches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $branch = $this->branchService->createBranch($request->all());
        return redirect()->route('branches.index')
            ->with('success', 'Branch created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Branch $branch)
    {
        $branch->load(['warehouses', 'cashboxes', 'users']);
        return view('dashboard.branches.show', compact('branch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Branch $branch)
    {
        return view('dashboard.branches.edit', compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Branch $branch)
    {
        $this->branchService->updateBranch($branch->id,
            $request->only(['name', 'code', 'address', 'phone'])
        );

        return redirect()->route('branches.index')
            ->with('success', 'Branch updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Branch $branch)
    {
        abort(403, 'Branches cannot be deleted.');
    }

    public function toggleStatus(Branch $branch)
    {
        $branch = $this->branchService->toggleBranchStatus($branch->id);
        $message = $branch->is_active
            ? 'Branch activated successfully.'
            : 'Branch deactivated successfully.';

        return redirect()->route('branches.index')
            ->with('success', $message);
    }
}
