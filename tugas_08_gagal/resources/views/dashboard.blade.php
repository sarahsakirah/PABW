@extends('layouts.app')
@section('content')
<section class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
    <div class="space-y-4 p-6 text-gray-900">
        <h2 class="text-lg font-medium">Selamat datang, {{ auth()->user()->name }}</h2>
        <p>Role: <span class="font-medium">{{ ucfirst(auth()->user()->role) }}</span></p>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-md border border-gray-200 p-4">
                <p class="text-sm text-gray-600">Jumlah judul buku</p>
                <p class="mt-1 text-2xl font-semibold">{{ number_format($jumlahBuku) }}</p>
            </div>
            <div class="rounded-md border border-gray-200 p-4">
                <p class="text-sm text-gray-600">Total stok buku</p>
                <p class="mt-1 text-2xl font-semibold">{{ number_format($jumlahStok) }}</p>
            </div>
        </div>
        <a href="{{ route('buku.index') }}" class="inline-flex rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">Kelola Data Buku</a>
    </div>
</section>
@endsection
