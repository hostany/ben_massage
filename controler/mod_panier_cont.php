<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['mod_pan'])){

// Recuperation des informations du formulaire dans une nouvelle variable
$id = $_POST['id'];
$prix = $_POST['prix'];
$quantite = floatval($_POST['qt']);

// Code pour recuperer les informations dans la table produit
//    Mise du total par rapport à la nouvelle quantité
      $nouveu_total = OperationMutlti($prix,$quantite);
   
    $modifier = $connexion->prepare('UPDATE panier SET quantite_cmd = ?, total = ? WHERE id_p = ?');
    $modifier->execute([$quantite,$nouveu_total, $id]);
    
    $msg ="Quantité mise à jour";
       $_SESSION['msg_pan_prod'] = $msg;
       header('location:../pages/panier');

    

}
  





