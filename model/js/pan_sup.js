$(document).ready(function(){

    $('.pan_sup').on('click', function () {

        // let bloc=$(this).closest('.prod_blog');

        var id_panier=  $(this).data('id');


// ******************construire le chemin le l'img********************

        
        $('#id_pan_sup').val(id_panier);
    })
})