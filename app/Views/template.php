<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'CodeIgniter 4') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 20px; background-color: #f8f9fa; }
        .navbar { margin-bottom: 30px; }
        .card { margin-bottom: 20px; }
        .code-block { background: #f4f4f4; padding: 10px; border-radius: 5px; font-family: monospace; }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded">
            <div class="container-fluid">
                <a class="navbar-brand" href="/">🏫 CodeIgniter 4 Demo</a>
                <div class="navbar-nav">
                    <a class="nav-link" href="/">Home</a>
                    <a class="nav-link" href="/sobre">Sobre</a>
                    <a class="nav-link" href="/alunos">Alunos</a>
                    <a class="nav-link" href="/api/alunos">API Alunos</a>
                </div>
            </div>
        </nav>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
        
        <footer class="mt-4 text-center text-muted">
            <p>Demonstração para apresentação de CodeIgniter 4</p>
            <div class="code-block">
                // Rota: <?= current_url() ?><br>
                // Controller: <?= service('router')->controllerName() ?? 'Home' ?><br>
                // Method: <?= service('router')->methodName() ?? 'index' ?>
            </div>
        </footer>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>