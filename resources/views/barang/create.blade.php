@extends('app')

@section('content')

<div class="max-w-2xl mx-auto py-10 px-6">

    <div class="bg-white rounded-2xl shadow p-8">

        <h1 class="text-3xl font-bold mb-8">
            Tambah Barang Hilang
        </h1>

        <form action="/barang/store" method="POST">

            @csrf

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Nama Barang
                </label>

                <input
                    type="text"
                    name="nama_barang"
                    class="w-full border p-3 rounded-xl"
                    placeholder="Masukkan nama barang"
                    required
                >

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Lokasi
                </label>

                <input
                    type="text"
                    name="lokasi"
                    class="w-full border p-3 rounded-xl"
                    placeholder="Masukkan lokasi"
                    required
                >

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <input
                    type="text"
                    name="status"
                    class="w-full border p-3 rounded-xl"
                    placeholder="Contoh: Hilang"
                    required
                >

            </div>

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Kontak
                </label>

                <input
                    type="text"
                    name="kontak"
                    class="w-full border p-3 rounded-xl"
                    placeholder="Masukkan kontak"
                    required
                >

            </div>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl"
            >
                Simpan Data
            </button>

        </form>

    </div>

</div>

@endsection