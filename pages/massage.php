    <?php 
       include_once('../security/controle_user.php');   
    include_once('../security/config_admin.php');

    ?>

    <!-- +++++++++++++++++++++Affichage du message+++++++++++++++++++++++ -->

                      <?php if(isset($_SESSION['msg_massage'])) : ?>
                    <div class="d recup_cat">
                        <span><?= $_SESSION['msg_massage'] ?></span> 
                         <p> <?php unset($_SESSION['msg_massage'])  ?></p>
                         </div>
                     <?php endif ?>
    <!-- +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ -->
   
    <!-- Header -->
    <div class="header bg-success pb-8 pt-5 pt-md-8">
      <div class="container-fluid">
         <div class="d-flex justify-content-between">
                <div class="d">
                    <!-- *************enregistrement du client********** -->
                     <button type="button" class="btn btn-default text-info mx-2" data-toggle="modal" data-target="#verticalycentered">
						Ajouter massage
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
      <div class="row">
        <div class="col">
          <div class="card shadow">
            <div class="card-header border-0">
              <h3 class="mb-0">Liste des massages</h3>
            </div>
            <div class="table-responsive">
              <table class="table align-items-center table-flush">
                <thead class="thead-light">
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nom</th>
                    <th scope="col" class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($massage as $list_mas) : ?>
                  <tr>
                  
                    <td>   <?= $list_mas['id_mas'] ?></td>
                      <td>   <?= $list_mas['nom_mas'] ?></td>

                    <td class="text-center">
                        <button class="btn btn-close voirD" 
                        data-toggle="modal" 
                        data-target="#view" 
                        data-nom = "<?= $list_mas['nom_mas'] ?>"
                        data-contenu = "<?= $list_mas['description'] ?>">
                          <i class="bi bi-eye "></i>
                        </button>
                        <button class="btn btn-close modD"
                         data-toggle="modal" 
                        data-target="#mod" 
                        data-nom = "<?= $list_mas['nom_mas'] ?>"
                        data-contenu = "<?= $list_mas['description'] ?>"
                        data-id = "<?= $list_mas['id_mas'] ?>" >
                          <i class="bi bi-pencil text-primary"></i>
                        </button>
                        <button class="btn btn-close supD"
                        data-toggle="modal" 
                        data-target="#sup" 
                        data-id = "<?= $list_mas['id_mas'] ?>"
                        data-nom = "<?= $list_mas['nom_mas'] ?>"
                        >
                          <i class="bi bi-trash text-danger"></i>
                        </button>
                    </td>
                  </tr>
                   <?php endforeach ?>

                
                 
                 
                 
                </tbody>
              </table>
            </div>
            <div class="card-footer py-4">
              <nav aria-label="...">
                <ul class="pagination justify-content-end mb-0">
                  <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">
                      <i class="fas fa-angle-left"></i>
                      <span class="sr-only">Previous</span>
                    </a>
                  </li>
                  <li class="page-item active">
                    <a class="page-link" href="#">1</a>
                  </li>
                  <li class="page-item">
                    <a class="page-link" href="#">2 <span class="sr-only">(current)</span></a>
                  </li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item">
                    <a class="page-link" href="#">
                      <i class="fas fa-angle-right"></i>
                      <span class="sr-only">Next</span>
                    </a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
      <!-- Dark table -->
   

      
   <!-- modal enregistrement de client -->
       <div class="modal fade" id="verticalycentered" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header">
							<h5 class="modal-title">Enregistrer un nouveau massage</h5>
							<button type="button" class="btn-close" data-dismiss="modal" aria-label="close"></button>
							</div>
							<div class="modal-body">
							   <form action="<?= $config ?>controler/massage_cont.php" class="row g-4" method="post">
                                   <div class="col-md-12 mb-4">
                                    <input type="text" class="form-control" name="nomMas" placeholder="Nom massage">
                                </div>
                                 <div class="col-md-12 mb-4">
                                    <input type="text" class="form-control" name="montant" placeholder="Montant">
                                </div>
                                    <div class="col-md-12 mb-4">
                                      <textarea name="description" placeholder="Contenu du massage" class="form-control"></textarea>
                                    
                                </div>
                                   <div class="col-md-12 mb-4">
                                    <select name="categoriMas" id="" class="form-control"  >
                                      <option value=""selected >Choisir une categorie</option>
                                      <?php foreach($categorie as $cat) :  ?>
                                      <option value="<?= $cat['id_cat_mas'] ?>"><?= $cat['nom_cat_mas'] ?></option>
                                       <?php endforeach ?>
                                    </select>
                                </div>
                               
                                <div class="text-center">
                                    <button class="btn btn-primary" name="send_massage">Enregistrer</button>
                                </div>
                               </form>
							</div>
							</div>
							
						</div>
						</div>
					</div><!-- End Vertically centered Modal-->





      <?php 
include_once('../security/foot_admin.php');

?>




