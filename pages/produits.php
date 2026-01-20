    <?php 
    include_once('../security/controle_user.php');     
    include_once('../security/config_admin.php');
 
    ?>
   
    <!-- +++++++++++++++++++++Affichage du message+++++++++++++++++++++++ -->

                      <?php if(isset($_SESSION['msg_prod'])) : ?>
                    <div class="d recup_cat">
                        <span><?= $_SESSION['msg_prod'] ?></span> 
                         <p> <?php unset($_SESSION['msg_prod'])  ?></p>
                         </div>
                     <?php endif ?>
    <!-- +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->

    <!-- Header -->
    <div class="header bg-success pb-8 pt-5 pt-md-8">
      <div class="container-fluid">
         <div class="d-flex justify-content-between">
                <div class="d">
                    <!-- *************enregistrement du client********** -->
                     <button type="button" class="btn btn-default text-info mx-2" data-toggle="modal" data-target="#add">
						Ajouter produit
					</button>

                    <!-- **************************************************** -->
                </div>



                <div class="d">
                    <!-- *************rechercher produit*********** -->
                    <form class="navbar-search navbar-search-dark form-inline  d-none d-md-flex ml-lg-auto">
                        <div class="form-group mb-0">
                            <div class="input-group input-group-alternative">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input class="form-control" placeholder="Search" type="text">
                            </div>
                        </div>
                        </form>

                    <!-- ****************************************** -->
                </div>
         </div>
      </div>
    </div>

    <div class="container-fluid mt--7">
      <!-- Table -->
          <!-- Table -->
      <div class="row">
        <div class="col">
          <div class="card shadow">
            <div class="card-header border-0">
              <h3 class="mb-0">Liste des produits</h3>
            </div>
            <div class="table-responsive">
              <table class="table align-items-center table-hover ">
                <thead class="thead-light">
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Qt</th>
                    <th scope="col">Prix</th>
                    <th scope="col" class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                 <?php foreach($produits as $list_prod) : ?>
                  <tr>
                  
                    <td>   <?= $list_prod['id_prod'] ?></td>
                      <td>   <?= $list_prod['nom_prod'] ?></td>
                            <td>   <?= $list_prod['quantite'] ?></td>
                                  <td>   <?= $list_prod['prix_unitaire'] ?></td>

                    <td class="text-center">
                        <button class="btn btn-close voirD" 
                        data-toggle="modal" 
                        data-target="#view" 
                        data-nom = "<?= $list_prod['nom_prod'] ?>"
                        data-contenu = "<?= $list_prod['description'] ?>",
                        data-quantite = "<?= $list_prod['quantite'] ?>",
                        data-prix = "<?= $list_prod['prix_unitaire'] ?>"

                        >
                          <i class="bi bi-eye "></i>
                        </button>
                        <button class="btn btn-close modD"
                         data-toggle="modal" 
                        data-target="#mod" 
                        data-nom = "<?= $list_prod['nom_prod'] ?>"
                        data-contenu = "<?= $list_prod['description'] ?>",
                        data-quantite = "<?= $list_prod['quantite'] ?>",
                        data-prix = "<?= $list_prod['prix_unitaire'] ?>"
                        >
                          <i class="bi bi-pencil text-primary"></i>
                        </button>
                        <button class="btn btn-close supD"
                        data-toggle="modal" 
                        data-target="#sup" 
                        data-id = "<?= $list_prod['id_prod'] ?>"
                        data-nom = "<?= $list_prod['nom_prod'] ?>"
                        >
                          <i class="bi bi-trash text-danger"></i>
                        </button>
                    </td>
                  </tr>
                   <?php endforeach ?>

                </tbody>
              </table>
            </div>
      <!-- Dark table -->
   

 






<!--+++++++++++++++++++++ enregistrer un Produit +++++++++++++++++++-->
       <!-- ***************************modifier le produit********************* -->
 <div class="modal fade" id="add" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered modal-lg">
						<div class="modal-content">
							<div class="modal-header">
							<h5 class="modal-title">Nouvel produit</h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							   <form class="row" action="<?= $config ?>controler/traitement_produit" method="post" enctype="multipart/form-data">
                  <div class="col-md-12 mb-3">
                    <input name="nom"  type="text" class="form-control" placeholder="Nom du produit">
                  </div>
                  <div class="col-md-12 mb-3">
                    <input name="prix" id="prix_mod" type="text" placeholder="Prix unitaire" class="form-control">
                  </div>
                    <div class="col-md-6 mb-3">
                    <input name="quantite"  type="text" placeholder="Quantité" class="form-control">
                  </div>
                     <div class="col-md-6 mb-4">
                                    <select name="categorie" id="" class="form-control"  >
                                      <option value=""selected >Choisir une categorie</option>
                                      <?php foreach($categories as $cat) :  ?>
                                      <option value="<?= $cat['id_cat'] ?>"><?= $cat['nom_cat'] ?></option>
                                       <?php endforeach ?>
                                    </select>
                                </div>
                  <div class="col-md-12 mb-3">
                    <input name="photo" id="photo_mod"  type="file" class="form-control">
                  </div>
               
                  <div class="col-md-12 mb-3">
                   <textarea name="contenu" rows="5" placeholder="id_prod du produit" cols="5"  class="form-control"></textarea>
                  </div>
                  <div class="modal-footer">
							    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
							    <button type="submit" name="send_prod" class="btn btn-primary" >Ajouter</button>
							    </div>
                 </form>
							
            </div>
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->
   <!-- +++++++++++++++++++++++++++++++++++++ -->









<!-- ***************************voir les details sur les produits********************* -->
 <div class="modal fade" id="view" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered modal-lg">
						<div class="modal-content">
							<div class="modal-header">
							<h5 class="modal-title" id="noms" style="color: dark;"></h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							   <div class="row">
                  <div class="col-md-4">
                    <img src="" alt="" class="img-fluid" style="border-radius: 12px;border:groove 2px aqua"  id="tof_prod">
                  </div>
                  <div class="col-md-8">
                    <p id="contenus" style="box-shadow:2px 2px 8px aqua;padding:10px;"></p>
                     <strong style="box-shadow:2px 2px 8px aqua;padding:10px;">
                      Prix du produit : <span id="prixs"></span> </strong>
                  </div>
                 </div>
							</div>
							<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
							</div>
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->




<!-- ************************************************voir details produits********************* -->















<!-- ***************************modifier le produit********************* -->
 <div class="modal fade" id="mod" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered modal-lg">
						<div class="modal-content">
							<div class="modal-header">
							<h5 class="modal-title" id="noms" style="color: dark;"></h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							   <form class="row" action="<?= $config ?>controler/mod_prod_cont" method="post" enctype="multipart/form-data">
                  <div class="col-md-12 mb-3">
                    <input name="nom_p" id="nom_mod" type="text" class="form-control">
                    <input name="id_prod" id="id_p" type="hidden" class="form-control">
                  </div>
                  <div class="col-md-12 mb-3"><input name="prix_p" id="prix_mod" type="text" class="form-control"></div>
                  <div class="col-md-12 mb-3"><input name="photo" id="photo_mod" type="file" class="form-control"></div>
                  <div class="col-md-12 mb-3">
                   <textarea name="contenu_p" rows="5" cols="5" id="contenu_mod" class="form-control"></textarea>
                  </div>
                  <div class="modal-footer">
							    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
							    <button type="submit" name="mod_prods" class="btn btn-primary" >Mise à jour</button>
							    </div>
                 </form>
							
            </div>
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->




<!-- ************************************************voir details produits********************* -->









<!-- ***************************supprimer le produit********************* -->
 <div class="modal fade" id="sup" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered modal-md">
						<div class="modal-content">
							<div class="modal-header bg-success">
							<h5 class="modal-title text-light">Message d'alerte</h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							   <form class="text-center" action="<?= $config ?>controler/sup_prod_cont.php" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="id" class="form-control" id="id_sups">
                 <p class="">Voulez-vous vraiment supprimer <span id="nom_sups"></span> ?</p>
                  
                  <div class="modal-footer p-0">
							    <button type="button" class="btn btn-secondary" data-dismiss="modal">Retour</button>
							    <button type="submit" name="sup_prods" class="btn btn-danger" >Confirmer</button>
							    </div>
                 </form>
							
            </div>
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->




<!-- ************************************************voir details produits********************* -->












<?php include_once('../security/foot_admin.php');?>



