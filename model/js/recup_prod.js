$(document).ready(function(){

    $('.voirD').on('click', function () {

        var nom = $(this).data('nom');
        var photo=  $(this).data('photo');
        var contenu = $(this).data('contenu');
        var prix = $(this).data('prix');


// ******************construire le chemin le l'img********************
let imagePath= "../photos/" + photo ;
        
        $('#noms').text(nom);
        $("#tof_prod").attr("src" , imagePath );
        $('#contenus').text(contenu);
        $('#prixs').text(prix + 'FCFA');
    })
})