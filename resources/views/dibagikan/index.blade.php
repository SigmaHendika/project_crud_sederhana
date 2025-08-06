@extends('frontend.admin')

@section('content')
    <div class="row" style="margin-left: 25px;">
        <div class="col">
            <div class="container">
                @if (session('success'))
                    <div style="background-color: #d4edda; padding: 10px; border-left: 5px solid #28a745; color: #155724; margin-top: 20px; margin-right: 15px;">
                        {{ session('success') }}
                    </div>
                @endif  
                <a href="{{ route('dibagikan-create') }}" class="btn" style="background-color:#ff9800; color:white; margin-bottom:15px; margin-top: 25px;">
                    Tambah Data
                </a>
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Makanan</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Minuman</th>
                            <th scope="col">jumlah</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $datas)
                            <tr>
                                <td>{{ $datas->id }}</td>
                                {{-- <td>{{ $datas->makanan->nama_makanan }}</td> --}}
                                <td>
                                        @if($datas->makanan)
                                            {{ $datas->makanan->nama_makanan }}
                                        @else
                                            <span style="color: red;">Makanan tidak ditemukan</span>
                                        @endif
                                    </td>
                                <td>{{ $datas->jumlah_makanan}}</td>
                                {{-- <td>{{ $datas->minuman->nama_minuman }}</td> --}}
                                <td>
                                        @if($datas->minuman)
                                            {{ $datas->minuman->nama_minuman }}
                                        @else
                                            <span style="color: red;">Minuman tidak ditemukan</span>
                                        @endif
                                    </td>
                                <td>{{ $datas->jumlah }}</td>
                                <td>{{ $datas->created_at->format('d-m-Y')}}</td>
                                <td>
                                    <a href="{{ route('dibagikan-edit', $datas->id) }}" class="btn btn-sm" style="background-color:#ffc107; color:white; margin-right:5px; padding:4px 12px;">
                                        Edit
                                    </a>
                                    <form action="{{ route('dibagikan-destroy', $datas->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background-color:#e53935; color:white; padding:4px 12px;" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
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
@endsection