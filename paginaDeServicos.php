<?php
    include_once("conexao.php");

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $action = $_POST['action'] ?? '';

        if ($action === 'add'){
            $nome = $_POST['nome'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $preco = str_replace(',', '.', $_POST['preco'] ?? 0); 
            $duracao = $_POST['duracao'] ?? '00:00:00';
            $ativo = isset($_POST['ativo']) ? 1 : 0;

            $stmt = $pdo->prepare("INSERT INTO Servicos (nome, descricao, preco, duracao, ativo) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $descricao, $preco, $duracao, $ativo]);
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=adicionado");
            exit;
        } 
        elseif ($action === 'edit'){
            $id = $_POST['id'] ?? 0;
            $nome = $_POST['nome'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $preco = str_replace(',', '.', $_POST['preco'] ?? 0);
            $duracao = $_POST['duracao'] ?? '00:00:00';
            $ativo = isset($_POST['ativo']) ? 1 : 0;

            $stmt = $pdo->prepare("UPDATE Servicos SET nome = ?, descricao = ?, preco = ?, duracao = ?, ativo = ? WHERE id_servico = ?");
            $stmt->execute([$nome, $descricao, $preco, $duracao, $ativo, $id]);
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=atualizado");
            exit;
        }
        elseif ($action === 'delete'){
            $id = $_POST['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM Servicos WHERE id_servico = ?");
            $stmt->execute([$id]);
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=deletado");
            exit;
        }
    }

    try{
        $stmt = $pdo->query("SELECT * FROM Servicos ORDER BY id_servico DESC");
        $servicos = $stmt->fetchAll();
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
    <script src="modal.js"></script>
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
                        <strong><?php echo htmlspecialchars($s['nome']); ?></strong>
                        <p><?php echo htmlspecialchars($s['descricao']); ?></p>
                        <span>R$ <?php echo number_format($s['preco'], 2, ',', '.'); ?></span>
                        <p><?php echo htmlspecialchars($s['duracao']); ?></p>
                        <p>
                            <?php 
                            echo $s['ativo'] == '1' ? "Serviço Disponível" : "Serviço Indisponível"; 
                            ?>
                        </p>
                        
                        <div class="botoes-acoes">
                            <button class="btn-editar" onclick='ativarModal(<?php echo json_encode($s, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>Editar</button>
                            <button class="btn-deletar" onclick="deletarServico(<?php echo $s['id_servico']; ?>, '<?php echo addslashes($s['nome']); ?>')">Excluir</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="modal-fundo">
        <form class="modal" id="modal" method="POST" action="">
            
            <h2 id="modal-titulo">Adicionar Novo Serviço</h2>
            
            <input type="hidden" name="action" id="modal-action" value="add">
            <input type="hidden" name="id" id="modal-id" value="">
    
            <label for="modal-nome">Nome do Serviço</label><br>
            <input type="text" name="nome" id="modal-nome" class="inputser" placeholder="Ex.: Corte degradê" required><p></p>
    
            <label for="modal-descricao">Descrição</label><br>
            <input type="text" name="descricao" id="modal-descricao" class="inputdesc" placeholder="Descreva o serviço..."><p></p>
    
            <label for="modal-preco">Preço</label><br>
            <input type="text" name="preco" id="modal-preco" class="inputser" placeholder="0.00" required><p></p>
            
            <label for="modal-duracao">Duração</label><br>
            <input type="text" name="duracao" id="modal-duracao" class="inputser" placeholder="00:00:00" required><p></p>
            
            <label for="modal-ativo">
                <input type="checkbox" name="ativo" id="modal-ativo" value="1" checked> 
                Disponível para os clientes?
            </label>
    
            <div class="botoes-m">
                <button type="button" class="btn-cancelar" onclick="fecharModal()">Cancelar</button>
                <button type="submit" class="btn-salvar">Salvar</button>
            </div>
        </form>
    </div>
</body>
</html>
