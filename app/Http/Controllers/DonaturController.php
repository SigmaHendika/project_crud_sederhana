<?php

namespace App\Http\Controllers;

use App\Models\DonaturModel;
use Illuminate\Http\Request;


class DonaturController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DonaturModel::all();
        // dd($data);
        return view('donatur.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('donatur.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validasi = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        DonaturModel::create($validasi);
        return redirect()->route('donatur.index')->with('success', 'Data Donatur Berhasil Disimpan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $edit = DonaturModel::findOrFail($id);
        return view('donatur.edit', compact('edit'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();

        $item = DonaturModel::findOrFail($id);
        $item->update($data);
        return redirect()->route('donatur.index')->with('success', 'Data Donatur Berhasil Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = DonaturModel::findOrFail($id);
        $item->delete();
        return redirect()->route('donatur.index')->with('success', 'Data Donatur Berhasil Dihapus');
    }
}
