@extends('frontend.admin')

@section('content')
    <divv class="row" style="margin-left: 20px; margin-top: 20px; margin-right: 10px;">
        <div class="col">
            <div class="container">
                <a href="{{ route('dibagikan-index') }}" class="btn"
                    style="background-color:#ff9800; color:white; margin-bottom:15px; margin-top: 25px;">
                    Kembali
                </a>
                <form method="POST" action="{{ route('dibagikan.store') }}">
                    @csrf
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleFormControlSelect1">Nama Makanan</label>
                        <select class="form-control" name="makanan_id" id="exampleFormControlSelect1">
                            @foreach ($makanan as $makanans)
                                <option value="{{ $makanans->id }}">{{ $makanans->nama_makanan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1">Jumalah Makanan</label>
                        <input type="text" class="form-control" name='jumlah_makanan' placeholder="Masukan Julah Makanan">
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleFormControlSelect1">Nama Minuman</label>
                        <select class="form-control" name="minuman_id" id="exampleFormControlSelect1">
                            @foreach ($minuman as $minumans)
                                <option value="{{ $minumans->id }}">{{ $minumans->nama_minuman }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1">jumlah Minuman</label>
                        <input type="text" class="form-control" name='jumlah' placeholder="Masukan Jumlah Minuman">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
        </div>
@endsection