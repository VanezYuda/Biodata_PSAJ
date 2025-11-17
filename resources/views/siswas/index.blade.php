@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
        <div class="header-area mb-4">
            <h1 class="text-center"><b>Siswa</b></h1>
            @if (session('success'))
                <div class="alert alert-success custom-alert">
                    {{ session('success') }}
                </div>
            @endif
            <a href="{{ route('siswas.create') }}" class="btn btn-dark">
               + Tambah Siswa
            </a>
        </div>

        <div class="container shadow-sm p-3 rounded">
            <div class="table-responsive">
                <table class="table table-hover custom-table">
                    <thead>
                        <tr class="table-dark">
                            <th>Nisn</th>
                            <th>Nama Siswa</th>
                            <th>Kelamin</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswas as $siswa)
                            <tr>
                                <td>{{ $siswa->nisn }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->kelamin }}</td>
                                <td>{{ optional($siswa->kelas)->nama }}</td>
                                <td>{{ optional($siswa->jurusan)->nama }}</td>
                                <td>
                                    <a href="{{ route('siswas.edit', $siswa->id) }}" class="btn btn-warning btn-sm">✏️
                                        Edit</a>

                                    <form action="{{ route('siswas.destroy', $siswa->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data siswa</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
@endsection
