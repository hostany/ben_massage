<?php
 include ("../security/config_header.php");
?>





    <section class="hero-wrap hero-wrap-2" style="background-image: url('<?= $config ?>templates/assets/images/gobelet.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>

    </section>

    <section class="ftco-section">
      <div class="container">
		    <!-- +++++++++++++++++++++Affichage du message+++++++++++++++++++++++ -->

                      <?php if(isset($_SESSION['msg_liste'])) : ?>
                    <div class="d recup_cat">
                        <span><?= $_SESSION['msg_liste'] ?></span> 
                         <p> <?php unset($_SESSION['msg_liste'])  ?></p>
                         </div>
                     <?php endif ?>
    <!-- +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->
       <!-- ****************************************************** -->

        <div class="container" id="nos_prod">
        <div class="row pb-5 mb-3">
           <form action="<?= $config ?>controler/rech_prod_cont.php" class="d-flex" method="post">
            <div>
               <select name="nom_cat" id="" class="form-control">
                <option value="">--Selectionner une catégorie de produit--</option>
				 <?php foreach($categories as $cat) :  ?>
                     <option value="<?= $cat['id_cat'] ?>"><?= $cat['nom_cat'] ?></option>
                <?php endforeach ?>
               </select>
            </div>
            <button class="btn btn-primary mx-3" name="send_rech">Rechercher</button>
           </form>
        </div>
        <div class="row d-flex">
			
<?php if(isset($_SESSION['liste_produit'])) : ?>
	<div class="chargement">
		<div class="load"></div>
	</div>
    <?php  $prod_index = $_SESSION['liste_produit'];  ?>	
<?php endif ?>


       <?php foreach($prod_index as $list_prod) : ?>

          <div class="col-md-4">
			<div class="card" id="panier">
				<div class="card-body p-2">
					<img src="../photos/<?= $list_prod['photo'] ;?>"  class="card-img-top"
					 height="250" style="object-fit: cover;object-position:top center">
                <div class="text-center my-1"><?= $list_prod['nom_prod'] ?> (<strong><?= $list_prod['prix_unitaire'] ?> FCFA</strong>)</div>
			    
					<p class="p-2">
					<?= CouperMots($list_prod['description']) ?>
					<button type="button" class="btn btn-default VoirProd text-info mx-2"
					 data-toggle="modal" 
					 data-target="#Infos_plus"
					 data-nom="<?= $list_prod['nom_prod'] ?>"
					 data-prix="<?= $list_prod['prix_unitaire'] ?>"
					 data-contenu="<?= $list_prod['description'] ?>"
					 data-image="<?= $list_prod['photo'] ?>"
					 >
						Voir plus ...
					</button>
					
					 <!-- ********************************************************************* -->
				</p>
				</div>
				<div class="card-footer">
					  <!-- verifier si l'utilisateur est connecté pour lancer les commandes -->
						<?php if(isset($_SESSION['auth'])) :  ?>
									<form action="<?= $config ?>controler/panier_cont.php" method="post" class="subscribe-form">
										<div class="form-group d-flex">
											<input type="hidden" name="prix" value="<?= $list_prod['prix_unitaire'] ?>">
											<?php if(isset($_SESSION['id'] )) : ?>
											<input type="hidden" name="id_user" value="<?= $_SESSION['id'] ?>">
											<?php endif ?>
											<input type="hidden" name="id_prod" value="<?= $list_prod['id_prod'] ?>">
											<input type="number" name="quantite"  class="form-control" placeholder="Quantité">
											<input type="submit" name="send_panier" value="Ajouter" class="submit px-3">
										</div>	
						            </form>
							<?php else :  ?>
                    <!-- si ce n'est pas le cas, autant le rediriger sur la page d'inscription -->
                  			        <form action="" class="subscribe-form"> 
					                <div class="form-group d-flex">
											<input type="number" name="quantite"  class="form-control" placeholder="Quantité">
											<a href="<?= $config ?>pages/inscription" class="btn btn-primary submit fs-6">Ajouter</a>
										</div>	
									</form>  
								<?php endif ?>
				
				</div>
			</div>
          </div> 

		    <?php endforeach ?>
		
		  <!-- ************************************************* -->


		  <!-- ************************************************* -->

	

		  
        </div>
      </div>
	  
    </section>

   

 <div class="modal fade" id="verticalycentered" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
							<h5 class="modal-title">Produit</h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							<div class="row">
								<div class="col-md-6">
									<img src="../ben_massage/templates/assets1/images/mas1.jpg"  class="card-img-top" height="250" style="object-fit: cover;object-position:top center">
								</div>
								<div class="col-md-6">
									<h4>Nom du produit</h4>
									<p>
										Lorem ipsum dolor sit amet consectetur adipisicing elit. 
										Possimus ipsam cum dicta! Laborum repellendus quas sint ab
										 reiciendis accusamus ratione accusantium illo 
										optio autem dolor facilis esse, cum temporibus exercitationem!
									</p>
								</div>
							</div>
							</div>
							<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
							<button type="button" class="btn btn-primary">Prix : 5000 FCFA</button>
							</div>
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->   
  
<?php unset($_SESSION['liste_produit']); ?>

<?php include ("../security/config_footer.php") ?>
