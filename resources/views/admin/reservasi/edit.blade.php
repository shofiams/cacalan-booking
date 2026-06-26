@extends('admin.component.master')

@section('title')
    Detail Reservasi
@endsection

@section('button')
    
@endsection

@section('content')
    <div class="max-w-[600px] mx-auto bg-white shadow-md my-[50px]  rounded">
        <div class="p-5 ">
            <form action="{{ route('reservasi.update', $data->id)}}" method="POST" enctype="multipart/form-data">
                @method('PATCH')
                @csrf
                <div class="mb-3">
                    <label class="mb-1.5 block" for="nama_penyewa ">
                        Nama Penyewa

                    </label>
                    <input class="border-solid border-2 w-full rounded px-2 py-1 " type="text" name="nama_penyewa" id="nama_penyewa" value='{{$data->nama_penyewa}}'>
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="tempat_reservasi">
                        Pilih Tempat
                    </label>
                    <select class="border-solid border-2 w-full rounded px-2 py-1" name="tempat_reservasi_id" id="tempat_reservasi">
                        @foreach($places as $place)

                        <option selected="{{$data->tempat_reservasi_id === $place->id ? 'true' : 'false'}}" value="{{$place->id}}">{{$place->nama_tempat}}</option>

                        @endforeach
                    </select>

                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block " for="tanggal_chekin">
                        Tanggal Reservasi
                    </label>
                    <input class="border-solid border-2 w-full rounded px-2 py-1" type="date" name="tanggal_reservasi" id="tanggal_reservasi" value="{{$data->tanggal_reservasi}}">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="tanggal_chekout">
                        Jumlah Hari
                    </label>
                    <input class="border-solid border-2 w-full rounded px-2 py-1" type="number" name="jumlah_hari" id="jumlah_hari" value="{{$data->jumlah_hari}}">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="nama_kegiatan">
                        Nama Kegiatan
                    </label>
                    <input class="border-solid border-2 w-full rounded px-2 py-1" type="text" name="nama_kegiatan" id="nama_kegiatan" value="{{$data->nama_kegiatan}}">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="jumlah_orang">
                        Jumlah Tamu
                    </label>
                    <input class="border-solid border-2 w-full rounded px-2 py-1" type="text" name="jumlah_orang" id="jumlah_orang" value="{{$data->jumlah_orang}}">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="keterangan">
                        Note(opsional)

                    </label>
                    <textarea class="border-solid border-2 w-full rounded px-2 py-1" name="keterangan" id="keterangan" cols="30" rows="10">{{$data->keterangan}}</textarea>
                </div>
                <div>
                    <a class="rounded bg-sky-600 text-white px-3 py-1.5 text-[13px]" href="{{route('reservasi.index')}}">
                        Kembali
                    </a>
                </div>
            </form>
        </div>

    

    </div>
    @endsection