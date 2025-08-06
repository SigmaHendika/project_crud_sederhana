@extends('frontend.admin')

@section('content')
    <div class="row" style="margin-left: 25px; margin-right: 10px;">
        <div class="col">
            <div class="container">
                <a href="{{ route('donatur.index') }}" class="btn" style="background-color:#ff9800; color:white; margin-bottom:15px; margin-top: 25px;">
                    Kembali
                </a>
                <form action="{{ route('donatur.update', $edit->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Donatur</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $edit->name }}" required >
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>