@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/cjuru.css') }}">
    <h1>Edit Jurusan</h1>
    <div class="container">
        <form action="{{ route('jurusans.update', $jurusan->id) }}" method="POST">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @method('PUT')
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" id="nama" value="{{ $jurusan->nama }}"
                    placeholder="Nama Jurusan">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
