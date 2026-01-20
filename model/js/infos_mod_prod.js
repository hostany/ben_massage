$(document).ready(function(){

    $('.modD').on('click', function () {

        var nom = $(this).data('nom');
        var photo=  $(this).data('photo');
        var contenu = $(this).data('contenu');
        var prix = $(this).data('prix');
         var id = $(this).data('id');


// ******************construire le chemin le l'img********************
let imagePath= "../photos/" + photo ;
        
        $('#nom_mod').val(nom);
        $('#id_p').val(id);
        $('#contenu_mod').val(contenu);
        $('#prix_mod').val(prix + ' FCFA');
    })
})