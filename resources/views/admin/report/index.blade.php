@extends('admin.component.master') // Menggunakan layout master dari direktori admin/component
@section('title')
    Laporan // Menentukan judul halaman sebagai "Laporan"
@endsection

@section('button')
    <!-- Tombol untuk mengunduh laporan menggunakan fungsi print -->
    <a class="py-1.5 px-3 rounded bg-sky-500 text-white" onclick="window.print()">unduh</a>
@endsection

@section('content')

<!-- Form untuk memfilter laporan berdasarkan rentang tanggal -->
<form class="mb-5 flex items-end gap-4 print:hidden" action="{{route('report.index')}}" method="GET">
    <div class="">
        <label class="block mb-3 text-xs" for="tanggal_mulai">Tanggal Mulai</label>
        <input class="border py-1 px-3 rounded text-[13px]" type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{$start_date}}">
    </div>
    <div>
        <label class="block mb-3 text-xs" for="tanggal_akhir">Tanggal Akhir</label>
        <input class="border py-1 px-3 rounded text-[13px]" type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{$end_date}}">
    </div>
    <button class="px-4 py-1 rounded bg-sky-600 text-white text-[13px]" type="submit">
        Filter
    </button>
</form>

<!-- Tabel untuk menampilkan data laporan -->
<div class="relative overflow-x-auto border-[0.5px] border-solid border-slate-700 sm:rounded-lg print:hidden">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-sky-500 dark:bg-gray-700 dark:text-gray-400 text-white">
            <tr>
                <th scope="col" class="px-6 py-3">No</th> <!-- Nomor urut data -->
                <th scope="col" class="px-6 py-3">nama tempat</th> <!-- Nama tempat reservasi -->
                <th scope="col" class="px-6 py-3 text-center">jumlah reservasi</th> <!-- Jumlah reservasi -->
                <th scope="col" class="px-6 py-3 text-center">jumlah hari</th> <!-- Jumlah hari reservasi -->
                <th scope="col" class="px-6 py-3">Pendapatan</th> <!-- Pendapatan -->
            </tr>
        </thead>
        <tbody>
            <!-- Iterasi data untuk setiap baris -->
            @foreach ($datas as $data)
            <tr class="odd:bg-sky-100">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$loop->iteration}} <!-- Menampilkan nomor urut -->
                </th>
                <td class="px-6 py-4">{{$data->nama_tempat}}</td> <!-- Menampilkan nama tempat -->
                <td class="px-6 py-4 text-center">{{$data->jumlah}}</td> <!-- Menampilkan jumlah reservasi -->
                <td class="px-6 py-4 text-center">{{$data->jumlah_hari}}</td> <!-- Menampilkan jumlah hari -->
                <td class="px-6 py-4">{{(number_format($data->harga))}}</td> <!-- Menampilkan pendapatan dalam format angka -->
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Bagian laporan versi cetak -->
<div class="hidden print:block">
    <div class="border-b-2 border-solid border-slate-950 text-center py-5 relative px-[110px]">
        <!-- Header laporan untuk cetak -->
        <img class="absolute left-[0px] w-[100px]" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTk4fTayBquKllkjJKBazqEfZxivd2DW0QNXQ&s" alt="">
        <h2 class="text-xl font-bold w-full mx-auto">Laporan Reservasi Pantai Cacalan</h2>
        <span class="block text-sm font-medium max-w-[70%] w-full mx-auto">
            Jl.Lundin Pantai Cacalan, Lingkungan Sukowidi Klatak-Banyuwangi
        </span>
        <span class="block text-sm text-sky-600 font-medium">
            TELP/WA.0821-4396-3636 / 0852-3401-5496 / 0822-5707-5050
        </span>
    </div>
    <div>
        <!-- Informasi rentang tanggal laporan -->
        <strong class="text-lg justify-center my-5 flex">
            Laporan tanggal {{$start_date}} sampai {{$end_date}}
        </strong>

        <!-- Tabel laporan versi cetak -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 print:bg-sky-500">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Nama Tempat</th>
                        <th scope="col" class="px-6 py-3 text-center">Jumlah Reservasi</th>
                        <th scope="col" class="px-6 py-3 text-center">Jumlah Hari</th>
                        <th scope="col" class="px-6 py-3">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $data)
                    <tr class="odd:bg-white even:bg-gray-50 border-b dark:border-gray-700">
                        <td class="px-6 py-4">{{$loop->iteration}}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{$data->nama_tempat}}
                        </td>
                        <td class="px-6 py-4 text-center">{{$data->jumlah}}</td>
                        <td class="px-6 py-4 text-center">{{$data->jumlah_hari}}</td>
                        <td class="px-6 py-4">{{(number_format($data->harga))}}</td>
                    </tr>
                    @endforeach
                    <!-- Menampilkan total pendapatan -->
                    <tr>
                        <td class="px-6 py-4 text-center font-semibold text-black" colspan="4">Total Pendapatan</td>
                        <td class="px-6 py-4 text-black">Rp. {{(number_format($totalPendapatan))}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
 