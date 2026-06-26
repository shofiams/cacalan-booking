@extends('admin.component.master')

@section('title')
    Halaman Tempat
@endsection

@section('button')

    <a class="py-1.5 px-3 rounded bg-sky-500 text-white" href="{{route('tempat.create')}}">tambah</a>
@endsection

@section('content')


<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 bg-sky-500 text-white">
            <tr >
                <th scope="col" class="px-6 py-3">
                    No
                 </th>
                <th scope="col" class="px-6 py-3">
                   Nama Tempat
                </th>
                <th scope="col" class="px-6 py-3">
                    Harga
                </th>
                <th scope="col" class="px-6 py-3">
                    status
                </th>
                <th scope="col" class="px-6 py-3">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            
            @foreach($places as $place)
            <tr class="bg-white dark:bg-gray-800 odd:bg-sky-100">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$place->id}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$place->nama_tempat}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                   {{number_format($place->harga)}}
                </th>
                <td class="px-6 py-4">
                    {{$place->status}}
                </td>
                <td class="px-6 py-4">
                        <a href="{{route('tempat.edit', $place->id)}}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline bg-yellow-500 py-1.5 px-3 rounded text-white">Edit</a>
                    
                    
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection