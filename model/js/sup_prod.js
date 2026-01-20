$(document).ready(function(){

    $('.supD').on('click', function () {

        var nom = $(this).data('nom');
        var id=  $(this).data('id');



        
        $('#nom_sups').text(nom);
        $('#id_sups').val(id);

    })
})