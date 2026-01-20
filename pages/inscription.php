<?php include ("../security/config_header.php"); ?>

  
    <!-- +++++++++++++++++++++Affichage du message+++++++++++++++++++++++ -->

                      <?php if(isset($_SESSION['msg_inst'])) : ?>
                    <div class="d recup_cat">
                        <span><?= $_SESSION['msg_inst'] ?></span> 
                         <p> <?php unset($_SESSION['msg_inst'])  ?></p>
                         </div>
                     <?php endif ?>
    <!-- +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->

   <div class="container mt-5" style="position:relative;top:15vh">
    
   <div class="d-flex justify-content-center align-items-center">
    <div class="ht card " style="width: 500px;">
        <h3 class="text-center text-light bg-primary p-2 fs-5">S'inscrire</h3>
          <form action="<?= $config ?>controler/inst_cont.php" method="post" class=" g-4 p-3" style="width: 100%;">
              <div class="col-md-12 mb-4">
                <input type="text" class="form-control" name="pseudo" placeholder="Votre nom complet">
            </div>
           <div class="col-md-12 mb-4">
                <input type="email" class="form-control" name="email" placeholder="Votre email">
            </div>
             <div class="col-md-12 mb-4">
                <input type="text" class="form-control" name="telephone" placeholder="Votre numéro de téléphone">
            </div>
             <div class=" d-flex" style="justify-content: space-between;">
              <a href="<?= $config ?>pages/connexion" class="mt-4">Dejà un compte</a>
                 <button type="submit" name="send_inst" class="btn btn-success mx-3">Envoyer</button>
            </div>

        </form>
        
    </div>
      
   </div>


   </div>
  
   

 

<?php include ("../security/foot.php") ?>
