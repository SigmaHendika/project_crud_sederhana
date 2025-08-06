@extends('frontend.admin')

@section('content')

    <head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </head>
    <div class="row justify-content-center mt-4">
        <div class="col-12 col-md-11">
            <div class="card shadow-sm border-0 rounded-4" style="padding: 28px 40px; background: #fffbe9;">
                @if (session('success'))
                    <div
                        style="background-color: #d4edda; padding: 10px; border-left: 5px solid #28a745; color: #155724; margin-bottom: 20px; border-radius: 6px;">
                        {{ session('success') }}
                    </div>
                @endif
                <a href="{{ route('makanan-create') }}" class="btn"
                    style="background-color:#ff9800; color:white; margin-bottom:18px; margin-top: 5px; border-radius: 8px; font-weight: bold;">
                    + Tambah Makanan
                </a>
                <div class="table-responsive">
                    <table class="table align-middle" style="background: #fff; border-radius: 12px; overflow: hidden;">
                        <thead style="background: #ffb347;">
                            <tr style="color: #fff;">
                                <th scope="col">#</th>
                                <th scope="col">Nama Makanan</th>
                                <th scope="col">Donatur</th>
                                <th scope="col">Disumbangkan</th>
                                <th scope="col">Tanggal Donasi</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $datas)
                                <tr style="transition: background 0.2s;" onmouseover="this.style.background='#fff3e0'"
                                    onmouseout="this.style.background='#fff'">
                                    <td>{{ $datas->id }}</td>
                                    <td style="font-weight:500;">{{ $datas->nama_makanan }}</td>
                                    <td>
                                        @if($datas->donatur)
                                            {{ $datas->donatur->name }}
                                        @else
                                            <span style="color: red;">Donatur tidak ditemukan</span>
                                        @endif
                                    </td>
                                    <td>{{ $datas->jumlah_makanan }}</td>
                                    <td>{{ $datas->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        <a href="{{ route('makanan-edit', $datas->id) }}" class="btn btn-sm"
                                            style="background-color:#ffc107; color:white; margin-right:5px; padding:4px 12px; border-radius:6px;"
                                            title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('makanan-destroy', $datas->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm"
                                                style="background-color:#e53935; color:white; padding:4px 12px; border-radius:6px;"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection