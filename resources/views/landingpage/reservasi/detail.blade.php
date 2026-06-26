<!doctype html>
<html>
@include('landingpage.componen.head')
<body class="bg-slate-200">
    @include('landingpage.componen.header')
    <div class="max-w-[1100px] mx-auto my-[50px] mt-[130px]">
        <div class="mb-5">
            <img class="w-full h-[500px] object-cover max-[900px]:h-auto" src="{{asset('storage/'.$data->foto_tempat)}}" alt="gambardetail">
        </div>
        <div class="flex gap-3 max-[900px]:flex-wrap ">
            <div class="bg-white shadow-md rounded-md flex-[70%] max-w-[70%] p-5 deskripsi max-h-fit max-[900px]:flex-[100%] max-[900px]:max-w-full">
               
                   {!!$data->deskripsi!!}
              
            </div>
            <div class="flex-[calc(30%_-_15px)] max-w-[calc(30%_-_15px)] detail-fasilitas max-[900px]:flex-[100%] max-[900px]:max-w-full">
                <div class="bg-white shadow-md p-5 rounded-md mb-5">
                    <div class="flex gap-2.5 items-center mb-2">
                        <svg viewBox="-0.5 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8.96991 12.89C10.6599 12.89 12.0299 11.5558 12.0299 9.91C12.0299 8.2642 10.6599 6.93 8.96991 6.93C7.27992 6.93 5.90991 8.2642 5.90991 9.91C5.90991 11.5558 7.27992 12.89 8.96991 12.89Z" stroke="#0F0F0F" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M12.93 13.1C14.37 14.18 15.32 15.84 15.42 17.72C15.43 17.91 15.27 18.07 15.08 18.07H2.84996C2.64996 18.07 2.48996 17.91 2.49996 17.72C2.60996 15.84 3.55997 14.18 5.00997 13.1" stroke="#0F0F0F" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M11.03 12.11H11.02" stroke="#0F0F0F" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M17.1299 14.56C18.2787 14.56 19.2099 13.6556 19.2099 12.54C19.2099 11.4244 18.2787 10.52 17.1299 10.52C15.9812 10.52 15.0499 11.4244 15.0499 12.54C15.0499 13.6556 15.9812 14.56 17.1299 14.56Z" stroke="#0F0F0F" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M20.3 15.13C20.99 15.84 21.44 16.79 21.5 17.83C21.51 17.97 21.4 18.07 21.26 18.07H17.38" stroke="#0F0F0F" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                        <div>
                            <span class="block mb-1.5 font-semibold">
                                Kapasitas
                            </span>
                            <span class="block mb-1.5">
                                {{$data->kapasitas}}
                            </span>
                        </div>
                    </div>
                    <div class="flex gap-2.5 items-center mb-2">
                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" stroke-width="3" stroke="#000000" fill="none"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M49.19,57.34H14.81L16,35.91A15.46,15.46,0,0,1,31.44,21.3h1.83A14.71,14.71,0,0,1,48,35.2Z"></path><path d="M27.38,21.84,19.72,7.39a.5.5,0,0,1,.52-.73l4.65.77a46,46,0,0,0,14.76.05l5.11-.81a.5.5,0,0,1,.51.75L36.85,21.53"></path><line x1="28.23" y1="13.15" x2="30.73" y2="21.3" stroke-linecap="round"></line><line x1="35.14" y1="14.79" x2="33.79" y2="21.31" stroke-linecap="round"></line><path d="M38.14,34.05a5.8,5.8,0,0,0-5.45-3.51c-4.9,0-5.09,3.51-5.09,3.51s-.73,4.33,5.27,4.79c6.25.48,5.27,4.79,5.27,4.79s-.64,3.75-5.27,4S26.8,43,26.8,43"></path><line x1="32.69" y1="27.43" x2="32.69" y2="51.21"></line></g></svg>
                        <div>
                            <span class="block mb-1.5 font-semibold">
                                HTM
                            </span>
                            <span class="block mb-1.5">
                                {{number_format($data->harga)}}
                </th>
                            </span>
                            
                        </div>
                    </div>
                    <div class="flex gap-2.5 items-center mb-2">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M14 22H10C6.22876 22 4.34315 22 3.17157 20.7881C2 19.5763 2 17.6258 2 13.725V12.2039C2 9.91549 2 8.77128 2.5192 7.82274C3.0384 6.87421 3.98695 6.28551 5.88403 5.10813L7.88403 3.86687C9.88939 2.62229 10.8921 2 12 2C13.1079 2 14.1106 2.62229 16.116 3.86687L18.116 5.10812C20.0131 6.28551 20.9616 6.87421 21.4808 7.82274C22 8.77128 22 9.91549 22 12.2039V13.725C22 17.6258 22 19.5763 20.8284 20.7881C19.6569 22 17.7712 22 14 22ZM17.4498 12.192C14.4329 8.93571 9.56706 8.93571 6.55017 12.192C6.26866 12.4959 5.79413 12.514 5.49028 12.2325C5.18643 11.951 5.16832 11.4764 5.44983 11.1726C9.06036 7.27552 14.9396 7.27552 18.5502 11.1726C18.8317 11.4764 18.8136 11.951 18.5097 12.2325C18.2059 12.514 17.7313 12.4959 17.4498 12.192ZM15.4498 14.3505C13.5375 12.2864 10.4625 12.2864 8.55019 14.3505C8.26868 14.6544 7.79415 14.6725 7.4903 14.391C7.18645 14.1095 7.16834 13.6349 7.44985 13.3311C9.95581 10.6262 14.0442 10.6262 16.5502 13.3311C16.8317 13.6349 16.8136 14.1095 16.5097 14.391C16.2059 14.6725 15.7314 14.6544 15.4498 14.3505ZM13.4499 16.5095C12.6421 15.6377 11.358 15.6377 10.5502 16.5095C10.2687 16.8134 9.79417 16.8315 9.49031 16.55C9.18646 16.2684 9.16835 15.7939 9.44986 15.4901C10.8513 13.9775 13.1488 13.9775 14.5502 15.4901C14.8317 15.7939 14.8136 16.2684 14.5098 16.55C14.2059 16.8315 13.7314 16.8134 13.4499 16.5095Z" fill="#1C274C"></path> </g></svg>
                        <div>
                            <span class="block mb-1.5 font-semibold" >
                                Sarpras
                            </span>
                            <span class="block mb-1.5">
                                {{$data->sarpras}}
                                
                            </span>
                        </div>
                    </div>

                </div>
                <a class="block bg-sky-600 px-4 py-2 rounded text-white text-center" href="/booking">Reservasi</a>
                <br>
                <div class="wrapper">
                    <header>
                    <p class="current-date"></p>
                    <div class="icons">
                    <span id="prev" class="material-symbols-rounded"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/>
                      </svg>
                      </span>
                    <span id="next" class="material-symbols-rounded"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                      </svg>
                      </span>
                    </div>
                    </header>
                    <div class="calendar">
                    <ul class="weeks">
                    <li>Sun</li>
                    <li>Mon</li>
                    <li>Tue</li>
                    <li>Wed</li>
                    <li>Thu</li>
                    <li>Fri</li>
                    <li>Sat</li>
                    </ul>
                    <ul class="days"></ul>
                    </div>
                    </div>
            </div>
        </div>
    </div>


@include('landingpage.componen.footer')

<script type="text/javascript">
    var jsVar = @json($jadwal);

</script>

    <script src="{{asset('asset')}}/js/cek-jadwal.js"></script>
    <script src="{{asset('asset')}}/js/header.js">

    </script>
    
</body>
</html>