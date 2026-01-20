<?php

try{
 $connexion = new PDO("mysql:host=localhost;dbname=ben_massage;charset=UTF8;", "root","");  
}catch(Exception $e){
    die("Une erreur de connexion :".$e->getMessage());
}
