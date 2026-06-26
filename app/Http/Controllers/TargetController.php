<?php

namespace App\Http\Controllers;

use App\Models\target;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Target::all());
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
        $data = $request->validate([
            'name_target' => 'required',
            'amount_target' => 'required|numeric'
        ]);

        $target = Target::create($data);

        return response()->json($target);
    }

    /**
     * Display the specified resource.
     */
    public function show(target $target)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(target $target)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name_target' => 'required',
            'amount_target' => 'required|numeric'
        ]);

        $target = Target::findOrFail($id);

        $target->update($data);

        return response()->json($target);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $target = Target::findOrFail($id);

            $target->delete();

            return response()->json([
                'message' => 'Deleted successfully'
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
