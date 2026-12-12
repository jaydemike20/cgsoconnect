<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CgsoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        return view('home');
    }

    public function indexAbout()
    {
        

        return view('about');
    }

    public function indexSystem()
    {
        

        return view('system');
    }
    
    
    public function indexAccomplishment()
    {
        

        return view('accomplishment');
    }
    
    public function indexContactUs()
    {
        

        return view('contact');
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
    public function show(string $id)
    {
        //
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
