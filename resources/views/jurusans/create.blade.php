@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/cjuru.css') }}">
    <h1>Tambah Jurusan</h1>
    <div class="container">
        <form action="{{ route('jurusans.store') }}" method="POST">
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
            @method('POST')
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama Jurusan">
            </div>
            <button type="submit" class="btn btn-dark">Simpan</button>
        </form>
    </div>
@endsection
