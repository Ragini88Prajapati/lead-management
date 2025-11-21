<?php

namespace App\Http\Controllers\Api;

use App\Models\Lead;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LeadApiController extends Controller
{
    public function index()
    {
        return response()->json(Lead::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email'=> 'required|email|unique:leads',
            'message'=>'required',
        ]);

        $lead = Lead::create($request->all());

        return response()->json(['message'=>'Lead Added','data'=>$lead], 201);
    }

    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:leads,email,'.$lead->id,
            'message'=>'required',
        ]);

        $lead->update($request->all());

        return response()->json(['message'=>'Updated', 'data'=>$lead], 200);
    }

    public function destroy($id)
    {
        Lead::findOrFail($id)->delete();

        return response()->json(['message'=>'Lead deleted'], 200);
    }
}
