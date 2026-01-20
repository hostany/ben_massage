<nav class="navbar navbar-vertical fixed-left navbar-expand-md navbar-light bg-white" id="sidenav-main">
    <div class="container-fluid">
      <!-- Toggler -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- Brand -->
      <a class="navbar-brand pt-0" href="<?= $config ?>index">
        <img src="../templates/assets2/img/brand/g2.png" class="navbar-brand-img" alt="...">
      </a>
      <!-- User -->
      <ul class="nav align-items-center d-md-none">
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-icon" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="ni ni-bell-55"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right" aria-labelledby="navbar-default_dropdown_1">
            <a class="dropdown-item" href="#">Action</a>
            <a class="dropdown-item" href="#">Another action</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#">Something else here</a>
          </div>
        </li>
      </ul>
      <!-- Collapse -->
      <div class="collapse navbar-collapse" id="sidenav-collapse-main">
        <!-- Collapse header -->
        <div class="navbar-collapse-header d-md-none">
          <div class="row">
            <div class="col-6 collapse-brand">
              <a href="./index.html">
                <img src="<?= $config ?>templates/assets2/img/brand/g1.png">
              </a>
            </div>
            <div class="col-6 collapse-close">
              <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle sidenav">
                <span></span>
                <span></span>
              </button>
            </div>
          </div>
        </div>
        <!-- Form -->
        <form class="mt-4 mb-3 d-md-none">
          <div class="input-group input-group-rounded input-group-merge">
            <input type="search" class="form-control form-control-rounded form-control-prepended" placeholder="Search" aria-label="Search">
            <div class="input-group-prepend">
              <div class="input-group-text">
                <span class="fa fa-search"></span>
              </div>
            </div>
          </div>
        </form>
        <!-- Navigation -->
        <ul class="navbar-nav">
          <li class="nav-item  active ">
            <a class="nav-link  active " href="<?= $config ?>/pages/admin">
              <i class="ni ni-compass-04 text-yellow"></i> Tableau de bordsss
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link " href="<?= $config ?>/pages/client">
              <i class="ni ni-circle-08 text-blue"></i> Clients
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link " href="<?= $config ?>/pages/categorie">
              <i class="ni ni-ungroup text-orange"></i> Categories Produits
            </a>
          </li>
                <li class="nav-item">
            <a class="nav-link " href="<?= $config ?>/pages/categorie_massage">
              <i class="ni ni-ungroup text-orange"></i> Categories Massage
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link " href="<?= $config ?>pages/produits">
             <i class="ni ni-bag-17 text-success"></i> Produits
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link " href="<?= $config ?>/pages/bilan">
              <i class="ni ni-active-40 text-red"></i> Bilan de santé
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= $config ?>pages/massage">
              <i class="ni ni-satisfied text-info"></i> Massage
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= $config ?>pages/reservation">
              <i class="ni ni-book-bookmark text-pink"></i> Reservations
            </a>
          </li>

		   <li class="nav-item">
            <a class="nav-link" href="<?= $config ?>pages/commande">
              <i class="ni ni-cart text-dark"></i> Commandes
            </a>
          </li>
        </ul>
        <!-- Divider -->
       

       
      </div>
    </div>
  </nav>


  <div class="main-content">
    <!-- Navbar -->
    <nav class="navbar navbar-top navbar-expand-md navbar-dark" id="navbar-main">
      <div class="container-fluid">
        <!-- Brand -->
        <a class="h4 mb-0 text-white text-uppercase d-none d-lg-inline-block" href="./index.html"><?= TitrePages() ?></a>
        <!-- Form -->
      

        <!-- User -->
        <ul class="navbar-nav align-items-center d-none d-md-flex">
          <li class="nav-item dropdown">
            <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <div class="media align-items-center">
                <span class="avatar avatar-sm rounded-circle">
                  <img alt="Image placeholder" src="<?= $config ?>templates/assets2/img/theme/ph.jpg">
                </span>
                <div class="media-body ml-2 d-none d-lg-block">
                  <span class="mb-0 text-sm  font-weight-bold"><?= $_SESSION['nom_user'] ?></span>
                </div>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
              <div class=" dropdown-header noti-title">
                <h6 class="text-overflow m-0">Welcome!</h6>
              </div>
              <a href="<?= $config ?>pages/profil" class="dropdown-item">
                <i class="ni ni-single-02"></i>
                <span>Mon compe</span>
              </a>
              <a href="./examples/profile.html" class="dropdown-item">
                <i class="ni ni-settings-gear-65"></i>
                <span>parametres</span>
              </a>

              <div class="dropdown-divider"></div>
              <a href="<?= $config ?>security/logout" class="dropdown-item">
                <i class="ni ni-user-run"></i>
                <span>Deconnexion</span>
              </a>
            </div>
          </li>
        </ul>
      </div>
    </nav>
    <!-- End Navbar -->