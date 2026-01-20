<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['send_prod'])){


// stoker dans une nouvelle variable l'information recupérée par post
$nom = ControlDonnee($_POST['nom']);
// $photo = $_POST['photo'];
$prix = ControlDonneeNumbre($_POST['prix']);
$categorie = ControlDonnee($_POST['categorie']);
$quantite = ControlDonnee($_POST['quantite']);
$description = ControlDonnee($_POST['contenu']);
$date=date('Y-m-d');


  if(!empty($nom)){
      if(!empty($categorie)){
           if(!empty($prix)){
                if(!empty($quantite)){
                      if(!empty($description)){ 
 



  // Insertion de la categorie dans la table categorie
  $insert=$connexion->prepare("INSERT INTO produit(nom_prod,quantite,prix_unitaire,id_cat,description,date)
  VALUES(?,?,?,?,?)");
  $insert->execute([$nom,$quantite, $prix,$categorie,$description,$date]);


    $recupInfos_prod=$connexion->prepare("SELECT * FROM produit WHERE nom_prod = ?");
  $recupInfos_prod->execute([$nom]);
  $infos = $recupInfos_prod->fetch();
  $id = $infos['id_prod'];

// **************************************************************************


if(!empty($_FILES['photo']['name'])){

    // *****estimer une taille de la photo à ne pas dépasser****
                
                    $taille_max_photo = 8388608 ;
    
     // *********définir les formats d'images à télécharger***
                
                $format = ['jpg' , 'jpeg' , 'png'] ;
    
     // ******verifier si la taille de l'image téléchargée est égale à celle définie ***
    
     if ($_FILES['photo']['size'] <=  $taille_max_photo ){
   
     // *****recupérer le format de l'image téléchargée
                  
     $recup_format = strtolower(substr(strrchr($_FILES['photo']['name'] , '.' ) , 1)) ;
    
      // ****verifier si le format de l'image téléchargée existe dans ceux définis 
                      
                  if (in_array($recup_format , $format)){
    
    // ******* donner un nom à l'image télécharger par l'utilisateur**************
    
                        $nom_photo = $id.".".$recup_format ;
                
    // *********definir le chemin de la photo *****************
    
                        $chemin = "../photos/".$nom_photo ;
                
       //   insertion de la photo dans le dossier photo_user
    
     $insertion_photo = move_uploaded_file($_FILES['photo']['tmp_name'] , $chemin) ;
    
     if($insertion_photo){
       //  *********insertion de la photo de celui qui vient de s'inscrire****         
     $modification = $connexion->prepare('UPDATE produit SET photo= ? WHERE id_prod=? '); 
     $modification->execute(array($nom_photo, $id)) ;
     
            }else {
                $msg="le téléchargement de l'image a échoué " ;
            }
    
                  }else {
                      $msg="Le format de l'image téléchargé doit être de type : jpg , jpeg , gif ou png ";
                  }
    
    
     }else {
         $msg="La taile de l'image ne doit pas dépasser 8Mo" ;
     }
    
    }else {
        $msg ="Veuillez télécharger une image" ;
    }





// ********************************************************************************














                $msg ="$nom enregistrée avec succès";
                $_SESSION['msg_prod'] = $msg;
                header('location:../pages/produits');  
                
                
                         }else{

                        $msg ="Veuillez renseigner le contenu du produit";
                        $_SESSION['msg_prod'] = $msg;
                        header('location:../pages/produits');   
                    }


                         }else{

                  $msg ="Veuillez renseigner la quantité du produit";
                  $_SESSION['msg_prod'] = $msg;
                  header('location:../pages/produits');   
              }


                         }else{

                        $msg ="Veuillez renseigner le prix du produit";
                        $_SESSION['msg_prod'] = $msg;
                        header('location:../pages/produits');   
                    }

                
                         }else{

                    $msg ="Veuillez selctionner la categorie du produit";
                    $_SESSION['msg_prod'] = $msg;
                    header('location:../pages/produits');   
                }


            }else{

     $msg ="Veuillez renseigner le nom du produit";
    $_SESSION['msg_prod'] = $msg;
    header('location:../pages/produits');   
 }





}