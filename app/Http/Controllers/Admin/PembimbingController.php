<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PembimbingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $pembimbing = User::where('role','pembimbing')
        ->get();
        return view('admin.pembimbing.index',  compact('pembimbing'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.pembimbing.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'name' =>'required|string',
            'email' =>'required|email|unique:users,email',
            'password' => 'required',
            'role' => 'required'
        ]);

        $user = new user();
        $user->name = $data['name']; 
         $user->email = $data['email'];
          $user->password = bcrypt($data['password']);
           $user->role = $data['role'];
            $user->save();

        return redirect()->route('admin.pembimbing.index')->with('success','pembimbing berhasil ditemukan');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
