<?php
    include_once("conexao.php");

    // Processamento de requisições POST (Adicionar ou Editar)
    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $action = $_POST['action'] ?? '';

        if ($action === 'add'){
            $nome = $_POST['nome'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $preco = $_POST['preco'] ?? 0;

            $stmt = $pdo->prepare("INSERT INTO Servicos (nome, descricao, preco, duracao, ativo) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $descricao, $preco]);
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=adicionado");
            exit;
        } 
        elseif ($action === 'edit'){
            $id = $_POST['id'] ?? 0;
            $nome = $_POST['nome'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $preco = $_POST['preco'] ?? 0;

            $stmt = $pdo->prepare("UPDATE Servicos SET nome = ?, descricao = ?, preco = ?, duracao = ?, ativo = ? WHERE id_servico = ?");
            $stmt->execute([$id_servico, $nome, $descricao, $preco]);
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=atualizado");
            exit;
        }
    }

    try{
        $stmt = $pdo->query("SELECT * FROM Servicos ORDER BY id_servico DESC");
        $servicos = $stmt->fetchAll();

        //Array com os dados da tabela servicos do banco de dados 
    }catch (Exception $e) {
        echo("Erro ao conectar no banco de dados");
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EditorServicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="bodyServico">
    <div class="content-box-s">
        <div class="box-s">
            <h1>Gerenciamento de Serviços</h1>
            <button class="btn-servicos-s" onclick="ativarModal()">Adicionar Serviço</button>

        </div>
        <div class="servicos-box">
            <?php if (empty($servicos)): ?>
            <p>Nenhum serviço cadastrado</p>
            <?php else: ?>
                <?php foreach ($servicos as $s): ?>
                    <div class="servios-visualizacao">
                        <?php echo htmlspecialchars($s['nome']); ?>
                        <p><?php echo htmlspecialchars($s['descricao']); ?></p>
                        <span>R$ <?php echo number_format($s['preco'], 2, ',', '.'); ?></span>
                        <p><?php echo htmlspecialchars($s['duracao']); ?></p>
                        <p>
                            <?php 
                            if ($s['ativo'] == '1'){
                                $ativo = "Serviço Disponível";
                            }else{
                                $ativo = "Serviço Indisponível";
                            }
                            echo htmlspecialchars($ativo); 
                            ?>
                        </p>
                        <button onclick='ativarModal(<?php echo json_encode($s); ?>)'>Editar</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal" id="modal">

        <h2>Adicionar Novo Serviço</h2>

        <label>Nome do Serviço</label><br>
        <input type="text" class="inputser" placeholder="Ex.: Corte degradê"><p></p>

        <label>Descrição</label><br>
        <input type="text" class="inputdesc" placeholder="Descreva o serviço..."><p></p>

        <label>Preço</label><br>
        <input type="text" class="inputser"><p></p>

        <div class="botoes-m">
            <a href="#" class="btn-cancelar">Cancelar</a>
            <a href="#" class="btn-salvar">Salvar</a>
        </div>
    </div>
</body>
<script src="modal.js"></script>
</html>