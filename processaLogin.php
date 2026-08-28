<?php 
    session_start();

    include_once('conexao.php');
    
    $status = "";
    $mensagem = "";

    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? "";
    $senha = $_POST["senha"] ?? "";

    // echo password_hash($senha, PASSWORD_DEFAULT) . "<p>";

    function ValidacaoLogin($pdo, $email, $senha, ){
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            return["status" => "deu ruim", "mensagem" => "E-mail inválido!"];
        }

        if (empty($senha)) {
            return ["status" => "erro", "mensagem" => "A senha é obrigatória."];
        }

        $sql = "SELECT * FROM Users WHERE email = ?";

        $stmt = $pdo -> prepare($sql);
        $stmt -> execute([$email]);

        $emailUsuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if($emailUsuario && password_verify($senha, $emailUsuario['senha'])){
            $_SESSION["usuario"] = [
                "nome" => $emailUsuario["nome"],
                "id_usuario" => $emailUsuario["id_user"],
                "admin" => $emailUsuario["e_admin"]
            ];
            
            // Depois eu faço isso. Ass: Pedro de Matos.
            //$_SESSION["profilePic"] = 

            return["status" => "ok", "mensagem" => "Login efetuado com sucesso!"];
        }
        else{
            return["status" => "nao ok", "mensagem" => "E-mail de usuário ou senha incorreto!"];
        }

    }

    $data = ValidacaoLogin($pdo, $email, $senha); 

    echo json_encode($data);
?>