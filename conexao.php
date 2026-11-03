<?php
$host = "localhost:3306";
$banco = "gama";
$usuario = "root";
$senha = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //echo "Conexão realizada com sucesso! <br>";
}
catch (PDOException $e)
{
    die("Erro ao encontrar com o banco de dados, abra-o primeiro! " . $e->getMessage());
}

?>