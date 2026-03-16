<?php
session_start();
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM cursos WHERE id = ?");
$stmt->execute([$id]);
$curso = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$curso) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($curso['nome']) ?> - Tech Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <!-- Copie o navbar do index.php aqui ou crie um navbar.php -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Tech Academy</a>
            <!-- ... resto do navbar igual ao index.php ... -->
        </div>
    </nav>
</header>

<main class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Início</a></li>
            <li class="breadcrumb-item"><a href="index.php#cursos">Cursos</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($curso['nome']) ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-3"><?= htmlspecialchars($curso['nome']) ?></h1>

            <div class="d-flex flex-wrap gap-3 mb-4">
                <span class="badge bg-primary fs-6 p-2"><?= htmlspecialchars($curso['categoria']) ?></span>
                <span class="badge bg-success fs-6 p-2"><i class="bi bi-clock"></i> <?= htmlspecialchars($curso['duracao'] ?? '40 horas') ?></span>
                <span class="badge bg-info fs-6 p-2">R$ <?= number_format($curso['valor'], 2, ',', '.') ?></span>
            </div>

            <?php if (!empty($curso['video_url'])): ?>
            <div class="ratio ratio-16x9 mb-4">
                <iframe src="<?= htmlspecialchars(str_replace('watch?v=', 'embed/', $curso['video_url'])) ?>" title="Vídeo do curso" allowfullscreen></iframe>
            </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Descrição do curso</h2>
                    <p class="lead"><?= nl2br(htmlspecialchars($curso['descricao'] ?? 'Em breve.')) ?></p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">O que você vai aprender</h2>
                    <ul class="list-group list-group-flush">
                        <?php
                        $itens = explode("\n", trim($curso['conteudo'] ?? ''));
                        foreach ($itens as $item):
                            $item = trim($item);
                            if ($item):
                        ?>
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i><?= htmlspecialchars($item) ?></li>
                        <?php endif; endforeach; ?>
                    </ul>
                </div>
            </div>

            <?php if (!empty($curso['pre_requisitos'])): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Pré-requisitos</h2>
                    <p><?= nl2br(htmlspecialchars($curso['pre_requisitos'])) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($curso['publico_alvo'])): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Público-alvo</h2>
                    <p><?= nl2br(htmlspecialchars($curso['publico_alvo'])) ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow sticky-top" style="top: 80px;">
                <div class="card-body text-center">
                    <h3 class="h5 mb-4">Investimento</h3>
                    <h2 class="text-primary fw-bold mb-3">R$ <?= number_format($curso['valor'], 2, ',', '.') ?></h2>
                    <button class="btn btn-success btn-lg w-100 mb-3 btn-matricular"
                            data-id="<?= $curso['id'] ?>"
                            data-nome="<?= htmlspecialchars($curso['nome']) ?>"
                            data-preco="<?= $curso['valor'] ?>">
                        Quero me matricular
                    </button>
                    <p class="text-muted small">
                        Acesso imediato<br>
                        Certificado incluso<br>
                        Suporte incluso
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="bg-dark text-white py-4 text-center">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> Tech Academy - Todos os direitos reservados</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tooltipList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')].map(el => new bootstrap.Tooltip(el, {html: true, sanitize: false}));
});
</script>

</body>
</html>