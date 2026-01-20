<?php
include_once('../security/config_tr.php');


// verifier si le bouton a été cliqué
if(isset($_POST['sup_prods'])){


// stoker dans une nouvelle variable l'information recupérée par post
$id = $_POST['id'];


     
// Supprimer une ligne de la table produit
$supprimer = suprimerInfosTable($connexion,'produit','id_prod',$id);

     $msg ="Suppression effectuée avec succès";
    $_SESSION['sup_msg'] = $msg;
    header('location:../pages/produits');       






}