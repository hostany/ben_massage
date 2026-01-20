<?php
include_once('../security/config_tr.php');

// verifier si le bouton a été cliqué
if(isset($_POST['send_panier'])){


// stoker dans une nouvelle variable l'information recupérée par post
$prix =$_POST['prix'] ;
$quantite =$_POST['quantite'] ;
$id_user =$_SESSION['id'] ;
$id_prod =$_POST['id_prod'] ;
$date = date('Y-m-d');
$heure = date('H:i:s');



// verifier si le champ n'est pas vide 

if(!empty($quantite)){  

    // Recuperation de la quantité du produit choisit
    $recupQuantite = recupInfosId($connexion,'produit', 'id_prod',$id_prod);
    $quantiteExiste = $recupQuantite['quantite'];

        // Recuperation du code de l'individu connecté dans la table commande
    $recupMaxId = RecupMaxId($connexion,'commande', 'id_com');
    $MaxId = $recupMaxId['id'];


     
      if($quantite <= $quantiteExiste){

        
          // creation du code du produit


   
      $nouveau = $id_user + $MaxId;
      $nomCode="CMD";
      $code_commande = $nomCode.$nouveau;






    // Connaitre prix total pour un produit choisit
    $total = $quantite * $recupQuantite['prix_unitaire'];



        // Insertion de la categorie dans la table panier
            $insert=$connexion->prepare("INSERT INTO panier(id_user,id_prod,quantite_cmd,code_cmd,prix, total)
            VALUES(?,?,?,?,?,?)");
            $insert->execute([$id_user,$id_prod,$quantite,$code_commande,$prix, $total]);

        // Insertion dans la table ligne de commande
         $insert_ligne_commande=$connexion->prepare("INSERT INTO 
         ligne_commande(id_user,id_prod,quantite_cmd,code_cmd,prix, total,date,heure)
            VALUES(?,?,?,?,?,?,?,?)");
            $insert_ligne_commande->execute([$id_user,$id_prod,$quantite,$code_commande,$prix, $total,$date,$heure]);




                $msg ="Produit ajouté au panier";
                $_SESSION['msg_prod'] = $msg;
                $_SESSION['code_cmd'] = $code_commande;
                header('location:../index#panier');  
             }else{

           $msg = "Ce produit ne reste pas assez en stock";
           $_SESSION['msg_prod'] = $msg;
           header('location:../index#panier');  
      }
           
}else{
     $msg = "Entrer la quantité";
     $_SESSION['msg_prod'] = $msg;
     header('location:../index.php#panier');   
}





}