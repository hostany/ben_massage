<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['send_massage'])){


// stoker dans une nouvelle variable l'information recupérée par post
$nom = ControlDonnee($_POST['nomMas']);
$description = ControlDonnee($_POST['description']);
$categorie = ControlDonnee($_POST['categoriMas']);
$montant = ControlDonnee($_POST['montant']);

// verifier si le champ n'est pas vide 

if(!empty($nom )){  
     
// Insertion de la categorie dans la table categorie
  $inserte=$connexion->prepare("INSERT INTO massage(nom_mas,description,id_cat_mas,montant)
  VALUES(?,?,?,?)");
  $inserte->execute([$nom,$description,$categorie,$montant]);

     $msg ="Le massage $nom enregistrée avec succès";
    $_SESSION['msg_massage'] = $msg;
    header('location:../pages/massage');       
}else{
    $msg = "Veuillez saisir le nom du massage";
    $_SESSION['msg_massage'] = $msg;
     header('location:../pages/massage');   
}





}