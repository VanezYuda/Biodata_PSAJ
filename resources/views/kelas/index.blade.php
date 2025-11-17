@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/kelas.css') }}">
        <div class="header-area mb-4">
            <h1 class="text-center"><b>Kelas</b></h1>
            @if (session('success'))
                <div class="alert alert-success custom-alert">
                    {{ session('success') }}
                </div>
            @endif
            <a href="{{ route('kelas.create') }}" class="btn btn-dark">
                + Tambah  Kelas
            </a>
        </div>

        <div class="container shadow-sm p-3 rounded">
            <div class="table-responsive">
                <table class="table table-hover custom-table">
                    <thead>
                        <tr class="table-dark">
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kelas as $kelas)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $kelas->nama }}</td>
                                <td>
                                <a href="{{ route('kelas.edit', $kelas->id) }}" class="btn btn-warning btn-sm">✏️
                                    Edit</a>

                                <form action="{{ route('kelas.destroy', $kelas->id) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data  kelas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endsection
