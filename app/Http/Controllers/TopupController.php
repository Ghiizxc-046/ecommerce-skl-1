<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $topups = Topup::all();
        return view('topups.index', compact('topups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('topups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $topup = Topup::create($request->all());
        $success = "Topup added successfully";
        return redirect()->route('topups.index')->with('success', $success);
    }

    /**
     * Display the specified resource.
     */
    public function show(Topup $topup)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Topup $topup)
    {
         $topup->update($request->all());
        $success = "Topup updated successfully";
        return redirect()->route('topups.index')->with('success', $success);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Topup $topup)
    {
         $topup->update($request->all());
        $success = "Topup updated successfully";
        return redirect()->route('topups.index')->with('success', $success);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Topup $topup)
    {
        $topup->delete();
        $success = "Topup deleted successfully";
        return redirect()->route('topups.index')->with('success', $success);
    }
}
