@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2>Thêm phim</h2>
    <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Tiêu đề</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            @if($errors->has('title'))
                <div class="text-danger">{{ $errors->first('title') }}</div>
            @endif
        </div>
        <div class="mb-3">
            <label for="poster" class="form-label">Áp phích</label>
            <input type="file" name="poster" class="form-control">
            @if($errors->has('poster'))
                <div class="text-danger">{{ $errors->first('poster') }}</div>
            @endif
        </div>
        <div class="mb-3">
            <label for="intro" class="form-label">Giới thiệu</label>
            <input type="text" name="intro" class="form-control" value="{{ old('intro') }}">
            @if($errors->has('intro'))
                <div class="text-danger">{{ $errors->first('intro') }}</div>
            @endif
        </div>
        <div class="mb-3">
            <label for="release_date" class="form-label">Ngày chiếu</label>
            <input type="date" name="release_date" class="form-control" value="{{ old('release_date') }}">
            @if($errors->has('release_date'))
                <div class="text-danger">{{ $errors->first('release_date') }}</div>
            @endif
        </div>
        <div class="mb-3">
            <label for="genre_id" class="form-label">Thể loại</label>
            <select name="genre_id" class="form-control">
                <option value="">Chọn thể loại</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
                @endforeach
            </select>
            @if($errors->has('genre_id'))
                <div class="text-danger">{{ $errors->first('genre_id') }}</div>
            @endif
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('movies.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
