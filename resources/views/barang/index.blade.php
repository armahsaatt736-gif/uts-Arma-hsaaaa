@extends('app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-4xl font-bold text-gray-800">
                Data Barang Hilang
            </h1>

            <p class="text-gray-500 mt-2">
                Daftar laporan barang hilang masyarakat
            </p>
        </div>

        <a href="/barang/create"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow">
           + Tambah Barang
        </a>

    </div>

    @if(session('success'))

    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
        {{ session('success') }}
    </div>

    @endif

    <div class="grid md:grid-cols-3 gap-6">

        @forelse($barang as $b)

        <div class="bg-white rounded-2xl shadow p-6">

            <div class="flex justify-between items-start">

                <div>

                    <h1 class="text-2xl font-bold text-gray-800">
                        {{ $b->nama_barang }}
                    </h1>

                    <p class="text-gray-500 mt-2">
                        {{ $b->lokasi }}
                    </p>

                </div>

                <!-- <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">
                    {{ $b->status }}
                </span> -->
                @if($b->status == 'selesai')

             <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                    {{ $b->status }}
            </span>

        @elseif($b->status == 'Hilang')

            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">
                    {{ $b->status }}
            </span>

@else

    <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">
        {{ $b->status }}
    </span>

@endif

            </div>

            <div class="mt-6">

                <p class="text-gray-700">
                    Kontak:
                    <span class="font-semibold">
                        {{ $b->kontak }}
                    </span>
                </p>

            </div>

            <div class="mt-6 flex gap-3">

                <a href="/barang/edit/{{ $b->id }}"
                   class="bg-yellow-400 hover:bg-yellow-500 px-4 py-2 rounded-lg">
                   Edit
                </a>

                <a href="/barang/delete/{{ $b->id }}"
                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                   Hapus
                </a>
                <a href="/barang/approve/{{ $b->id }}"
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                    selesai
                </a>

            </div>

        </div>

        @empty

        <div class="col-span-3 bg-white p-10 rounded-2xl shadow text-center">

            <h1 class="text-2xl font-bold text-gray-700">
                Belum Ada Data
            </h1>

            <p class="text-gray-500 mt-3">
                Silakan tambahkan laporan barang hilang
            </p>

        </div>

        @endforelse

    </div>

</div>

@endsection