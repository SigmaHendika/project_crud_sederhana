<?php

namespace App\Http\Controllers;

use App\Models\DibagikanModel;
use App\Models\MakananModel;
use App\Models\MinumanModel;
use Illuminate\Http\Request;

class DibagikanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DibagikanModel::with('makanan','minuman')->get();
        
        //dd($data);
        return view('dibagikan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $makanan = MakananModel::all();
        $minuman = MinumanModel::all();

        return view('dibagikan.create', compact('makanan','minuman'));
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
            'makanan_id' => 'required|integer',
            'jumlah_makanan' => 'required|integer',
            'minuman_id' => 'required|integer',
            'jumlah' => 'required|integer',
        ]);

        DibagikanModel::create($validatinData);

        $makanan = MakananModel::findOrFail($request->makanan_id);
        $makanan->jumlah_makanan -= $request->jumlah_makanan;
        $makanan->save();

        $minuman = MinumanModel::findOrFail($request->minuman_id);
        $minuman->jumlah -= $request->jumlah;
        $minuman->save();

        //melempar data yang sudah masuk ke dalam database yang di tuju
        return redirect()->route('dibagikan-index')->with('success','Data telah disimpan');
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
        $edit = DibagikanModel::with('makanan','minuman')->findOrFail($id);
        $makanan = MakananModel::all();
        $minuman = MinumanModel::all();
        return view('dibagikan.edit', compact('edit', 'makanan','minuman'));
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

        $item = DibagikanModel::findOrFail($id);
        $item->update($data);

        return redirect()->route('dibagikan-index')->with('success', 'Data berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = DibagikanModel::findOrFail($id);
        $item->delete($id);

        return redirect()->route('dibagikan-index')->with('success','Data telah di hapus');
    }

    public function chart()
{
    
    $labels = ['Makanan', 'Minuman'];
    $data = [
        'labels' => $labels,
        'datasets' => [
            [
                'label' => 'Jumlah',
                'data' => [
                    DibagikanModel::sum('jumlah_makanan'),
                    DibagikanModel::sum('jumlah')
                ], 
                'backgroundColor' => ['#ffb347', '#77dd77'],
            ]
        ]
    ];
    return view('dibagikan.chart', ['chartData' => $data]);
}
}
