// Mendeklarasikan beberapa elemen HTML yang akan digunakan di dalam script
const daysTag = document.querySelector(".days"), // Menyimpan elemen dengan kelas .days yang digunakan untuk menampilkan tanggal-tanggal
currentDate = document.querySelector(".current-date"), // Menyimpan elemen dengan kelas .current-date yang digunakan untuk menampilkan bulan dan tahun saat ini
prevNextIcon = document.querySelectorAll(".icons span"); // Menyimpan elemen span di dalam elemen dengan kelas .icons, yang digunakan untuk tombol navigasi bulan sebelumnya dan berikutnya

// Iterasi atas variabel jsVar dan menampilkan tanggal reservasi yang ada di dalam console
jsVar.forEach(a => {
    console.log(new Date(a.tanggal_reservasi)) // Menampilkan tanggal reservasi
})

// Mendapatkan tanggal, tahun, dan bulan saat ini
let date = new Date(),
currYear = date.getFullYear(), // Tahun saat ini
currMonth = date.getMonth(); // Bulan saat ini (0 - 11)

// Daftar nama bulan
const months = ["January", "February", "March", "April", "May", "June", "July",
              "August", "September", "October", "November", "December"];

// Fungsi untuk membandingkan apakah suatu tanggal sudah dipesan
const compareDate = (a) => {
    var date1 = new Date(a); // Membuat objek tanggal baru dari input

    var isBooked = false; // Menandakan apakah tanggal tersebut sudah dipesan

    // Membandingkan dengan semua tanggal reservasi di jsVar
    jsVar.forEach(a => {
        // Jika tanggal reservasi sama, set isBooked menjadi true
        new Date(a.tanggal_reservasi).getTime() === date1.getTime() ? isBooked = true : ''
    })

    // Mengembalikan status "booked" jika tanggal sudah dipesan
    return isBooked === true ? 'booked' : '';
}

// Fungsi untuk menggambar kalender
const renderCalendar = () => {
    // Menghitung hari pertama dan hari terakhir bulan ini
    let firstDayofMonth = new Date(currYear, currMonth, 1).getDay(), // Hari pertama bulan ini
    lastDateofMonth = new Date(currYear, currMonth + 1, 0).getDate(), // Tanggal terakhir bulan ini
    lastDayofMonth = new Date(currYear, currMonth, lastDateofMonth).getDay(), // Hari terakhir bulan ini
    lastDateofLastMonth = new Date(currYear, currMonth, 0).getDate(); // Tanggal terakhir bulan sebelumnya

    let liTag = ""; // Menyimpan string HTML untuk tanggal-tanggal di kalender

    // Menambahkan tanggal-tanggal bulan sebelumnya jika ada ruang kosong di awal bulan
    for (let i = firstDayofMonth; i > 0; i--) {
        liTag += `<li class="inactive">${lastDateofLastMonth - i + 1}</li>`; // Menambahkan tanggal bulan sebelumnya
    }

    // Menambahkan tanggal-tanggal bulan ini ke dalam kalender
    for (let i = 1; i <= lastDateofMonth; i++) {
        // Menandai tanggal hari ini jika cocok dengan tanggal sekarang
        let isToday = i === date.getDate() && currMonth === new Date().getMonth() 
                     && currYear === new Date().getFullYear() ? "active" : ""; // Menandai hari ini sebagai "active"
        
        var formatMonth = (currMonth + 1) < 10 ? "0" + (currMonth + 1) : (currMonth + 1); // Memformat bulan dengan dua digit
        var formatDate = i < 10 ? "0" + i : i; // Memformat tanggal dengan dua digit
        var data_tanggal = `${currYear}-${formatMonth}-${formatDate}`; // Membentuk string tanggal lengkap (yyyy-mm-dd)
        var isBooked = compareDate(data_tanggal); // Mengecek apakah tanggal sudah dipesan

        liTag += `<li data-tanggal="${i}-${formatMonth}-${currYear}" class="${isToday} ${isBooked}">${i}</li>`; 
    }

    // Menambahkan tanggal-tanggal bulan berikutnya jika ada ruang kosong di akhir bulan
    for (let i = lastDayofMonth; i < 6; i++) {
        liTag += `<li class="inactive">${i - lastDayofMonth + 1}</li>`; // Menambahkan tanggal bulan berikutnya
    }

    // Menampilkan nama bulan dan tahun saat ini
    currentDate.innerText = `${months[currMonth]} ${currYear}`;

    // Menampilkan tanggal-tanggal di kalender
    daysTag.innerHTML = liTag;
}

// Menjalankan fungsi renderCalendar untuk menggambar kalender pertama kali
renderCalendar();

// Menambahkan event listener pada ikon navigasi bulan (previous dan next)
prevNextIcon.forEach(icon => {
    icon.addEventListener("click", () => {
        // Menentukan bulan yang akan ditampilkan berdasarkan tombol yang diklik
        currMonth = icon.id === "prev" ? currMonth - 1 : currMonth + 1;

        // Jika bulan keluar dari rentang Januari (0) dan Desember (11), sesuaikan tahun dan bulan
        if(currMonth < 0 || currMonth > 11) {
            date = new Date(currYear, currMonth, new Date().getDate()); // Membuat tanggal baru
            currYear = date.getFullYear(); // Menyinkronkan tahun
            currMonth = date.getMonth(); // Menyinkronkan bulan
        } else {
            date = new Date(); // Jika tidak keluar rentang, gunakan tanggal saat ini
        }

        // Memanggil kembali fungsi renderCalendar untuk memperbarui tampilan kalender
        renderCalendar();
    });
});
