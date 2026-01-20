
<?php 

function recupInfoTable($connexion, $table,$id){
  $recup = $connexion->query("SELECT * FROM $table ORDER BY $id DESC");

    return $recup ;
    
}

// Recuperation des infos
function RecupInfoOnly($connexion, $table){
  $recup = $connexion->query("SELECT * FROM $table");
  $infos_g = $recup->fetch();
    return $infos_g ;
    
}


// Recuperation de l'id maximal d'une table
function RecupMaxId($connexion, $table,$id){
  $recup = $connexion->query("SELECT MAX($id) AS id FROM $table");
  $infos_g = $recup->fetch();
    return $infos_g ;
    
}


// fonction pour recuperer une partie d'une chaine de caractère

function CouperMots($phrase){
  $mots =  substr($phrase,0,50);

  return $mots."...";

}


// fonction pour modifier une information dans une table

// ETAPE 1
function modifierInfosTable($bdd, $table,$champ,$id){
    $modifier = $bdd->prepare("UPDATE $table SET $champ = ? WHERE $id = ?");
    $modifier->execute([$champ,$id]);
    return $modifier ;
}



// fonction pour supprimer une information dans une table

function suprimerInfosTable($bdd, $table,$id,$objet){
    $supprimer = $bdd->prepare("DELETE FROM $table WHERE $id = ?");
    $supprimer->execute([$objet]);
    return $supprimer ;
}


// fonction pour recuperer une information dans une table à partir de l'id

function recupInfosId($bdd, $table,$id,$user_id){
    $recup = $bdd->prepare("SELECT * FROM $table WHERE $id = ?");
    $recup->execute([$user_id]);
    $infos = $recup->fetch();
    return $infos ;
}

function RechercherInfosTables($bdd, $table,$champ, $objet){
    $recup = $bdd->prepare("SELECT * FROM $table WHERE $champ = ?");
    $recup->execute([$objet]);
    return $recup ;
}



// fonction pour verifier une ou deux informations existante dans table
function InfosUserId($bdd, $table,$champ1,$champ2,$objet1,$objet2){
    $recup = $bdd->prepare("SELECT * FROM $table WHERE $champ1 = ? OR $champ2 =?   ");
    $recup->execute([$objet1,$objet2]);
    $infos = $recup->rowCount();
    return $infos ;
}


// fonction pour controler les données de l'utilisateur

function ControlDonnee($donnee){
  $control = trim(htmlspecialchars($donnee));
  return $control;
}

function ControlDonneeNumbre($donnee){
  $control = floatval($donnee);
  return $control;
}


// fonction pour securiser une donnée
function SecuriserDonnee($donnee){
  $control2 = password_hash($donnee, PASSWORD_DEFAULT);
  return $control2;
}

// fonction pour respecter les saut de ligne des données entrées par l'utilisateur


function SautLigne($donnee){
  $control3 = nl2br($donnee);
  return $control3;
}


// fonction pour une operation de multiplication
function OperationMutlti($n1,$n2){
  return $n1 * $n2;
}

// verifier l'existence d'une session
function VerifierSession($infos){
    if(isset($_SESSION[$infos])){
      return $_SESSION[$infos];
    }else{
      return "";
    }
}

// verifier l'existence d'une variable
function VerifierVariable($infos){
    if(isset($infos) AND !empty($infos)){
      return $infos;
    }else{
      return "";
    }
}


// verifier et renommer une session
function VerifierRenommerSession($infos, $nouveau_nom){
    if(isset($_SESSION[$infos])){
      $nouveau_nom = $_SESSION[$infos];
      return $nouveau_nom;
    }else{
      return "";
    }
}


// Creer un titre pour chaque page
function TitrePages(){
   $chemin = $_SERVER['SCRIPT_FILENAME'];

$nom_fiche = basename($chemin);

 $nom_page = pathinfo($chemin, PATHINFO_FILENAME);

 if($nom_fiche){
  return $nom_page;
 }
   
}