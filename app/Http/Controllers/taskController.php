<?php

namespace App\Http\Controllers;

use App\Http\Requests\taskRequest;
use Illuminate\Http\Request;
use App\Models\task;

class taskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(taskRequest $request)
    {
        // yung task lang mag hohold ng mga value 
        $tasks = $request->validated();
        // ang pag tawag naman sa file(model ay itataype lang halimbawa sa baba)
        // important note at need mo mun mag use/import para magamit mo ang specfic na file
        task::create(attributes: $tasks);
        // parang location lang sa php
        return redirect('/');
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
