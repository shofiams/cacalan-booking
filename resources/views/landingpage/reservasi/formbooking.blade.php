<!doctype html>
<html>
@include('landingpage.componen.head')
<body class="bg-slate-200">
    @include('landingpage.componen.header')
    <div class="max-w-[600px] mx-auto bg-white shadow-md my-[50px] mt-[130px] rounded">
        <div class="p-5 ">
            <form action="{{ route('order')}}" method="POST" enctype="multipart/form-data">
                @method('POST')
                @csrf
                <div class="mb-3">
                    <label class="mb-1.5 block" for="nama_penyewa ">
                        Nama Penyewa

                    </label>
                    <input value="{{ old('nama_penyewa') }}" maxlength="50" minlength="3" class="border-solid border-2 w-full rounded px-2 py-1 " type="text" name="nama_penyewa" id="nama_penyewa">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="tempat_reservasi">
                        Pilih Tempat
                    </label>
                    <select class="border-solid border-2 w-full rounded px-2 py-1" name="tempat_reservasi_id" id="tempat_reservasi">
                        @foreach($places as $place)

                        <option value="{{$place->id}}">{{$place->nama_tempat}}</option>

                        @endforeach
                    </select>

                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block " for="tanggal_chekin">
                        Tanggal Reservasi
                    </label>
                    <input onchange="checkDate()" value="{{ old('tanggal_reservasi') }}" class="border-solid border-2 w-full rounded px-2 py-1" type="date" name="tanggal_reservasi" id="tanggal_reservasi">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="tanggal_chekout">
                        Jumlah Hari
                    </label>
                    <input value="{{ old('jumlah_hari') }}" class="border-solid border-2 w-full rounded px-2 py-1" type="number" name="jumlah_hari" id="jumlah_hari">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="nama_kegiatan">
                        Nama Kegiatan
                    </label>
                    <input value="{{ old('nama_kegiatan') }}" class="border-solid border-2 w-full rounded px-2 py-1" type="text" name="nama_kegiatan" id="nama_kegiatan">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="jumlah_orang">
                        Jumlah Tamu
                    </label>
                    <input value="{{ old('jumlah_orang') }}" max="250" min="10" class="border-solid border-2 w-full rounded px-2 py-1" type="number" name="jumlah_orang" id="jumlah_orang">
                </div>
                <div class="mb-3">
                    <label class="mb-1.5 block" for="keterangan">
                        Note(opsional)

                    </label>
                    <textarea  class="border-solid border-2 w-full rounded px-2 py-1" name="keterangan" id="keterangan" cols="30" rows="10">{{ old('keterangan') }}</textarea>
                </div>
                <div>
                    <button class="rounded bg-sky-600 text-white px-3 py-1.5 text-[13px]" type="submit">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

    

    </div>
    @include('landingpage.componen.footer')
    <script>
        var checkDate = () => {
            var d = new Date(), now = d.getTime();
            var tanggalReservasi = document.getElementById('tanggal_reservasi'), a = new Date(tanggalReservasi.value), b = a.getTime();

            if (b < now) {
                alert('maaf, tanggal sudah lewat')
                tanggalReservasi.value = `${d.getFullYear()}-${d.getMonth()+1}-${d.getDate()}`;
                // console.log(tanggalReservasi.value)
            }
            //console.log(tanggalReservasi.value)
        }
    </script>
</body>
</html>