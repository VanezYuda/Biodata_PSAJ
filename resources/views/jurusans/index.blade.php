@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/jurusan.css') }}">
        <div class="header-area mb-4">
            <h1 class="text-center"><b>Jurusan</b></h1>
            @if (session('success'))
                <div class="alert alert-success custom-alert">
                    {{ session('success') }}
                </div>
            @endif
            <a href="{{ route('jurusans.create') }}" class="btn btn-dark">
                + Tambah Jurusan
            </a>
        </div>

        <div class="container shadow-sm p-3 rounded">
            <div class="table-responsive">
                <table class="table table-hover custom-table">
                    <thead>
                        <tr class="table-dark">
                            <th>No</th>
                            <th>Nama Jurusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jurusans as $jurusan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $jurusan->nama }}</td>
                                <td>
                                <a href="{{ route('jurusans.edit', $jurusan->id) }}" class="btn btn-warning btn-sm">✏️
                                    Edit</a>

                                <form action="{{ route('jurusans.destroy', $jurusan->id) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data jurusan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
@endsection
