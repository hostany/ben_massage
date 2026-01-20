<?php include ("../security/config_header.php");
   include_once('../security/controle_user.php');   
?>



<div class="container-fluid" style="position:relative;top:18vh">


  <div class="d-flex justify-content-center align-items-center mt-5">
    <div class="card w-50">
        <div class="card-header">Payement  </div>
        <div class="card-body p-3">
            <form action="<?= $config ?>controler/confirmCont.php" class=" g-4">
                <div class="col-md-12 mb-3">
                    <input type="text"  name="TotalCmd" class="form-control text-info" value="Montant à payer : <?= VerifierSession('total')   ?> FCFA">
                </div>
                <div class="col-md-12 mb-3">
                    <input type="text" name="code_cmd" class="form-control text-info" value="Code commande : <?= VerifierSession('code_cmd')   ?> ">
                </div>
                <div class="col-md-12 mb-3">

                    <input type="text" name="nom_client" class="form-control" value="<?=  $nom_client ?>">
                </div>
                <div class="col-md-12 mb-3">

                    <input type="text" name="numAdmin" class="form-control" placeholder="Numero de dépôt : <?=  $numeroAdmin  ?> ">
                </div>
                <div class="btn text-center">
                    <button type="submit" name="send_confirm" class="btn btn-success">Confirmer commande</button>
                </div>
            </form>
        </div>
    </div>
  </div>
   
</div>

 



















<?php include_once ("../security/foot.php") ?>
