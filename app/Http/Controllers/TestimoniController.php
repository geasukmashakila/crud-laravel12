<?php

namespace App\Http\Controllers;


use App\Models\Testimoni;
use Illuminate\Http\Request;


class TestimoniController extends Controller
{
    public function index() {
        $data = Testimoni::all();
        return view('testimoni.index', compact('data'));
    }


    public function create() {
        return view('testimoni.create');
    }


    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'isi_testimoni' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testimoni::create($request->all());
        return redirect()->route('testimoni.index');
    }

    public function edit($id) {
        $testimoni = Testimoni::findOrFail($id);
        return view('testimoni.edit', compact('testimoni'));
    }


    public function update(Request $request, $id) {
        $request->validate([
            'nama' => 'required',
            'isi_testimoni' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $testimoni = Testimoni::findOrFail($id);
        $testimoni->update($request->all());

        return redirect()->route('testimoni.index');
    }


    public function destroy($id) {
        Testimoni::destroy($id);
        return redirect()->route('testimoni.index');
    }

    public function welcome() {
        return view('welcome');
    }
}