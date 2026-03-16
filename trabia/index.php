<?php 
session_start(); 
require_once 'config.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Academy - Cursos Online de Tecnologia</title>
    <meta name="description" content="Cursos online de programação, design, marketing digital e mais. Aprenda com qualidade e receba certificado.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top" aria-label="Navegação principal">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Tech Academy</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#cursos">Cursos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Sobre</a></li>
                    <?php if (isset($_SESSION['logado']) && $_SESSION['logado'] === true): ?>
                        <li class="nav-item ms-lg-3">
                            <span class="text-white me-3">Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light px-3" href="logout.php">Sair</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-primary px-3" href="login.php">Entrar</a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-outline-light px-3" href="registro.php">Registrar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>
    <section class="bg-primary text-white py-5 text-center" aria-labelledby="hero-title">
        <div class="container">
            <h1 id="hero-title" class="visually-hidden">Bem-vindo à Tech Academy</h1>
            <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" aria-label="Carrossel de destaques">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="./images/imagens-Carrosel/linguagens-de-programacao-1.jpg" class="d-block w-100" alt="Estudantes aprendendo linguagens de programação">
                        <div class="carousel-caption d-none d-md-block">
                            <h2>Curso de Programação</h2>
                            <p>Aprenda as linguagens mais demandadas do mercado.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="./images/imagens-Carrosel/curso-dessign.png" class="d-block w-100" alt="Interface de design gráfico e UX/UI">
                        <div class="carousel-caption d-none d-md-block">
                            <h2>Curso de Design</h2>
                            <p>Domine ferramentas de design gráfico e UX/UI.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="./images/imagens-Carrosel/Marketing-digital.webp" class="d-block w-100" alt="Estratégias de marketing digital">
                        <div class="carousel-caption d-none d-md-block">
                            <h2>Curso de Marketing Digital</h2>
                            <p>Aprenda estratégias comprovadas para crescer online.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Anterior">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Próximo">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Próximo</span>
                </button>
            </div>
            <a href="#cursos" class="btn btn-light btn-lg mt-4">Ver todos os cursos</a>
        </div>
    </section>

    <section id="cursos" class="py-5" aria-labelledby="cursos-title">
        <div class="container">
            <h2 id="cursos-title" class="text-center mb-4">Nossos Cursos</h2>

            <!-- Busca -->
            <div class="row justify-content-center mb-4">
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="search" id="buscaCurso" class="form-control border-start-0" placeholder="Pesquisar por nome do curso..." aria-label="Pesquisar cursos">
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="text-center mb-5">
                <div class="btn-group flex-wrap justify-content-center" role="group" aria-label="Filtros por categoria">
                    <button type="button" class="btn btn-outline-primary active filtro-categoria" data-categoria="todos">Todos</button>
                    <?php
                    $stmt_cats = $pdo->query("SELECT DISTINCT categoria FROM cursos ORDER BY categoria");
                    while ($cat = $stmt_cats->fetch(PDO::FETCH_ASSOC)):
                        $categoria = htmlspecialchars($cat['categoria']);
                    ?>
                        <button type="button" class="btn btn-outline-primary filtro-categoria" data-categoria="<?= $categoria ?>"><?= $categoria ?></button>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Cards de cursos -->
            <div class="row g-4" id="lista-cursos">
                <?php
                $stmt = $pdo->query("SELECT * FROM cursos ORDER BY nome");
                while ($curso = $stmt->fetch(PDO::FETCH_ASSOC)):
                    $cat = htmlspecialchars($curso['categoria']);
                ?>
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3 curso-item" data-categoria="<?= $cat ?>">
                    <a href="curso.php?id=<?= $curso['id'] ?>" class="text-decoration-none text-dark">
                        <div class="card h-100 shadow-sm curso-card hover-shadow"
                             data-bs-toggle="tooltip"
                             data-bs-placement="top"
                             data-bs-html="true"
                             data-bs-title='
                                 <strong>Duração:</strong> <?= htmlspecialchars($curso['duracao'] ?? '40 horas') ?><br>
                                 <strong>Como funciona:</strong> Aulas gravadas + projetos práticos + certificado.<br>
                                 <small>Clique para ver detalhes completos</small>
                             '>
                            <img src="images/<?= htmlspecialchars($curso['imagem_url']) ?>" class="card-img-top img-fluid" alt="Curso <?= htmlspecialchars($curso['nome']) ?>" loading="lazy">
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-<?= $curso['categoria'] === 'Programação' ? 'success' : ($curso['categoria'] === 'Design' ? 'info' : 'warning') ?> mb-2">
                                    <?= $cat ?>
                                </span>
                                <h3 class="card-title fs-5"><?= htmlspecialchars($curso['nome']) ?></h3>
                                <p class="text-muted small mb-3">⏰ <?= htmlspecialchars($curso['horario'] ?? '40 horas') ?></p>
                                <div class="mt-auto">
                                    <p class="text-primary fw-bold fs-4 mb-3">R$ <?= number_format($curso['valor'], 2, ',', '.') ?></p>
                                    <button class="btn btn-primary w-100" type="button" aria-label="Ver detalhes do curso">Ver detalhes →</button>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</main>

<!-- Modal matrícula -->
<div class="modal fade" id="modalMatricula" tabindex="-1" aria-labelledby="modalMatriculaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMatriculaLabel">Matricular em <span id="cursoNome"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formMatricula">
                    <input type="hidden" id="cursoId">
                    <div class="mb-3">
                        <label for="nomeAluno" class="form-label">Nome completo</label>
                        <input type="text" class="form-control" id="nomeAluno" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailAluno" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="emailAluno" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefoneAluno" class="form-label">Telefone (opcional)</label>
                        <input type="tel" class="form-control" id="telefoneAluno">
                    </div>
                    <p class="text-end fw-bold">Valor: R$ <span id="modalPreco"></span></p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnConfirmar">Confirmar matrícula</button>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white py-4 text-center">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> Tech Academy - Todos os direitos reservados</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Tooltips
    const tooltipList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')].map(el => new bootstrap.Tooltip(el, {html: true, sanitize: false}));

    // Filtros + busca
    const botoes = document.querySelectorAll('.filtro-categoria');
    const busca = document.getElementById('buscaCurso');
    const cursos = document.querySelectorAll('.curso-item');

    function filtrar() {
        const catAtiva = document.querySelector('.filtro-categoria.active')?.dataset.categoria || 'todos';
        const termo = busca.value.trim().toLowerCase();

        cursos.forEach(c => {
            const cat = c.dataset.categoria;
            const nome = c.querySelector('.card-title')?.textContent.toLowerCase() || '';
            c.style.display = (catAtiva === 'todos' || cat === catAtiva) && (!termo || nome.includes(termo)) ? '' : 'none';
        });
    }

    botoes.forEach(b => b.addEventListener('click', () => {
        botoes.forEach(bb => bb.classList.remove('active'));
        b.classList.add('active');
        filtrar();
    }));

    busca.addEventListener('input', filtrar);
    filtrar();
});
</script>

</body>
</html>