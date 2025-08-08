<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verticalizador de Editais</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="?p=home">Verticalizador</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= ($_GET['p'] ?? 'home') === 'home' ? 'active' : '' ?>" href="?p=home">Início</a></li>
                <li class="nav-item"><a class="nav-link <?= ($_GET['p'] ?? '') === 'editais' ? 'active' : '' ?>" href="?p=editais">Editais</a></li>
                <li class="nav-item"><a class="nav-link <?= ($_GET['p'] ?? '') === 'conteudos' ? 'active' : '' ?>" href="?p=conteudos&action=index&edital_id=1">Conteúdos</a></li>
                <li class="nav-item"><a class="nav-link <?= ($_GET['p'] ?? '') === 'sobre' ? 'active' : '' ?>" href="?p=sobre">Sobre</a></li>
            </ul>
        </div>
    </div>
</nav>


    <!-- Conteúdo principal -->
    <main class="container py-4">
        <?php include $viewPath; ?>
    </main>

    <!-- Rodapé -->
    <footer class="bg-light text-center py-3 border-top mt-5">
        <small>&copy; <?= date('Y') ?> Verticalizador de Editais</small>
    </footer>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
