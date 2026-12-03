<?php 
try 
{
    $pdo = new PDO("mysql:host=localhost;dbname=movie;charset=utf8mb4", "root", "");
}
catch (Exception $e)
{
    die("Erreur : " . $e->getMessage());
}
?>