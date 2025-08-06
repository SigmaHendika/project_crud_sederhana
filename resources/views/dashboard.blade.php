@extends('frontend.admin')

@section('content')
<div style="width: 100vw; max-width: 100%; padding: 40px 5vw 0 5vw; box-sizing: border-box;">
    <div style="display: flex; gap: 24px; justify-content: center; flex-wrap: wrap;">
        <div style="flex: 1 1 300px; background: #ffb347; color: #fff; border-radius: 16px; padding: 32px 48px; min-width: 260px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); text-align: center;">
            <h3 style="margin-bottom: 12px;">Total Makanan</h3>
            <div style="font-size: 2.5rem; font-weight: bold;">{{ $totalMakanan }}</div>
            <div>Makanan didonasikan</div>
        </div>
        <div style="flex: 1 1 300px; background: #77dd77; color: #fff; border-radius: 16px; padding: 32px 48px; min-width: 260px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); text-align: center;">
            <h3 style="margin-bottom: 12px;">Total Minuman</h3>
            <div style="font-size: 2.5rem; font-weight: bold;">{{ $totalMinuman }}</div>
            <div>Minuman didonasikan</div>
        </div>
    </div>
</div>
@endsection