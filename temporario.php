<section id="sobreNos">
            <h1>
                Sobre Nós e Serviços
            </h1>

            <div class="center">
                <div class="card">
                    <div class="card-title">
                        Sobre Nós
                    </div>
                        <div class="card-content">
                             Nós da barbearia Gama's Corte, temos como objetivo proporcionar aos nossos clientes uma experiência única e satisfatória, oferecemos serviços de corte de cabelo, barba , garantindo que cada visita seja um momento de relaxamento e estilo. Nosso compromisso é com a excelência no atendimento e a satisfação total dos nossos clientes.
                        </div>

                    
                </div>

                <div class="card">
                    
                        <div class="card-title">
                            Serviços
                        </div>
                            <div class="card-content">
                                Na Gama's Corte, oferecemos uma variedade de serviços de barbearia para atender às suas necessidades. Nossos serviços incluem:<p>  Cortes de cabelo modernos e clássicos<br> Aparo de barba <br> Design de sobrancelhas <br> Alisante <br> Luzes
                            </div>
                    
                </div>

                <div class="card">         
                        <div class="card-title">
                            Endereço 
                        </div>
                            <div class="card-content">
                                Atualmente nosso endereço está localizado em:<p> Rua Luanda, 267 - Jardim Lina Cotia SP, 06716-659<p> Venha até nós e conheça nossos serviços, estamos ansiosos para recebê-lo em nossa barbearia.
                            </div>
                </div>
            </div>

        </section>
        
        <?php
include_once("conexao.php");

// Processamento de requisições POST (Adicionar ou Editar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $nome = $_POST['nome'] ?? '';
        $descricao = $_POST['descricao'] ?? '';
        $preco = $_POST['preco'] ?? 0;

        $stmt = $pdo->prepare("INSERT INTO servicos (nome, descricao, preco) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $descricao, $preco]);
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=adicionado");
        exit;
    } 
    elseif ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $nome = $_POST['nome'] ?? '';
        $descricao = $_POST['descricao'] ?? '';
        $preco = $_POST['preco'] ?? 0;

        $stmt = $pdo->prepare("UPDATE servicos SET nome = ?, descricao = ?, preco = ? WHERE id_servico = ?");
        $stmt->execute([$id_servico, $nome, $descricao, $preco]);
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=atualizado");
        exit;
    }
}

// Busca os serviços cadastrados
try {
    $stmt = $pdo->query("SELECT * FROM Servicos ORDER BY id_servico DESC");
    $servicos = $stmt->fetchAll();
} catch (Exception $e) {
    // Array vazio caso a tabela ainda não exista no ambiente de teste
    $servicos = [
        ['id' => 1, 'nome' => 'Corte e Barba', 'descricao' => 'Análise de mercado e plano de negócios completo.', 'preco' => 350.00],
        ['id' => 2, 'nome' => 'Desenvolvimento Web', 'descricao' => 'Criação de site institucional responsivo e otimizado.', 'preco' => 1500.00],
        ['id' => 3, 'nome' => 'Design de Logotipo', 'descricao' => 'Criação de identidade visual completa e manual da marca.', 'preco' => 600.00],
        ['id' => 4, 'nome' => 'Suporte Técnico Mensal', 'descricao' => 'Manutenção preventiva e corretiva de sistemas.', 'preco' => 450.00]
    ];
    var_dump($servicos);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Serviços</title>
    <img src="Imagens/logoGama.jpeg">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-color: #1e293b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 1.5rem;
            margin: 0;
            color: #0f172a;
        }

        .btn {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn:hover {
            background-color: var(--primary-hover);
        }

        /* Div com Scroll para os serviços */
        .scroll-container {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px;
            background: #fff;
        }

        .service-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            transition: background 0.1s;
        }

        .service-card:last-child {
            border-bottom: none;
        }

        .service-card:hover {
            background-color: #f1f5f9;
        }

        .service-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.1rem;
            color: #0f172a;
        }

        .service-info p {
            margin: 0 0 5px 0;
            font-size: 0.9rem;
            color: #64748b;
        }

        .service-price {
            font-weight: bold;
            color: #059669;
            font-size: 1rem;
        }

        .service-actions {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            background-color: #e2e8f0;
            color: #334155;
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .btn-edit:hover {
            background-color: #cbd5e1;
        }

        /* Estilo do Modal (Pop-up) */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.2rem;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: #64748b;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 0.9rem;
            box-sizing: border-box;
        }

        .form-group textarea {
            resize: vertical;
            height: 80px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-secondary {
            background-color: #e2e8f0;
            color: #334155;
            border: none;
            padding: 8px 14px;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-flex">
        <h1>Gerenciamento de Serviços</h1>
        <button class="btn" onclick="openAddModal()">+ Novo Serviço</button>
    </div>

    <!-- Div com scroll para os itens -->
    <div class="scroll-container">
        <?php if (empty($servicos)): ?>
            <p style="text-align: center; color: #64748b; padding: 20px;">Nenhum serviço cadastrado.</p>
            <?php var_dump($servicos); ?>
        <?php else: ?>
            <?php foreach ($servicos as $s): ?>
                <div class="service-card">
                    <div class="service-info">
                        <h3><?php echo htmlspecialchars($s['nome']); ?></h3>
                        <p><?php echo htmlspecialchars($s['descricao']); ?></p>
                        <span class="service-price">R$ <?php echo number_format($s['preco'], 2, ',', '.'); ?></span>
                    </div>
                    <div class="service-actions">
                        <button class="btn-edit" onclick='openEditModal(<?php echo json_encode($s); ?>)'>Editar</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Pop-up para Adicionar / Editar -->
<div class="modal" id="serviceModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Adicionar Novo Serviço</h2>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="serviceId">

            <div class="form-group">
                <label for="nome">Nome do Serviço</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" required></textarea>
            </div>

            <div class="form-group">
                <label for="preco">Preço (R$)</label>
                <input type="number" step="0.01" id="preco" name="preco" required>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn">Salvar</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('serviceModal');
    const modalTitle = document.getElementById('modalTitle');
    const formAction = document.getElementById('formAction');
    const serviceId = document.getElementById('serviceId');
    const inputNome = document.getElementById('nome');
    const inputDescricao = document.getElementById('descricao');
    const inputPreco = document.getElementById('preco');

    function openAddModal() {
        modalTitle.innerText = "Adicionar Novo Serviço";
        formAction.value = "add";
        serviceId.value = "";
        inputNome.value = "";
        inputDescricao.value = "";
        inputPreco.value = "";
        modal.style.display = 'flex';
    }

    function openEditModal(service) {
        modalTitle.innerText = "Editar Serviço";
        formAction.value = "edit";
        serviceId.value = service.id;
        inputNome.value = service.nome;
        inputDescricao.value = service.descricao;
        inputPreco.value = service.preco;
        modal.style.display = 'flex';
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    // Fecha o modal ao clicar fora dele
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>
