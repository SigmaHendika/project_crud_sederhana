@extends('frontend.admin')

@section('content')
    <divv class="row" style="margin-left: 20px; margin-top: 20px; margin-right: 10px;">
        <div class="col">
            <div class="container">
                <a href="{{ route('makanan-index') }}" class="btn"
                    style="background-color:#ff9800; color:white; margin-bottom:15px; margin-top: 25px;">
                    Kembali
                </a>
                <form method="POST" action="{{ route('makanan.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1">Nama Makanan</label>
                        <input type="text" class="form-control" name='nama_makanan' placeholder="Masukan Nama Makanan">
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="exampleFormControlSelect1">Nama Donatur</label>
                        <select class="form-control" name="donatur_id" id="exampleFormControlSelect1">
                            @foreach ($donatur as $donaturs)
                                <option value="{{ $donaturs->id }}">{{ $donaturs->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1">jumlah Donasi</label>
                        <input type="text" class="form-control" name='jumlah_makanan' placeholder="Masukan Jumlah donasi">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
        </div>
@endsection