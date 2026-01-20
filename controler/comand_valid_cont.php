<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['valide_cmd'])){


// stoker dans une nouvelle variable l'information recupérée par post
$code_cmd =($_POST['code_cmd']) ;
$total =($_POST['total']) ;
$user =($_SESSION['id']) ;
$date = date('Y-m-d');
$heure = date('H:i:s');
$annee = date('Y');
// verifier si le champ n'est pas vide 

$codes = date('s');
$modifierCode = $code_cmd;
     
// Insertion dans la table commande
  $insert=$connexion->prepare("INSERT INTO commande(code_cmd,total,id_user,annee_cmd,date_com, heure_com)
  VALUES(?,?,?,?,?,?)");
  $insert->execute([$modifierCode,$total,$user,$annee,$date,$heure]);

// Supression dans la table panier
$supprimerInfosPanier = suprimerInfosTable($connexion,'panier', 'code_cmd', $code_cmd);

     $msg ="La commande de vos a été validée";
    $_SESSION['msg_valid'] = $msg;
    $_SESSION['total'] = $total;
     $_SESSION['code_cmd'] = $code_cmd;
    header('location:../pages/payement');       






}