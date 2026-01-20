<?php include 'config.php' ?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container-fluid">
	    	<a class="navbar-brand" href="index.html">Bien-être</a>
	    	

        <!-- declaration d'une variable -->
		 <?php $user = "admin"; ?>

	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="fa fa-bars"></span> Menu
	      </button>
	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav m-auto">
    

					<li class="nav-item active"><a href="<?= $config ?>index" class="nav-link">Accueils</a></li>
					<li class="nav-item"><a href="<?= $config ?>index#massage" class="nav-link">Massages</a></li>
					<li class="nav-item"><a href="<?= $config ?>index#bilan de sante" class="nav-link">Bilan de santé</a></li>
					<li class="nav-item"><a href="<?= $config ?>index#nos_prod" class="nav-link">Nos produits</a></li>
					<li class="nav-item"><a href="<?= $config ?>pages/contact" class="nav-link">Contact</a></li>
			  	<?php  if(isset($_SESSION['auth']) && isset($_SESSION['role'])) :  ?>
						<li class="nav-item"><a href="<?= $config ?>pages/panier" class="nav-link">Commandes <span style="border-radius: 100%;width:20px;height:20px;padding:5px;background-color:red;color:white"><?= $panierUserConnecte ?></span> </a></li>
						<li class="nav-item">
							<?php  if($_SESSION['role'] == 'admin') :  ?>
							<a href="<?= $config ?>pages/admin" class="nav-link"><?= VerifierSession('nom_user')?></a>
						 <?php else :   ?>
								<a href="<?= $config ?>index" class="nav-link"><?= VerifierSession('nom_user')?></a>
						  <?php endif  ?>
						</li>
						<li class="nav-item"><a href="<?= $config ?>security/logout" class="nav-link text-danger">Deconnexion</a></li>
	             <?php  else :  ?>
                       <li class="nav-item"><a href="<?= $config ?>pages/connexion" class="nav-link">connexion</a></li>
				 <?php endif  ?>
			
			</ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
 