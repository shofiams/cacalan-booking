
@extends('admin.component.master')

@section('title')
    Halaman promo
@endsection

@section('button')
    <a class="py-1.5 px-3 rounded bg-sky-500 text-white" href="{{route('promo.create')}}">tambah</a>
@endsection

@section('content')

    

<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 bg-sky-500 text-white">

            <tr>
                <th scope="col" class="px-6 py-3">
                   Nama Promo
                </th>
                <th scope="col" class="px-6 py-3">
                    Besaran Diskon
                </th>
                
                <th scope="col" class="px-6 py-3">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            
            @foreach ($promos as $promo)
                
            
            <tr class="bg-white dark:bg-gray-800 odd:bg-sky-100">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                   {{$promo->nama_promo}}
                </th>
                <td class="px-6 py-4">
                    {{$promo->presentase}}%
                </td>
                <td class="px-6 py-4">
                    <form action="{{route('promo.destroy', $promo->id)}}" method="POST">
                        @csrf
                        @method('delete')
                        <a href="{{route('promo.edit', $promo->id)}}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1.5 px-3 rounded bg-yellow-500 text-white">Edit</a>
                        <button type="submit" class="font-medium text-blue-600 dark:text-blue-500 hover:underline py-1.5 px-3 rounded bg-rose-700 text-white">Delete</button>
                    </form> 
                    
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection