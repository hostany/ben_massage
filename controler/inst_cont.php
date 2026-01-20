<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['send_inst'])){


// stoker dans une nouvelle variable l'information recupérée par post
$email =ControlDonnee($_POST['email']) ;
$telephone =ControlDonnee($_POST['telephone']) ;
$pseudo =ControlDonnee($_POST['pseudo']) ;
$client = "client";


//  verifier si l'utilisateur existe déjà
$existeUser = InfosUserId($connexion,'utilisateur','email','telephone',$email,$telephone);



// verifier si le champ n'est pas vide 
if(!empty($pseudo)){  
  if(!empty($email)){  
       if(!empty($telephone)){  

    // recuperer l'id du role du client
    $infosRole = recupInfosId($connexion,'role','type_role',$client);
    $id_client = $infosRole['id_role'];
        
   
  if($existeUser == 0){
      
// Insertion de l'utilisateur dans la table utilisateur
  $inserte=$connexion->prepare("INSERT INTO utilisateur(pseudo,id_role,email,telephone)
  VALUES(?,?,?,?)");
  $inserte->execute([$pseudo,$id_client, $email,$telephone]);

  //  Recuperer l'utilisateur qui vient de s'inscrire
    $recupUserActuel = recupInfosId($connexion,'utilisateur', 'email', $email);
    $nomUser = $recupUserActuel['pseudo'];
     $id_user = $recupUserActuel['id_user'];

              $_SESSION['auth'] = true;
              $client="client" ;
              $_SESSION['msg_inst'] = $msg;
               $_SESSION['nom_user'] = $nomUser;
                $_SESSION['role'] = $client;
               $_SESSION['id'] = $id_user;
              header('location:../index#nos_prod');  
  }else{
          $msg = "Vous ne pouvez pas avoir deux comptes";
            $_SESSION['msg_inst'] = $msg;
            header('location:../pages/inscription');  
  }



            }else{
            $msg = "Veuillez saisir le numéro de téléphone";
            $_SESSION['msg_inst'] = $msg;
            header('location:../pages/inscription');   
        }     
        }else{
            $msg = "Veuillez saisir votre email";
            $_SESSION['msg_inst'] = $msg;
            header('location:../pages/inscription');   
        }
}else{
    $msg = "Veuillez saisir votre pseudo";
    $_SESSION['msg_inst'] = $msg;
     header('location:../pages/inscription');   
}




}