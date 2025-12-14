<?php
include_once "include/database.php";
if(isset($_POST['supprimer'])){
    $id = $_POST['id'];
    
    $sqlState = $connexion->prepare('DELETE FROM items WHERE ID = ?');

    $result = $sqlState->execute([$id]);
    header('location: listecard.php');
}



?>