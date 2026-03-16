<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curso_id = $_POST['curso_id'] ?? '';
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($curso_id) || empty($nome) || empty($email)) {
        echo "❌ Campos obrigatórios não preenchidos.";
        exit;
    }

    $mensagem = "Interesse no curso ID $curso_id - Telefone: $telefone";

    try {
        $stmt = $pdo->prepare("INSERT INTO interesses (nome, email, mensagem) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $mensagem]);
        echo "✅ Matrícula registrada com sucesso! Entraremos em contato em breve.";
    } catch (Exception $e) {
        echo "❌ Erro ao salvar. Tente novamente.";
    }
} else {
    echo "❌ Método inválido.";
}
?>