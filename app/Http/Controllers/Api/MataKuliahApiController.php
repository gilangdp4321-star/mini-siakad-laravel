<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahApiController extends Controller
{
    public function index()
    {
        return response()->json(MataKuliah::all());
    }

    public function store(Request $request)
    {
        $data = MataKuliah::create($request->all());
        return response()->json($data);
    }

    public function show($id)
    {
        return response()->json(MataKuliah::find($id));
    }

    public function update(Request $request, $id)
    {
        $data = MataKuliah::find($id);
        $data->update($request->all());

        return response()->json($data);
    }

    public function destroy($id)
    {
        MataKuliah::destroy($id);

        return response()->json([
            'status'=>true,
            'message'=>'Data dihapus'
        ]);
    }
}