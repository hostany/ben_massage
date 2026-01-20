<?php include ("../security/config_header.php");
   include_once('../security/controle_user.php');   
?>

     <!-- +++++++++++++++++++++Affichage du message+++++++++++++++++++++++ -->

                      <?php if(isset($_SESSION['msg_pan_prod'])) : ?>
                    <div class="d recup_cat">
                        <span><?= $_SESSION['msg_pan_prod'] ?></span> 
                         <p> <?php unset($_SESSION['msg_pan_prod'])  ?></p>
                         </div>
                     <?php endif ?>
    <!-- +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->

<div class="container-fluid" style="margin:15vh 0">
   <div class="card mb-0">
    <div class="card-title d-flex justify-content-between bg-dark text-light p-2">
            <h3 class="text-light">Liste des produits commandés</h3>
            <h3 class="text-light mx-2">Nombre de produit :<?= $panierUserConnecte ?> </h3>
    </div>

             <!-- +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->
              <?php  if(isset($listeCommandesUser)) : ?>
            <table class="table table-striped table-bordered">
            <tr>
                <th>CODES</th>
                <th>NOM</th>
                <th>PRIX</th>
                <th>QUANTITE</th>
                <th>TOTAL</th>
                <th class="text-center">Actions</th>
            </tr>
            <?php foreach($listeCommandesUser as $listes): ?>
            <tr>
                <td><?= $listes['code_cmd'] ?></td>
                <td><?= $listes['nom_prod'] ?></td>
                <td><?= $listes['prix'] ?> FCFA</td>
                <td><?= $listes['quantite_cmd'] ?></td>
                <td><?= $listes['total'] ?> FCFA</td>
                <td class="text-center">
                    <button class="btn btn-close pan_mod"
                         data-toggle="modal" 
                        data-target="#pm" 
                        data-qt = "<?= $listes['quantite_cmd'] ?>"
                        data-id = "<?= $listes['id_p'] ?>",
                        data-prix = "<?= $listes['prix'] ?>"
                        >
                          <i class="bi bi-pencil text-primary"></i>
                        </button>
                          <button class="btn btn-close pan_sup"
                           data-toggle="modal" 
                           data-target="#ps" 
                           data-id = "<?= $listes['id_p'] ?>">
                          <i class="bi bi-trash text-danger"></i>
                        </button>
              
                </td>
            </tr>
            <?php endforeach ?>
            <tr>
                <td colspan="6">Total : <?= $panierTotal ?> FCFA</td>
            </tr>
        </table>
        <?php else :  ?>
                      <table class="table table-striped table-bordered">
                    <tr>
                        <th>CODES</th>
                        <th>NOM</th>
                        <th>PRIX</th>
                        <th>QUANTITE</th>
                        <th>TOTAL</th>
                        <th class="text-center">Actions</th>
                    </tr>
                       <td class="text-center text-info" colspan="6">Ajoutez ici vos produits</td>
                    <tr>
                        
                    </tr>
                </table>
        <?php endif ?>
        <!-- ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->
   </div>
    <?php  if(isset($listeCommandesUser)) : ?>
        <div class="text-center mt-4">
          <form action="<?= $config ?>controler/comand_valid_cont.php" method="post">
            <input type="hidden" name="code_cmd" class="form-control" value="<?= $_SESSION['code_cmd'] ?>">
            <input type="hidden" name="total" class="form-control" value="<?=  $commandesT ?>">
          <button class="btn btn-success" name="valide_cmd">Commander</button>
          </form>
          
        </div>
  <?php endif ?>    
</div>

 



















<!-- ************code pour modifier les information du produit************** -->

 <div class="modal fade" id="pm" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered modal-md">
						<div class="modal-content">
							<div class="modal-header bg-success">
							<h5 class="modal-title text-light">Mise à jour</h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							   <form class="text-center" action="<?= $config ?>controler/mod_panier_cont.php" method="post" enctype="multipart/form-data">
                            <input type="text" name="qt"  class="form-control" id="qt_p">
                            <input type="hidden" name="prix"  class="form-control" id="prix_p">
                            <input type="hidden" name="id"  class="form-control" id="id_p">
                  
                              <div class="modal-footer mt-2 p-0">
							    <button  class="btn btn-secondary" data-dismiss="modal">Retour</button>
							    <button type="submit" name="mod_pan" class="btn btn-danger" >Modifier</button>
							    </div>
                 </form>
							
            </div>
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->


     <!-- code pour supprimer un produit selectionné -->

 <div class="modal fade" id="ps" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered modal-md">
						<div class="modal-content">
							<div class="modal-header bg-success">
							<h5 class="modal-title text-light">Message d'alerte</h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							   <form class="text-center" action="<?= $config ?>controler/sup_panier_cont.php" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="id" class="form-control" id="id_pan_sup">
                 <p class="">Voulez-vous vraiment supprimer ?</p>
                  
                  <div class="modal-footer p-0">
							    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
							    <button type="submit" name="sup_pan" class="btn btn-danger" >Confirmer</button>
							    </div>
                 </form>
							
            </div>
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->



<?php include_once ("../security/config_footer.php") ?>
