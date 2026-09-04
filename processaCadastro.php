<?php
// Validacao de email pro cadastro pra depois:
session_start();

include_once('conexao.php');

$status = "";
$mensagem = "";

$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '';
$senha = $_POST['senha'] ?? '';
$nome = $_POST['nome'] ?? '';
$cpf = $_POST['cpf'] ?? '';

function ValidacaoDeUsuario($pdo, $email, $senha, $nome, $cpf)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ["status" => "deu ruim", "mensagem" => "E-mail inválido!"];
    }

    if (empty($senha)) {
        return ["status" => "erro", "mensagem" => "A senha é obrigatória."];
    }

    $cpf = FormatarCpf($cpf);

    $senha = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "SELECT * FROM Users WHERE cpf= ? OR email=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cpf, $email]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        return ["status" => "erro", "mensagem" => "CPF ou E-mail inválido"];
    }

    if($cpf == "CPF inválido"){
        return ["status" => "erro", "mensagem" => "CPF inválido"];
    } 

    $sql = "INSERT INTO Users (nome, email, senha, cpf, e_admin) VALUES 
    (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $email, $senha, $cpf, 0]);

    $novoId = $pdo -> lastInsertId();

    $_SESSION["usuario"] = [
        "id_usuario" => $novoId,
        "nome" => $nome,
        "e_admin" => "0"
    ];

    return ["status" => "ok", "mensagem" => "Cadastro efetuado com sucesso!"];
}

function FormatarCpf($cpf)
{
    // Remove tudo que não é um número.
    $cpfLimpo = preg_replace('/\D/', '', $cpf);

    if (strlen($cpfLimpo) != 11) {
        return "CPF inválido";
    } else {
        return preg_replace(
            "/(\d{3})(\d{3})(\d{3})(\d{2})/",
            "$1.$2.$3-$4",
            $cpfLimpo
        );
    }
}

$data = ValidacaoDeUsuario($pdo, $email, $senha, $nome, $cpf);

echo json_encode($data);
?>