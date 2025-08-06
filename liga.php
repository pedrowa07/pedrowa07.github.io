<?php

header('Content-Type: text/html; charset=utf-8');
session_start();
if (!empty($_POST)) {

    // Cria a conexão
    //credenciais de acesso
    $servidor = "localhost";
    $utilizador = "root";
    $password = "";
    $basedados = "psim19db";

    //$link = mysql_connect("localhost", "root", "root");
    //mysql_select_db("psim19");
    //mysql_set_charset('utf8', $link);

    $ligacao = mysqli_connect($servidor, $utilizador, $password, $basedados) or exit('Erro de ligação ao Banco de Dados');
    mysqli_set_charset($ligacao, "utf8");


    // verifica a conexão
    if (!$ligacao) {
        die('Problemas de Ligação: ' . mysqli_error($ligacao));
    } else {
        $username = mysqli_real_escape_string($ligacao, $_POST['username']);
        $password = sha1($_POST['password']);
        // define o query para verificar se o user está registado e com os dados corretos
        $consulta = "SELECT userid, username FROM users WHERE username = '$username' AND password = '$password' ";
        $login = mysqli_query($ligacao, $consulta);
        if ($login && mysqli_num_rows($login) == 1) {
            $registo = mysqli_fetch_array($login, MYSQLI_ASSOC);
            $_SESSION['id'] = $registo['userid'];
            $_SESSION['username'] = $registo['username'];

            mysqli_free_result($login);
            mysqli_close($ligacao);

            // Redireciona após login bem-sucedido
            header("Location: inicio.php");
            exit();
        } else {
            // utilizador não validade... remete novamente para página de Login
            echo "<p>Utilizador ou password inválidos. <a href=\"index.php\">Tente novamente</a></p>";
        }
    }
}