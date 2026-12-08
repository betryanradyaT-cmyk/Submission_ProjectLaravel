@extends('layouts.perpus')
@section('judul', 'has(): Anggota yang Pernah Meminjam')
@section('isi')
<table>
    <tr><th>No</th><th>Nama</th></tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td><td>{{ $row->nama }}</td>
    </tr>
    @endforeach
</table>
@endsection