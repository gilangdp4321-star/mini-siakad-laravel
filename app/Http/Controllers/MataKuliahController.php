<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $data = MataKuliah::all();
        return view('matakuliah.index', compact('data'));
    }

    public function create()
    {
        return view('matakuliah.create');
    }

    public function store(Request $request)
    {
        MataKuliah::create($request->all());
        return redirect('/matakuliah');
    }

    public function edit($id)
    {
        $data = MataKuliah::find($id);
        return view('matakuliah.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = MataKuliah::find($id);
        $data->update($request->all());
        return redirect('/matakuliah');
    }

    public function destroy($id)
    {
        MataKuliah::destroy($id);
        return redirect('/matakuliah');
    }
}