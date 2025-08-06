<?php

namespace App\Http\Controllers;

use App\Models\MakananModel;
use App\Models\DonaturModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MakananController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = MakananModel::with('donatur')->get();
        //dd($data);
        return view('makanan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $donatur = DonaturModel::all();

        return view('makanan.create', compact('donatur'));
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
            'nama_makanan' => 'required|max:255',
            'jumlah_makanan' => 'required|integer',
        ]);

        MakananModel::create($validatinData);

        //melempar data yang sudah masuk ke dalam database yang di tuju
        return redirect()->route('makanan-index')->with('success','Data telah disimpan');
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
        $edit = MakananModel::with('donatur')->findOrFail($id);
        $donatur = DonaturModel::all();
        return view('makanan.edit', compact('edit', 'donatur'));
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

        $item = MakananModel::findOrFail($id);
        $item->update($data);

        return redirect()->route('makanan-index')->with('success', 'Data berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = MakananModel::findOrFail($id);
        $item->delete($id);

        return redirect()->route('makanan-index')->with('success','Data telah di hapus');
    }

    
}

