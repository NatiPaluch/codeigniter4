<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<h2><?= esc($titulo) ?></h2>

<form action="<?= $action ?>" method="POST">
    <div class="mb-3">
        <label for="nome" class="form-label">Nome do Bona:</label>
        <input type="text" class="form-control" id="nome" name="nome" required>
    </div>
    
    <div class="mb-3">
        <label for="curso" class="form-label">Curso do Bona:</label>
        <select class="form-select" id="curso" name="curso" required>
            <option value="">Selecione...</option>
            <option value="Engenharia">Engenharia</option>
            <option value="Software">Software</option>
            <option value="Computaria">Computaria</option>
            <option value="Programa">Programa</option>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Salvar Bona</button>
    <a href="/alunos" class="btn btn-secondary">Cancelar Bona</a>
</form>

<div class="mt-4">
    <h5>Controller usado aqui:</h5>
    <pre class="code-block">
public function salvar()
{
    $nome = $this->request->getPost('nome');
    $curso = $this->request->getPost('curso');
    
    // Simulação de salvar
    return redirect()->to('/alunos')
        ->with('success', "Aluno salvo!");
}
    </pre>
</div>
<?= $this->endSection() ?>