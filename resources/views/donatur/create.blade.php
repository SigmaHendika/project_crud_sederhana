@extends('frontend.admin')

@section('content')
    <divv class="row" style="margin-left: 20px; margin-top: 20px; margin-right: 10px;">
        <div class="col">
            <div class="container">
                <a href="{{ route('donatur.index') }}" class="btn" style="background-color:#ff9800; color:white; margin-bottom:15px; margin-top: 25px;">
                    Kembali
                </a>
                <form method="POST" action="{{ route('donatur.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1">Nama Donatur</label>
                        <input type="text" class="form-control" name='name' placeholder="Masukan Nama Donatur">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
        </div>
@endsection