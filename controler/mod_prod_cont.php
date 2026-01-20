<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['mod_prods'])){

// Recuperation des informations du formulaire dans une nouvelle variable
$id = $_POST['id_prod'];
$nom = ControlDonnee($_POST['nom_p']);
$contenu = ControlDonnee($_POST['contenu_p']);
$prix =floatval($_POST['prix_p']) ;

// Code pour recuperer les informations dans la table produit

$recup_infos_prod = recupInfosId($connexion,'produit','id_prod',$id);

if($recup_infos_prod['prix_unitaire'] == $prix && $recup_infos_prod['nom_prod'] == $nom && $recup_infos_prod['description'] == $contenu ){
       $msg ="Aucune mise à jour éffectué ".$prix;
       $_SESSION['msg_mod_prod'] = $msg;
       header('location:../pages/produits');

    

}else{
   


 // Modifier les données avec les nouvelles informations de l'utilisateur
    $modifier = $connexion->prepare('UPDATE produit SET nom_prod = ? , prix_unitaire=?, description=? WHERE id_prod = ?');
    $modifier->execute([$nom,$prix,$contenu, $id]);

       $msg ="Mise à jour effectué".$recup_infos_prod['prix_unitaire'];
       $_SESSION['msg_mod_prod'] = $msg;
       header('location:../pages/produits.php');





// ********************modifier la photo du produit******************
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
      $modifier_photo = modifierInfosTable($connexion,'produit','photo','id_prod',$nom_photo,$id);
     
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
    // *****************************************************************






}

   
  
}





