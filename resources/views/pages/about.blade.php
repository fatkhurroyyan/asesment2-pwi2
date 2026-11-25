@extends('layouts.master')

@section('content')
    <h1 class="fw-bold mt-4">Selamat Datang!!</h1>
    <h2 class="fw-bold mt-2">Perkenalkan saya {{ $nama }}, dari Kelas {{ $kelas }} dengan NIM
        {{ $nim }}</h2>
@endsection
