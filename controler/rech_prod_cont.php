<?php
include_once('../security/config_tr.php');


// verifier si le bouton a été cliqué
if(isset($_POST['send_rech'])){


// stoker dans une nouvelle variable l'information recupérée par post
$nom_cat = $_POST['nom_cat'];

if(!empty($nom_cat)){
        // Recherhcer toutes les informations sur les produits dont la categorie a été selectionnée
            $recupInfos_prod=$connexion->prepare("SELECT produit.*, categorie_produit.* FROM produit
            JOIN categorie_produit ON produit.id_cat = categorie_produit.id_cat WHERE categorie_produit.id_cat = ?");
        $recupInfos_prod->execute([$nom_cat]);
        $infos = $recupInfos_prod->rowCount();
        
        // verfier si le produit existe dans la table produit
        if($infos > 0){
            $liste_produit = $recupInfos_prod->fetchAll();
            $_SESSION['liste_produit'] = $liste_produit;
            $_SESSION['msg_liste'] = $msg;
            header('location:../pages/blog#panier');     
        }else{
            $msg ="Les produits de cette catégorie ne sont pas disponibles";
            $_SESSION['msg_liste'] = $msg;
            header('location:../pages/blog');     
        }

}
    else{
      $msg ="Selectionnez une catégorie";
    $_SESSION['msg_liste'] = $msg;
    header('location:../pages/blog');     
}

     

   






}