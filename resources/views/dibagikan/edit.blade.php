@extends('frontend.admin')

@section('content')
    <div class="row" style="margin-left: 25px; margin-right: 10px;">
        <div class="col">
            <div class="container">
                <a href="{{ route('dibagikan-index') }}" class="btn" 
                    style="background-color:#ff9800; color:white; margin-bottom:15px; margin-top: 25px;">
                    Kembali
                </a>
                <form action={{route("dibagikan-update", $edit->id)}} method="POST" >
                    @method('PUT')
                    @csrf
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleFormControlSelect1">Nama Makanan</label>
                        <select class="form-control" name="makanan_id" id="exampleFormControlSelect1">
                            <option value="{{$edit->id}}">{{ $edit->makanan->nama_makanan }}</option>
                            @foreach ($makanan as $makanans)
                            <option value="{{$makanans->id}}">{{ $makanans->nama_makanan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleInputEmail1">Jumlah Makanan</label>
                        <input type="text" class="form-control" name="jumlah_makanan" value="{{$edit->jumlah_makanan}}">
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleFormControlSelect1">Nama Minuman</label>
                        <select class="form-control" name="minuman_id" id="exampleFormControlSelect1">
                            <option value="{{$edit->id}}">{{ $edit->minuman->nama_minuman }}</option>
                            @foreach ($minuman as $minumans)
                            <option value="{{$minumans->id}}">{{ $minumans->nama_minuman }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleInputEmail1">Jumlah Minuman</label>
                        <input type="text" class="form-control" name="jumlah" value="{{$edit->jumlah}}">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection