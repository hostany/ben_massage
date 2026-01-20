<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['send_cat'])){


// stoker dans une nouvelle variable l'information recupérée par post
$nom_cat =ControlDonnee($_POST['nomCat']) ;


// verifier si le champ n'est pas vide 

if(!empty($nom_cat )){  
     
// Insertion de la categorie dans la table categorie
  $insert=$connexion->prepare("INSERT INTO categorie_produit(nom_cat)VALUES(?)");
  $insert->execute([$nom_cat]);

     $msg ="$nom_cat enregistrée avec succès";
    $_SESSION['message'] = $msg;
    header('location:../pages/categorie');       
}else{
    $msg = "Veuillez saisir le nom de la catégorie";
    $_SESSION['message'] = $msg;
     header('location:../pages/categorie');   
}





}