@extends('admin.component.master') 

@section('title')
    Dashboard
@endsection

@section('button')

@endsection

@section('content')
    <div>
        <!-- Bagian Pendapatan Reservasi -->
        <div class="flex items-center gap-3 mb-4">
            <!-- Kartu informasi total pendapatan reservasi -->
            <div class="bg-sky-500 rounded shadow-md p-4 relative flex-[calc(33.333%_-_6px)] max-w-[calc(33.333%_-_6px)]">
                <span class="text-white font-semibold block mb-4 text-xl">
                    Pendapatan Reservasi
                </span>
                <!-- Menampilkan total pendapatan dengan format angka -->
                <span class="text-white font-semibold text-lg">Rp. {{ number_format($totalPendapatan) }}</span>
                <!-- Ikon visual pendukung -->
                <svg class="absolute w-[50px] h-[50px] right-[5%] top-[25%]" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="#">
                    <g>
                        <rect class="cls-1" x="2.43" y="16.76" width="3.83" height="5.74"></rect>
                        <rect class="cls-1" x="17.74" y="9.11" width="3.83" height="13.39"></rect>
                        <rect class="cls-1" x="10.09" y="12.93" width="3.83" height="9.57"></rect>
                        <line class="cls-1" x1="0.52" y1="22.5" x2="23.48" y2="22.5"></line>
                        <path class="cls-1" d="M9.13,8.15h3.35a1.43,1.43,0,0,0,1.43-1.43h0a1.43,1.43,0,0,0-1.43-1.44h-1a1.43,1.43,0,0,1-1.43-1.43h0a1.44,1.44,0,0,1,1.43-1.44h3.35"></path>
                        <line class="cls-1" x1="12" y1="0.5" x2="12" y2="2.41"></line>
                        <line class="cls-1" x1="12" y1="8.15" x2="12" y2="10.07"></line>
                    </g>
                </svg>
            </div>

            <!-- Kartu informasi total tamu reservasi -->
            <div class="bg-sky-500 rounded shadow-md p-4 relative flex-[calc(33.333%_-_6px)] max-w-[calc(33.333%_-_6px)]">
                <span class="text-white font-semibold block mb-4 text-xl">
                    Tamu Reservasi
                </span>
                <!-- Menampilkan total tamu -->
                <span class="text-white font-semibold text-lg">{{ $totalTamu }}</span>
                <!-- Ikon visual pendukung -->
                <svg class="absolute w-[50px] h-[50px] right-[5%] top-[25%]" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#000000">
                    <g>
                        <path class="st0" d="M147.57,320.188c-0.078-0.797-0.328-1.531-0.328-2.328v-6.828c0-3.25,0.531-6.453,1.594-9.5..."></path>
                    </g>
                </svg>
            </div>
        </div>

        <!-- Bagian grafik pendapatan dan jumlah reservasi -->
        <div class="flex items-center gap-3">
            <!-- Grafik batang untuk pendapatan reservasi -->
            <div class="flex-[60%] max-w-[60%]">
                <canvas id="barChart"></canvas>
            </div>
            <!-- Grafik donat untuk jumlah reservasi -->
            <div class="flex-[calc(40%_-_12px)] max-w-[calc(40%_-_12px)]">
                <canvas id="donatChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Bagian JavaScript untuk membuat grafik -->
    <script>
        // Mendapatkan elemen canvas untuk grafik
        const barChart = document.getElementById('barChart'),
              donatChart = document.getElementById('donatChart');

        // Data yang diterima dari controller
        var data = @json($datas);

        // Debugging data di console
        console.log(data);

        // Membuat grafik batang untuk menampilkan pendapatan
        new Chart(barChart, {
          type: 'bar',
          data: {
            // Menampilkan nama tempat sebagai label
            labels: data.map(data => data.nama_tempat),
            datasets: [{
              label: 'Pendapatan',
              // Menampilkan data harga untuk setiap tempat
              data: data.map(data => data.harga),
              borderWidth: 1
            }]
          },
          options: {
            scales: {
              y: {
                beginAtZero: true // Memulai sumbu Y dari 0
              }
            },
            title: {
                display: true,
                text: 'Pendapatan Reservasi' // Judul grafik
            }
          }
        });

        // Membuat grafik donat untuk menampilkan jumlah reservasi
        new Chart(donatChart, {
          type: 'doughnut',
          data: {
            // Menampilkan nama tempat sebagai label
            labels: data.map(data => data.nama_tempat),
            datasets: [{
              label: 'Jumlah Reservasi',
              // Menampilkan data jumlah untuk setiap tempat
              data: data.map(data => data.jumlah),
              borderWidth: 1
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: {
                position: 'top', // Menampilkan legenda di bagian atas
              },
              title: {
                display: true,
                text: 'Jumlah Reservasi Berdasarkan Tempat' // Judul grafik
              }
            }
          }
        });
    </script>
@endsection
