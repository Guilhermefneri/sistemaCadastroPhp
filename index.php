<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f0fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      display: flex;
      flex-direction: column;
    }

    h2 {
      color: #4b0082;
      text-align: center;
      margin-bottom: 25px;
    }

    label {
      color: #6a1b9a;
      font-weight: bold;
      margin-bottom: 8px;
      font-size: 14px;
    }

    input {
      padding: 12px;
      margin-bottom: 20px;
      border: 2px solid #e1bee7;
      border-radius: 8px;
      outline: none;
      transition: border-color 0.3s ease;
    }

    input:focus {
      border-color: #9c27b0;
    }

    button {
      background-color: #8e24aa;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    button:hover {
      background-color: #6a1b9a;
      transform: translateY(-2px);
    }

    button:active {
      transform: translateY(0);
    }
  </style>
</head>

<body>
  <form action="includes/register.php" method="POST">
    <h2>Cadastro de Usuarios</h2>
    <label for="nome">Nome:</label>
    <input type="text" name="nome" required>
    <label for="email">E-mail:</label>
    <input type="email" name="email" required>
    <label for="password">Senha:</label>
    <input type="password" name="password" required>
    <button type="submit">Cadastrar</button>
    <button type="button" onclick="window.location.href='list.php'" style="margin-top: 5px;">Visualizar
      cadastros</button>
  </form>
  <?php
  // verifica se existe mensagem de erro (email ja registrado)
  if (isset($_SESSION['register_error'])) {
    $msg = $_SESSION['register_error'];
    echo "<script>alert('$msg');</script>";
    unset($_SESSION['register_error']); // limpa a mensagem para nao repetir
  }

  // verifica se existe mensagem de sucesso (usuario registrado)
  if (isset($_SESSION['register_sucess'])) {
    $msg = $_SESSION['register_sucess'];
    echo "<script>alert('$msg');</script>";
    unset($_SESSION['register_sucess']);
  }
  ?>
</body>

</html>