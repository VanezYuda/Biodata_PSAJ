@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/csis.css') }}">
    <h1>Edit Siswa</h1>
    <div class="container">
        <form action="{{ route('siswas.update', $siswas->id) }}" method="POST">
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
                <label for="nisn">Nisn</label>
                <input type="text" name="nisn" class="form-control" id="nisn" value="{{ $siswas->nisn }}"
                    placeholder="Nisn Siswa">
            </div>
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" id="nama" value="{{ $siswas->nama }}"
                    placeholder="Nama Siswa">
            </div>
            <div class="form-group">
                <label for="kelamin">Kelamin</label>
                <select name="kelamin" id="kelamin" class="form-control">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label for="jurusan_id">Jurusan</label>
                <select name="jurusan_id" class="form-control" id="jurusan_id">
                    <option value="">Pilih Jurusan</option>
                    @foreach ($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" {{ $jurusan->id == $siswas->jurusan->id ? 'selected' : '' }}>
                            {{ $jurusan->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" class="form-control" id="kelas_id">
                    <option value="">Pilih Kelas</option>
                    @foreach ($wali_kelas as $wali)
                        <option value="{{ $wali->id }}">{{ $wali->nama }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
