<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-sky-600">
    <div class="max-w-[600px] mx-auto my-[50px] rounded bg-white shadow-md p-[40px] mb-4">
        <div class="border-solid border-b-2 border-slate-800 mb-[25px]">
            <h2 class="text-sky-600 uppercase block text-center text-xl font-bold mb-3">
                Invoice
            </h2>
        </div>
        <div class="flex gap-4 pb-4 border-b-2 border-solid border-slate-800 mb-4">
            <div class="flex-[calc(50%_-_8px)] max-w-[calc(50%_-_8px)]">
                <b class="block mb-3">
                    provider
                </b>
                <strong class="text-sky-600 text-lg mb-2 block">
                    Cacalan Beach
                </strong>
                <span>
                    Lingkungan Sukowidi,
                    Klatak, Kec. Kalipuro,
                    Banyuwangi, 68421
                    <br><br>
                    Contact : 0857-5539-2689
                </span>
            </div>
            <div class="flex-[calc(50%_-_8px)] max-w-[calc(50%_-_8px)]">
                <b class="block mb-3">
                    Client
                </b>
                <strong class="text-sky-600 text-lg mb-2 block">
                   {{$data->nama_penyewa}}
                </strong>
            </div>
        </div>
        <div class="mb-5">
            <ul class="flex flex-wrap gap-2.5">
                <li class="flex-[calc(50%_-_5px)] max-w-[calc(50%_-_5px)] ">
                    Bank Pembayaran : BCA
                </li>
                <li class="flex-[calc(50%_-_5px)] max-w-[calc(50%_-_5px)] ">
                    No. Rekening : 89808654
                </li>
                <li class="flex-[calc(50%_-_5px)] max-w-[calc(50%_-_5px)] ">
                    Nomor Reservasi : {{$data->nomor_reservasi}}
                </li>
                <li class="flex-[calc(50%_-_5px)] max-w-[calc(50%_-_5px)] ">
                    Tanggal reservasi : {{Carbon\Carbon::parse($data->tanggal_reservasi)->format('d/m/Y')}}
                </li>
            </ul>
        </div>
        <div>


            <div class="relative ">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-white uppercase bg-sky-600 dark:bg-gray-700 dark:text-gray-400 ">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Tempat Reservasi
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Waktu
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Jumlah Tamu
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Harga
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{$data->tempatReservasis->nama_tempat}}
                            </th>
                            <td class="px-6 py-4">
                                {{Carbon\Carbon::parse($data->tanggal_reservasi)->format('d/m/Y')}}

                                @if ($data->jumlah_hari > 1)
                                    sampai {{date("Y-m-d", strtotime("+".($data->jumlah_hari - 1)." Days", strtotime($data->tanggal_reservasi)))}}
                                @endif

                            </td>
                            <td class="px-6 py-4">
                                {{$data->jumlah_orang}}
                            </td>
                            <td class="px-6 py-4">
                                {{number_format($data->tempatReservasis->harga * $data->jumlah_hari)}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
        <div></div>
    </div>
    <!--disini-->
    <div class="bg-white rounded mx-auto shadow-md max-w-[600px] p-4 mb-[50px] print:hidden "> 
        <div class="mb-3">
            <span class="rounded-lg p-2 bg-sky-300 block">
                Terima kasih telah melakukan Reservasi!
                <br>Silahkan Unduh bukti Reservasi Anda setelah proses selesai
                Untuk mempermudah verifikasi, kirimkan bukti reservasi tersebut
                ke WhastApp melalui tombol dibawah! 
            </span>
        </div>
        <div class="flex items-center gap-4">
            <a class="px-4 py-2 rounded-3xl inline-flex bg-sky-600 text-white flex-[calc(50%_-_(16px_/_2))] justify-center" onclick="window.print()" >Unduh</a>
            <a id="whatsappBtn" class="px-4 py-2 rounded-3xl inline-flex bg-emerald-600 text-white flex-[calc(50%_-_(16px_/_2))] justify-center items-center gap-1.5 " href="javascript:void()"> <svg class="w-[24px]" viewBox="-2.73 0 1225.016 1225.016" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path fill="#E0E0E0" d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z"></path><linearGradient id="a" gradientUnits="userSpaceOnUse" x1="609.77" y1="1190.114" x2="609.77" y2="21.084"><stop offset="0" stop-color="#20b038"></stop><stop offset="1" stop-color="#60d66a"></stop></linearGradient><path fill="url(#a)" d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281-.023 0 .016 0 0 0h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z"></path><image overflow="visible" opacity=".08" width="682" height="639" xlink:href="FCC0802E2AF8A915.png" transform="translate(270.984 291.372)"></image><path fill-rule="evenodd" clip-rule="evenodd" fill="#FFF" d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z"></path><path fill="#FFF" d="M1036.898 176.091C923.562 62.677 772.859.185 612.297.114 281.43.114 12.172 269.286 12.039 600.137 12 705.896 39.633 809.13 92.156 900.13L7 1211.067l318.203-83.438c87.672 47.812 186.383 73.008 286.836 73.047h.255.003c330.812 0 600.109-269.219 600.25-600.055.055-160.343-62.328-311.108-175.649-424.53zm-424.601 923.242h-.195c-89.539-.047-177.344-24.086-253.93-69.531l-18.227-10.805-188.828 49.508 50.414-184.039-11.875-18.867c-49.945-79.414-76.312-171.188-76.273-265.422.109-274.992 223.906-498.711 499.102-498.711 133.266.055 258.516 52 352.719 146.266 94.195 94.266 146.031 219.578 145.992 352.852-.118 274.999-223.923 498.749-498.899 498.749z"></path></g></svg> Kirim ke WhastApp </a>
        </div>
    </div>
    <script>
        var data=@json($data);
    </script>
    <script src="{{asset('asset')}}/js/whatsapp-btn.js">

    </script>
</body>

</html>