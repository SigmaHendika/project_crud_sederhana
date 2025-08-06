@extends('frontend.admin')

@section('content')
    <div class="row" style="margin-left: 25px; margin-right: 10px;">
        <div class="col">
            <div class="container">
                <a href="{{ route('makanan-index') }}" class="btn" 
                    style="background-color:#ff9800; color:white; margin-bottom:15px; margin-top: 25px;">
                    Kembali
                </a>
                <form action={{route("makanan-update", $edit->id)}} method="POST" >
                    @method('PUT')
                    @csrf
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleInputEmail1">Nama Makanan</label>
                        <input type="text" class="form-control" name="nama_makanan" value="{{$edit->nama_makanan}}">
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleFormControlSelect1">Nama Donatur</label>
                        <select class="form-control" name="donatur_id" id="exampleFormControlSelect1">
                            <option value="{{$edit->id}}">{{ $edit->donatur->name }}</option>
                            @foreach ($donatur as $donaturs)
                                <option value="{{$donaturs->id}}">{{ $donaturs->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleInputEmail1">Jumlah disumb angkan</label>
                        <input type="text" class="form-control" name="jumlah_makanan" value="{{$edit->jumlah_makanan}}">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection