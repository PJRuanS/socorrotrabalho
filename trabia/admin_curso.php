<?php
session_start();
require_once 'config.php';

// Proteção básica (depois você melhora com login real)
if (!isset($_SESSION['logado']) || !$_SESSION['logado']) {
    header("Location: login.php");
    exit;
}

$erro = '';
$sucesso = '';
$curso = null;
$editar = isset($_GET['editar']) ? (int)$_GET['editar'] : 0;

if ($editar > 0) {
    $stmt = $pdo->prepare("SELECT * FROM cursos WHERE id = ?");
    $stmt->execute([$editar]);
    $curso = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$curso) $erro = "Curso não encontrado.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $horario       = trim($_POST['horario'] ?? '');
    $valor         = str_replace(',', '.', trim($_POST['valor'] ?? '0'));
    $imagem_url    = trim($_POST['imagem_url'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $duracao       = trim($_POST['duracao'] ?? '40 horas');
    $conteudo      = trim($_POST['conteudo'] ?? '');
    $pre_requisitos = trim($_POST['pre_requisitos'] ?? '');
    $publico_alvo  = trim($_POST['publico_alvo'] ?? '');

    if (empty($nome) || empty($categoria) || empty($valor)) {
        $erro = "Preencha os campos obrigatórios.";
    } else {
        try {
            if ($editar > 0) {
                // Atualizar
                $stmt = $pdo->prepare("
                    UPDATE cursos SET 
                        nome = ?, categoria = ?, horario = ?, valor = ?, imagem_url = ?,
                        descricao = ?, duracao = ?, conteudo = ?, pre_requisitos = ?, publico_alvo = ?
                    WHERE id = ?
                ");
                $stmt->execute([$nome, $categoria, $horario, $valor, $imagem_url, $descricao, $duracao, $conteudo, $pre_requisitos, $publico_alvo, $editar]);
                $sucesso = "Curso atualizado com sucesso!";
            } else {
                // Inserir novo
                $stmt = $pdo->prepare("
                    INSERT INTO cursos 
                    (nome, categoria, horario, valor, imagem_url, descricao, duracao, conteudo, pre_requisitos, publico_alvo)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$nome, $categoria, $horario, $valor, $imagem_url, $descricao, $duracao, $conteudo, $pre_requisitos, $publico_alvo]);
                $sucesso = "Curso cadastrado com sucesso! ID: " . $pdo->lastInsertId();
            }
        } catch (Exception $e) {
            $erro = "Erro ao salvar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $editar ? 'Editar' : 'Cadastrar' ?> Curso - Tech Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><?= $editar ? 'Editar Curso' : 'Cadastrar Novo Curso' ?></h3>
                </div>
                <div class="card-body">

                    <?php if ($erro): ?>
                        <div class="alert alert-danger"><?= $erro ?></div>
                    <?php endif; ?>
                    <?php if ($sucesso): ?>
                        <div class="alert alert-success"><?= $sucesso ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nome do curso *</label>
                            <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($curso['nome'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Categoria *</label>
                            <select name="categoria" class="form-select" required>
                                <option value="">Selecione...</option>
                                <option value="Programação" <?= ($curso['categoria'] ?? '') === 'Programação' ? 'selected' : '' ?>>Programação</option>
                                <option value="Design" <?= ($curso['categoria'] ?? '') === 'Design' ? 'selected' : '' ?>>Design</option>
                                <option value="Marketing Digital" <?= ($curso['categoria'] ?? '') === 'Marketing Digital' ? 'selected' : '' ?>>Marketing Digital</option>
                                <!-- adicione mais categorias aqui -->
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Horário / Carga horária</label>
                            <input type="text" name="horario" class="form-control" value="<?= htmlspecialchars($curso['horario'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Valor (R$) *</label>
                            <input type="text" name="valor" class="form-control" value="<?= htmlspecialchars($curso['valor'] ?? '') ?>" required placeholder="Ex: 497.90">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL da imagem de capa</label>
                            <input type="url" name="imagem_url" class="form-control" value="<?= htmlspecialchars($curso['imagem_url'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descrição completa do curso</label>
                            <textarea name="descricao" class="form-control" rows="6"><?= htmlspecialchars($curso['descricao'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duração (ex: 120 horas)</label>
                            <input type="text" name="duracao" class="form-control" value="<?= htmlspecialchars($curso['duracao'] ?? '40 horas') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Conteúdo / Módulos (um por linha)</label>
                            <textarea name="conteudo" class="form-control" rows="8"><?= htmlspecialchars($curso['conteudo'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pré-requisitos</label>
                            <textarea name="pre_requisitos" class="form-control" rows="4"><?= htmlspecialchars($curso['pre_requisitos'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Público-alvo</label>
                            <textarea name="publico_alvo" class="form-control" rows="4"><?= htmlspecialchars($curso['publico_alvo'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <?= $editar ? 'Atualizar Curso' : 'Cadastrar Curso' ?>
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-4 text-center">
                <a href="index.php" class="btn btn-secondary">Voltar para a lista de cursos</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>