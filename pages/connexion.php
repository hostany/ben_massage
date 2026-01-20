<?php
 include ("../security/config_header.php");
?>

      <!-- +++++++++++++++++++++Affichage du message+++++++++++++++++++++++ -->

                      <?php if(isset($_SESSION['msg_login'])) : ?>
                    <div class="d recup_cat">
                        <span><?= $_SESSION['msg_login'] ?></span> 
                         <p> <?php unset($_SESSION['msg_login'])  ?></p>
                         </div>
                     <?php endif ?>
    <!-- +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->

   <div class="container mt-5" style="position:relative;top:15vh">
    
   <div class="d-flex justify-content-center align-items-center">
    <div class="ht card " style="width: 500px;">
        <h3 class="text-center text-light bg-primary p-2">Se connecter</h3>
          <form action="<?= $config ?>controler/connect_cont.php" class=" g-4 p-3" style="width: 100%;" method="POST">
            <div class="col-md-12 mb-4">
                <input type="number" name="numero" class="form-control" placeholder="Votre numero de téléphone">
            </div> 
             <div class=" d-flex" style="justify-content: space-between;">
              <a href="<?= $config ?>pages/inscription" class="mt-4">S'inscrire</a>
                 <button type="submit" name="send_login" class="btn btn-success mx-3">Envoyer</button>
            </div>

        </form>
        
    </div>
      
   </div>


   </div>
 
  
   

 

<?php include ("../security/foot.php") ?>
