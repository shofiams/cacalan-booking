$('#search').on('keyup',function(){
    var value=$(this).val();
    $.ajax({
    type : 'GET',
    url : "reservasi/search",
    data:{'search':value},
    success:function(data){
        $('tbody').html(data);
        console.log(data)
    }
    });
})