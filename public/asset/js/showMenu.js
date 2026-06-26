var tombolMenu = document.getElementById('tampilkanMenu'), menu=document.getElementById('menu');

tombolMenu.addEventListener('click', () => {
    if(menu){
        menu.classList.toggle('max-[600px]:hidden')
    }
})