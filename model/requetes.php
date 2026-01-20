<?php 
include_once('fonction.php');
include_once('database.php');



$categories = recupInfoTable($connexion, 'categorie_produit','id_cat');
$categorie = recupInfoTable($connexion, 'categorie_massage','id_cat_mas');
$produit = recupInfoTable($connexion, 'categorie_produit','id_cat');
$produits = recupInfoTable($connexion, 'produit','id_prod');
$massage = recupInfoTable($connexion, 'massage','id_mas');
$commande = recupInfoTable($connexion, 'commande','id_com');
// $produit = recupInfoTable($connexion, 'categorie_produit','id_cat');
// $prod = produit($connexion, 'produit');

$prod = $connexion->query('SELECT produit.*, categorie_produit.nom_cat AS categorie FROM produit JOIN categorie_produit
ON produit.id_cat=categorie_produit.id_cat');


$prod_index = $connexion->query('SELECT produit.*, categorie_produit.nom_cat AS categorie FROM produit JOIN categorie_produit
ON produit.id_cat=categorie_produit.id_cat ORDER BY produit.id_prod DESC LIMIT 3');



if(!empty($_SESSION['id']) OR !empty($_SESSION['auth']) OR !empty($_SESSION['code_cmd']) ){
 
//  stocker les sessions dans une nouvelle variable
  $id = $_SESSION['id'];

  // Recueprer le nombre de produit payé par le client connecté

  $nombre_produit_panier = $connexion->prepare('SELECT COUNT(*) AS nombre FROM panier 
  WHERE id_user = ? ');  
  $nombre_produit_panier->execute([$id]);
  $nbr_p = $nombre_produit_panier->fetch();
  $panierUserConnecte = $nbr_p['nombre'];




  // Recuperation du prix total des produits commandés par le client
    $nbr_total = $connexion->prepare('SELECT SUM(total) AS totaux  FROM panier 
  WHERE id_user = ? ');  
  $nbr_total->execute([$id]);
  $nbr_t = $nbr_total->fetch();
  $panierTotal = $nbr_t['totaux'];
 
  // Recuperation du nom de l'utiisateur
    $nom_user = $connexion->prepare('SELECT *  FROM utilisateur 
  WHERE id_user = ? ');  
  $nom_user->execute([$id]);
  $name_u = $nom_user->fetch();
  $nom_client = $name_u['pseudo'];


  



}



if(isset($_SESSION['id']) AND isset($_SESSION['code_cmd'])){
$code_cmd= $_SESSION['code_cmd'];
    // Recuperer la liste des produits commandés par l'utlisateur connecté:

   $listeCommandesUser = $connexion->prepare('SELECT panier.*, produit.nom_prod  FROM panier 
    JOIN produit ON produit.id_prod=panier.id_prod
    WHERE panier.id_user = ? AND panier.code_cmd = ? ');  
  $listeCommandesUser->execute([$id,$code_cmd]);
  





  // Recuperer le nombre total de produit payé par le client 

    $nbr_panierTotal = $connexion->prepare('SELECT SUM(total) AS paye  FROM panier 
  WHERE id_user = ? AND code_cmd = ? ');  
  $nbr_panierTotal->execute([$id, $code_cmd]);
  $nbr_ps = $nbr_panierTotal->fetch();
  $commandesT = $nbr_ps['paye'];
}


  // Recuperation les infos de l'admin
  $admin = "admin";
    $nom_add = $connexion->prepare('SELECT utilisateur.*, role.*  FROM utilisateur 
    JOIN  role ON utilisateur.id_role=role.id_role
  WHERE role.type_role = ? ');  
  $nom_add->execute([$admin]);
  $nom_adm = $nom_add->fetch();
  $numeroAdmin = $nom_adm['telephone'];



  
  // Recueprer le nombre de commande

  $nombre_produit_panier = $connexion->query('SELECT COUNT(*) AS nombre FROM commande');  
  $nbr_com = $nombre_produit_panier->fetch();
  $Commandes = $nbr_com['nombre'];


  // Recuperer les informations de la reservation
  if(isset($_GET['mas']) AND !empty($_GET['mas']) ){
    $id_mas = $_GET['mas'];
     $infmas = RechercherInfosTables($connexion,'massage','id_mas',$id_mas);
  
     if($infmas->rowCount() > 0){
        $infos_massage = $infmas->fetch();
     }else{
         header('location:../index');
     }
  }


