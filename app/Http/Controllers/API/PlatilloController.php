<?php

namespace App\Http\Controllers\API;

use App\Models\Platillo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PlatilloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $platillos = Platillo::all();
        return response()->json($platillos,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $platillo = Platillo::create($request->all());
        return response()->json($platillo,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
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
        $platillo = Platillo::find($id);
        $platillo->delete();
        return response()->json(null,204);
    }
}
