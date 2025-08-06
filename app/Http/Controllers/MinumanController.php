<?php

namespace App\Http\Controllers;
use App\Models\MinumanModel;
use App\Models\DonaturModel;

use Illuminate\Http\Request;

class MinumanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = MinumanModel::with('donatur')->get();
        //dd($data);
        return view('minuman.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $donatur = DonaturModel::all();

        return view('minuman.create', compact('donatur'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatinData = $request->validate([
            'donatur_id' => 'required|integer',
            'nama_minuman' => 'required|max:255',
            'jumlah' => 'required|integer',
        ]);

        MinumanModel::create($validatinData);

        //melempar data yang sudah masuk ke dalam database yang di tuju
        return redirect()->route('minuman-index')->with('success','Data telah disimpan');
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
        $edit = MinumanModel::with('donatur')->findOrFail($id);
        $donatur = DonaturModel::all();
        return view('minuman.edit', compact('edit', 'donatur'));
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

        $item = MinumanModel::findOrFail($id);
        $item->update($data);

        return redirect()->route('minuman-index')->with('success', 'Data berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = MinumanModel::findOrFail($id);
        $item->delete($id);
        
        return redirect()->route('minuman-index')->with('success','Data telah di hapus');
    }
}
