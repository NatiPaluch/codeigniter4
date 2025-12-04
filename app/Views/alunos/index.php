<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<h2><?= esc($titulo) ?></h2>

<a href="/alunos/novo" class="btn btn-success mb-3">+ Novo Aluno</a>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Curso</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($alunos as $aluno): ?>
        <tr>
            <td><?= $aluno['id'] ?></td>
            <td><?= esc($aluno['nome']) ?></td>
            <td><?= esc($aluno['curso']) ?></td>
            <td>
                <a href="/api/aluno/<?= $aluno['id'] ?>" class="btn btn-sm btn-info" target="_blank">API</a>
                <a href="/saudacao/<?= urlencode($aluno['nome']) ?>" class="btn btn-sm btn-warning">Saudar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h4 class="mt-5">Estrutura Criada:</h4>
<pre class="code-block">
app/Controllers/Alunos.php
app/Views/alunos/index.php
app/Config/Routes.php
</pre>
<?= $this->endSection() ?>