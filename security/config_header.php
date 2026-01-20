<?php
  include(__DIR__.'/head.php');

$chemin = $_SERVER['SCRIPT_FILENAME'];



if(strpos($chemin, '/pages/') !== false){
    session_start() ;
  
      include_once dirname(__DIR__). '/model/requetes.php';
        include_once dirname(__DIR__). '/model/fonction.php';
      include_once dirname(__DIR__). '/security/nav_index.php';    
}else{
     session_start() ;
   
           include_once dirname(__DIR__). '/model/requetes.php';
        include_once dirname(__DIR__). '/model/fonction.php';
        include_once dirname(__DIR__). '/security/nav_index.php';  
}





