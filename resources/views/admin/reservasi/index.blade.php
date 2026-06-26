@extends('admin.component.master')

@section('title')
    Halaman Reservasi
@endsection

@section('button')
<input type="text" id="search" name="search" class="border border-slate-300 border-solid py-1.5 px-3 rounded outline-none max-[640px]:py-0.5 max-[640px]:px-2">
    <a class="py-1.5 px-3 rounded bg-sky-500 text-white max-[640px]:py-0.5 max-[640px]:px-2" href="{{route('reservasi.create')}}">tambah</a>
@endsection

@section('content')



<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 bg-sky-500 text-white">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Nomor Reservasi
                </th>
                <th scope="col" class="px-6 py-3">
                    Nama penyewa
                </th>
                <th scope="col" class="px-6 py-3">
                    nama tempat
                </th>
                <th scope="col" class="px-6 py-3">
                    tanggal reservasi
                </th>
                <th scope="col" class="px-6 py-3">
                    jumlah hari
                </th>
                <th scope="col" class="px-6 py-3">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservasis as $reservasi)
                
            
            <tr class="data-reservasi odd:bg-sky-100" data-id="{{$reservasi->id}}">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                   {{$reservasi->nomor_reservasi}}
                </th>
                <td class="px-6 py-4">
                    {{$reservasi->nama_penyewa}}
                </td>
                <td class="px-6 py-4">
                    {{$reservasi->tempatReservasis->nama_tempat}}
                </td>
                <td class="px-6 py-4">
                    {{Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d/m/Y')}}
                </td>
                <td class="px-3 py-4">
                    {{$reservasi->jumlah_hari}}
                </td>
                <td class="px-6 py-4">
                    <form action="{{route('reservasi.update', $reservasi->id)}}" method="POST" enctype="multipart/form-data">
                        
                        @csrf
                        @method('PATCH')
                        <a  href="{{route('reservasi.edit', $reservasi->id)}}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1 px-2.5 rounded bg-yellow-500 text-white text-xs">Detail</a>
                        <button type="submit" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1 px-2.5 rounded bg-green-500 text-white text-xs">{{$reservasi->status}}</button>
                    </form>
                    
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div> 

<script type="text/javascript">
    var datas = @json($reservasis);
    var tempat = @json($tempats);
    $('#search').on('keyup',function(){
    var value=$(this).val();
    $.ajax({
    type : 'GET',
    url : "{{route('search')}}",
    data:{'search':value},
    success:function(data){
        console.log(tempat);
        console.log(data['output']);
        var body = document.querySelector('tbody');
        if(value.length > 0) {
            if(data['output'].length === 0) {
            var output = "<tr><td col='6'>tidak ada data</td></tr>";
            body.innerHTML = output;
            } else {
            var output = '';
            data['output'].forEach(a => {
                var nama_tempat = '';
                tempat.forEach(b => {
                    nama_tempat = b['id'] === a['tempat_reservasi_id'] ? b['nama_tempat'] : ''
                })
                console.log(nama_tempat)
                output += `<tr class="data-reservasi" data-id="${a['id']}">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    ${a['nomor_reservasi']}
                </th>
                <td class="px-6 py-4">
                    ${a['nama_penyewa']}
                </td>
                <td class="px-6 py-4">
                    ${tempat[a['tempat_reservasi_id'] - 1]['nama_tempat']}
                </td>
                <td class="px-6 py-4">
                    ${a['tanggal_reservasi']}
                </td>
                <td class="px-3 py-4">
                    ${a['jumlah_hari']}
                </td>
                <td class="px-6 py-4">
                    <form action="/reservasi/${a['id']}/delete" method="POST" enctype="multipart/form-data">
                        
                        @csrf
                        @method('PATCH')
                        <a  href="/reservasi/${a['id']}/edit" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1 px-2.5 rounded bg-yellow-500 text-white text-xs">Detail</a>
                        <button type="submit" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1 px-2.5 rounded bg-green-500 text-white text-xs">${a['status']}</button>
                    </form>
                    
                </td>
            </tr>`
            });
            body.innerHTML = output;
        }
        } else {
            var output = "";
            datas.forEach(a => {
                output += `<tr class="data-reservasi" data-id="${a['id']}">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    ${a['nomor_reservasi']}
                </th>
                <td class="px-6 py-4">
                    ${a['nama_penyewa']}
                </td>
                <td class="px-6 py-4">
                    ${a['tempat_reservasi_id']}
                </td>
                <td class="px-6 py-4">
                    ${a['tanggal_reservasi']}
                </td>
                <td class="px-3 py-4">
                    ${a['jumlah_hari']}
                </td>
                <td class="px-6 py-4">
                    <form action="/reservasi/${a['id']}/delete" method="POST" enctype="multipart/form-data">
                        
                        @csrf
                        @method('PATCH')
                        <a  href="/reservasi/${a['id']}/edit" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1 px-2.5 rounded bg-yellow-500 text-white text-xs">Detail</a>
                        <button type="submit" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1 px-2.5 rounded bg-green-500 text-white text-xs">${a['status']}</button>
                    </form>
                    
                </td>
            </tr>`
            });
            $('tbody').html(output)
        }
        
    }
    });
})

</script>
<!--<script src="{{asset('asset')}}/js/live-search.js"></script>-->
@endsection