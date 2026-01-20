$(document).ready(function(){

    $('.VoirProd').on('click', function () {

        // let bloc=$(this).closest('.prod_blog');

        var nom = $(this).data('nom');
        var photo=  $(this).data('image');
        var contenu = $(this).data('contenu');
        var prix = $(this).data('prix');


// ******************construire le chemin le l'img********************
let imagePath= "./photos/" + photo ;
        
        $('#modal_nom').text(nom);
        $("#modal_img").attr("src" , imagePath );
        $('#modal_contenu').text(' ' + contenu + ' ');
        $('#modal_prix').text(prix + ' FCFA');
    })
})