<?php 
    $server = "localhost";
    $user = "root";
    $password = "";
    $db = "cadastro";

    //conexao com o banco de dados
    $conn = mysqli_connect($server, $user, $password, $db);

    //verifica a conexao
    if(!$conn){
        die("Conection failed: " . mysqli_connect_error());
    }

?>