<?php
include_once('../security/config_tr.php');

$code_cmd = $conn->real_escape_string($_POST['code_cmd']);

// Récupération commande
$commande = $conn->query("
    SELECT * FROM commandes
    WHERE code_cmd = '$code_cmd'
")->fetch_assoc();

// Récupération lignes de commande + nom produit
$lignes = $conn->query("
    SELECT lc.quantite, lc.prix, p.nom_prod
    FROM ligne_command lc
    JOIN produits p ON p.id_prod = lc.id_prod
    WHERE lc.code_cmd = '$code_cmd'
");

$message = "Bonjour,\n";
$message .= "Je souhaite confirmer la commande suivante :\n\n";
$message .= "Code commande : {$commande['code_cmd']}\n";
$message .= "Date : {$commande['date']} à {$commande['heure']}\n\n";

while ($ligne = $lignes->fetch_assoc()) {
    $sous_total = $ligne['quantite'] * $ligne['prix'];
    $message .= "- {$ligne['nom_prod']} ({$ligne['quantite']}) : {$sous_total} FCFA\n";
}

$message .= "\nTotal à payer : {$commande['total']} FCFA\n\n";
$message .= "Merci de faire le dépôt sur :\n";
$message .= "MTN MoMo : 97 00 00 00\n";
$message .= "Nom : MON ENTREPRISE";

$numero_whatsapp = "22997000000";
$message_encode = urlencode($message);

header("Location: https://wa.me/$numero_whatsapp?text=$message_encode");
exit;
