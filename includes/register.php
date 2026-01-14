<?php
session_start();
include("../config/conn.php");

$nome = $_POST['nome'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);


//verfica se o email ja foi registrado
$checkEmail = mysqli_query($conn, "SELECT email FROM register WHERE email = '$email'");
if ($checkEmail && mysqli_num_rows($checkEmail) > 0) {
    $_SESSION['register_error'] = 'email já registrado';
    echo "<script>alert('email ja registrado');</script>";
    header('Location: ../index.php');
    exit();
} else {
    //inserir dados no banco
    $sql = "INSERT INTO register(nome, email, senha) VALUES ('$nome', '$email', '$password')";
    mysqli_query($conn, $sql);

    $_SESSION['register_sucess'] = 'usuário registrado com sucesso';
    mysqli_close($conn);
    header('Location: ../index.php');
    exit();
}
