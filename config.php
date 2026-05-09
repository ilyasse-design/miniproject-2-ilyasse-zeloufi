<?php

session_start();

$dsn = "mysql:host=localhost;dbname=ista_attestations;charset=utf8mb4";
$username="root";
$password="";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION , PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES => false];

try{
    $pdo = new PDO($dsn,$username,$password ,$options);
    

}catch(PDOException $e){
    die("Erreur de connexion :" . $e->getMessage());
}
    
