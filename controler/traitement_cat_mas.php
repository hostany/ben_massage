<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['send_cat_mass'])){


// stoker dans une nouvelle variable l'information recupérée par post
$nomcatMass =ControlDonnee($_POST['nomcatMass']) ;


// verifier si le champ n'est pas vide 

if(!empty($nomcatMass )){  
     
// Insertion de la categorie dans la table categorie
  $inserte=$connexion->prepare("INSERT INTO categorie_massage(nom_cat_mas)VALUES(?)");
  $inserte->execute([$nomcatMass]);

     $msg ="$nomcatMass enregistrée avec succès";
    $_SESSION['message'] = $msg;
    header('location:../pages/categorie_massage');       
}else{
    $msg = "Veuillez saisir le nom de la catégorie";
    $_SESSION['message'] = $msg;
     header('location:../pages/categorie_massage');   
}





}