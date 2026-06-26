var walink = 'https://web.whatsapp.com/send', 
    phone = '6285755392689'; 
 
/* Smartphone Support */ 
if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) { 
var walink = 'whatsapp://send'; 
} 
var waBtn=document.getElementById('popup-wa');
waBtn.addEventListener('click', () => {
    var blanter_whatsapp = walink + '?phone=' + phone ;
    //console.log(data['nomor_reservasi'])
    window.open(blanter_whatsapp,'_blank'); 
})

