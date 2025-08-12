@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2>Chi tiết phim</h2>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $movie->title }}</h4>
            @if($movie->poster)
                <img src="{{ asset('storage/' . $movie->poster) }}" width="120" class="mb-3" />
            @endif
            <p><strong>Giới thiệu:</strong> {{ $movie->intro }}</p>
            <p><strong>Ngày chiếu:</strong> {{ $movie->release_date }}</p>
            <p><strong>Thể loại:</strong> {{ $movie->genre->name ?? '' }}</p>
            <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-warning">Sửa</a>
            <a href="{{ route('movies.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
</div>
@endsection
