<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Sistema de Estudos para Concursos'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }
        .card {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: none;
            border-radius: 12px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
        .stat-card.success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .stat-card.warning {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        .stat-card.info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
        }
        .materia-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            color: white;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .progress-ring {
            transform: rotate(-90deg);
        }
        .btn-custom {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white">
                            <i class="fas fa-graduation-cap"></i>
                            EStudy
                        </h4>
                        <small class="text-light opacity-75">Sistema de Estudos</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? 'dashboard') === 'dashboard' ? 'active' : ''; ?>" 
                               href="?page=dashboard">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'editais' ? 'active' : ''; ?>" 
                               href="?page=editais">
                                <i class="fas fa-file-contract me-2"></i>
                                Editais
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'cronogramas' ? 'active' : ''; ?>" 
                               href="?page=cronogramas">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Cronogramas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'sessoes' ? 'active' : ''; ?>" 
                               href="?page=sessoes">
                                <i class="fas fa-clock me-2"></i>
                                Sessões de Estudo
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'avaliacoes' ? 'active' : ''; ?>" 
                               href="?page=avaliacoes">
                                <i class="fas fa-chart-line me-2"></i>
                                Avaliações
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'materias' ? 'active' : ''; ?>" 
                               href="?page=materias">
                                <i class="fas fa-book me-2"></i>
                                Matérias
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'relatorios' ? 'active' : ''; ?>" 
                               href="?page=relatorios">
                                <i class="fas fa-chart-bar me-2"></i>
                                Relatórios
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="pt-3 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
                    <h1 class="h2"><?php echo $title ?? 'Sistema de Estudos para Concursos'; ?></h1>
                    <div class="text-muted">
                        <i class="fas fa-calendar-day me-1"></i>
                        <?php echo date('d/m/Y'); ?>
                    </div>
                </div>

                <!-- Alerts -->
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Page Content -->
                <?php echo $content ?? ''; ?>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Função para criar gráfico de progresso circular
        function createProgressRing(elementId, progress, color = '#007bff') {
            const element = document.getElementById(elementId);
            if (!element) return;
            
            const radius = 45;
            const circumference = 2 * Math.PI * radius;
            const offset = circumference - (progress / 100) * circumference;
            
            element.innerHTML = `
                <svg width="100" height="100" class="progress-ring">
                    <circle cx="50" cy="50" r="${radius}" stroke="#e9ecef" stroke-width="8" fill="transparent"/>
                    <circle cx="50" cy="50" r="${radius}" stroke="${color}" stroke-width="8" fill="transparent"
                            stroke-dasharray="${circumference}" stroke-dashoffset="${offset}"
                            style="transition: stroke-dashoffset 0.35s"/>
                </svg>
                <div class="position-absolute top-50 start-50 translate-middle">
                    <div class="text-center">
                        <div class="h4 mb-0">${Math.round(progress)}%</div>
                    </div>
                </div>
            `;
        }
        
        // Inicializar gráficos quando a página carregar
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar gráficos de progresso se existirem
            const progressElements = document.querySelectorAll('[data-progress]');
            progressElements.forEach(element => {
                const progress = element.dataset.progress;
                const color = element.dataset.color || '#007bff';
                createProgressRing(element.id, progress, color);
            });
        });
    </script>
</body>
</html>