<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leads;

class LeadsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leads = Leads::all();
        return view('leads.index', compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:leads',
            'message' => 'required|string',
        ]);

        Leads::create($request->all());

        return redirect()->route('leads.index')
                         ->with('success', 'Lead created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lead = Leads::findOrFail($id);
        return view('leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lead = Leads::findOrFail($id);
        return view('leads.edit', compact('lead'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lead = Leads::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:leads,email,' . $lead->id,
            'message' => 'required|string',
        ]);

        $lead->update($request->all());

        return redirect()->route('leads.index')
                         ->with('success', 'Lead updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lead = Leads::findOrFail($id);
        $lead->delete();

        return redirect()->route('leads.index')
                         ->with('success', 'Lead deleted successfully!');
    }

    /**
     * REST API: return JSON list of leads
    */

    public function apiIndex()
    {
        return response()->json(Leads::all());
    }
}
