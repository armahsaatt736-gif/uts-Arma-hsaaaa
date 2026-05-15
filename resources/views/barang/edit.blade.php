@extends('app')

@section('content')

<div class="max-w-2xl mx-auto py-10 px-6">

    <div class="bg-white rounded-2xl shadow p-8">

        <h1 class="text-3xl font-bold mb-8">
            Edit Barang Hilang
        </h1>

        <form action="/barang/update/{{ $barang->id }}"
              method="POST"
              class="space-y-5">

            @csrf

            <div>

                <label class="block mb-2 font-semibold">
                    Nama Barang
                </label>

                <input type="text"
                       name="nama_barang"
                       value="{{ $barang->nama_barang }}"
                       class="w-full border p-3 rounded-xl">
            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Lokasi Hilang
                </label>

                <input type="text"
                       name="lokasi"
                       value="{{ $barang->lokasi }}"
                       class="w-full border p-3 rounded-xl">
            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <input type="text"
                       name="status"
                       value="{{ $barang->status }}"
                       class="w-full border p-3 rounded-xl">
            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Kontak
                </label>

                <input type="text"
                       name="kontak"
                       value="{{ $barang->kontak }}"
                       class="w-full border p-3 rounded-xl">
            </div>

            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">
                Update Data
            </button>

        </form>

    </div>

</div>

@endsection