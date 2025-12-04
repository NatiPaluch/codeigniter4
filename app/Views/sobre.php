<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<h2><?= esc($titulo) ?></h2>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5>Vantagens do CodeIgniter 4</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <?php foreach($vantagens as $vantagem): ?>
                    <li class="list-group-item">✅ <?= esc($vantagem) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5>Comparativo com Laravel</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>CodeIgniter 4</th>
                        <th>Laravel</th>
                    </tr>
                    <tr>
                        <td>Mais leve</td>
                        <td>Mais completo</td>
                    </tr>
                    <tr>
                        <td>Aprendizado rápido</td>
                        <td>Curva mais íngreme</td>
                    </tr>
                    <tr>
                        <td>Menos "mágico"</td>
                        <td>Muita "mágica"</td>
                    </tr>
                    <tr>
                        <td>Ideal para APIs</td>
                        <td>Full-stack completo</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>