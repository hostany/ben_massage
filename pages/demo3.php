<?php include_once ("../security/config_header.php");?>

  


   <div class="container mt-5" >

     <div class="row">
        <div class="col-md-6">
          <h3>Massge <?= $infos_massage['nom_mas']  ?></h3>
          <p>
           <?= $infos_massage['description'] ?>
          </p>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-center align-items-center">
    <div class="ht card " style="width: 500px;">
        <h3 class="text-center text-light bg-primary p-2">Reserver ce massage</h3>
          <form method="post" action="<?= $config ?>controler/reserver_cont.php" class="row g-4 p-3" style="width: 100%;">
            <div class="col-md-12 mb-4">
                <input type="text" name="nom_mas" class="form-control" placeholder="Masssage <?= $infos_massage['nom_mas'] ?>">
                 <input type="hidden" name="id_mas" class="form-control" placeholder="Masssage <?= $infos_massage['id_mas'] ?>">
            </div>
             <div class="col-md-12 mb-4">
                <input type="text" name="montant" class="form-control" placeholder="Cout du massage :<?= $infos_massage['montant'] ?> FCFA ">
            </div>
            <div class="col-md-12 mb-4">
                <label for="">Définissez votre date de visite</label>
                <input type="date" name="date_r" class="form-control">
            </div>
          
             <div class=" d-flex" style="justify-content: space-between;">
              <a class="btn btn-light" href="<?= $config ?>index#massage" class="mt-4">Retour</a>
                 <button type="submit" name="send_reserv" class="btn btn-success mx-3">Reserver</button>
            </div>

        </form>
        
    </div>
      
   </div>

        </div>
     </div>







   </div>
  
   

<?php include ("../security/config_footer.php") ?>
