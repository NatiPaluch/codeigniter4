<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="text-center">
    <h1>HELLLOOOO HIIIIIII, <?= $nome ?>! </h1>
    <p class="lead">Seja bem-vindo à demonstração do CodeIgniter 4</p>
    
    <div class="alert alert-success mt-4">
        <h4> Funcionalidades aqui <3</h4>
        <ul class="list-unstyled">
            <li>✓ Roteamento dinâmico com parâmetros</li>
            <li>✓ Sistema de views com template</li>
            <li>✓ Passagem de dados do Controller para View</li>
            <li>✓ Bootstrap 5 integrado</li>
        </ul>
    </div>
    
    <p class="text-muted">Hora atual do servidor: <?= $hora ?></p>
    
    <a href="/alunos" class="btn btn-primary">Ver Lista de Alunos</a>
    <a href="/" class="btn btn-secondary">Voltar ao Início</a>
</div>
<?= $this->endSection() ?>