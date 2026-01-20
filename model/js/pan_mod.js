$(document).ready(function(){

    $('.pan_mod').on('click', function () {

        // let bloc=$(this).closest('.prod_blog');

        var qt = $(this).data('qt');
        var id_panier=  $(this).data('id');
        var prix=  $(this).data('prix');


// ******************construire le chemin le l'img********************

        
        $('#id_p').val(id_panier);
        $('#qt_p').val(qt);
        $('#prix_p').val(prix);
    })
})