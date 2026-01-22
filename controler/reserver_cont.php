<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué

if(isset($_POST['send_reserv'])){

$id =($_GET['mas']) ; 
// stoker dans une nouvelle variable l'information recupérée par post
$date_r =($_POST['date_r']) ;
$id_mas =($_POST['id_mas']) ;

$date = date('Y-m-d');
$heure = date('H:i:s');


// verifier si le champ n'est pas vide 

if(!empty($date_r )){  
$info = "CLIENT_RESERV";
$num = random_int(100,1000000);
$code_reserv = $info.$num;
     
// Insertion de la categorie dans la table categorie
  $inserte=$connexion->prepare("INSERT INTO reservation(id_mas,code_r,date_visite,date_r,heure_r)VALUES(?,?,?,?,?)");
  $inserte->execute([$id_mas,$code_reserv,$date_r,$date,$heure]);

     $msg ="Reservation enregistrée avec succès";
    $_SESSION['msg_r'] = $msg;
    header('location:../pages/form_reserver?mas='.urlencode($id));       
}else{
    $msg = "Veuillez saisir la date de reservation";
    $_SESSION['msg_r'] = $msg;
     header('location:../pages/form_reserver?mas='.urlencode($id));   
}





}