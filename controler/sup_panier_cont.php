<?php
include_once('../security/config_tr.php');


// verifier si le bouton a été cliqué
if(isset($_POST['sup_pan'])){


// stoker dans une nouvelle variable l'information recupérée par post
$id = $_POST['id'];


     
// Supprimer une ligne de la table produit
$supprimer = suprimerInfosTable($connexion,'panier','id_p',$id);

     $msg ="Suppression effectuée avec succès";
    $_SESSION['msg_pan_prod'] = $msg;
    header('location:../pages/panier');       






}