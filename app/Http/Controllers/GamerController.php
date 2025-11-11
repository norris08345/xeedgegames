<?php

namespace App\Http\Controllers;

use App\Models\Gamer;
use Illuminate\Http\Request;

class GamerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gamers = Gamer::all();
        return view('gamers.index',compact('gamers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gamers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'=>'required|unique:gamers',
            'password'=>'required'
        ]);
        Gamer::create($request->all());
        return redirect()->route('gamers.index')->with('success','User added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gamer $gamer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $gamer = Gamer::findOrFail($id);
        return view('gamers.edit', compact('gamer'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'username'=>'required|unique:gamers,username,'.$id,
            'password'=>'required',
        ]);
        $gamer = Gamer::findOrFail($id);
        $gamer->update($request->all());
        return redirect()->route('gamers.index')->with('success', 'User updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $gamer = Gamer::findOrFail($id);
        $gamer->delete();
        return redirect()->route('gamers.index')->with('success', 'User deleted successfully!');

    }
}
