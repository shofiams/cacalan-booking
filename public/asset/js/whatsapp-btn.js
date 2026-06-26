var walink = 'https://web.whatsapp.com/send', 
    phone = '6285755392689', 
    walink2 = 'Halo saya dengan nomor reservasi '+data['nomor_reservasi']+' ingin konfirmasi reservasi pantai cacalan Banyuwangi ', 
    text_yes = 'Terkirim.', 
    text_no = 'Isi semua Formulir lalu klik Send.'; 
 
/* Smartphone Support */ 
if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) { 
var walink = 'whatsapp://send'; 
} 
var waBtn=document.getElementById('whatsappBtn');
waBtn.addEventListener('click', () => {
    var blanter_whatsapp = walink + '?phone=' + phone + '&text=' + walink2;
    //console.log(data['nomor_reservasi'])
    window.open(blanter_whatsapp,'_blank'); 
})

