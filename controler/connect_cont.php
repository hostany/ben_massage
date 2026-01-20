<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['send_login'])){


// stoker dans une nouvelle variable l'information recupérée par post
$numero =ControlDonneeNumbre($_POST['numero']) ;

// verifier si le champ n'est pas vide 

if(!empty($numero )){  
    //  Recuperer les informations existantes
      $recup = $connexion->prepare("SELECT utilisateur.*, role.type_role FROM utilisateur 
      JOIN role ON role.id_role=utilisateur.id_role
      WHERE utilisateur.telephone= ?");
     $recup->execute([$numero]);
    $infos = $recup->fetch();
    $nom = $infos['pseudo'];
  if($infos['type_role'] == 'admin'){

            $_SESSION['auth'] = true;
             $msg ="$nom_cat enregistrée avec succès";
             $_SESSION['nom_user'] = $infos['pseudo'];
              $_SESSION['id'] = $infos['id_user'];
              $_SESSION['role'] = $infos['type_role'];
             $_SESSION['msg_login'] = $msg;
             header('location:../pages/produits'); 
  }else{
              $_SESSION['auth'] = true;
             $msg ="Vous pouvez $nom fait vos commandes";
               $_SESSION['nom_user'] = $infos['pseudo'];
               $_SESSION['role'] = $infos['type_role'];
              $_SESSION['id'] = $infos['id_user'];
             $_SESSION['msg_login'] = $msg;
             header('location:../index'); 
  }




      
}else{
    $msg = "Veuillez saisir votre numero";
    $_SESSION['message'] = $msg;
     header('location:../pages/connexion.php');   
}





}