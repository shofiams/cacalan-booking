function previewImage() {
    const image = document.querySelector('#foto_tempat');
    const imagePromo = document.querySelector('#foto_promo');
    const imgPreview = document.querySelector('#img-preview');


    const oFReader = new FileReader();
    console.log(image);
    if(image){
        oFReader.readAsDataURL(image.files[0]);
    }else{
        oFReader.readAsDataURL(imagePromo.files[0]);
    }
   

    oFReader.onload = function(oFReader){
        imgPreview.src = oFReader.target.result;
    }
    
}

