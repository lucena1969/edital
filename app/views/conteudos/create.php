<h2>Adicionar Conteúdo</h2>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <div class="mb-3">
        <label>Disciplina</label>
        <input type="text" class="form-control" name="disciplina" required>
    </div>

    <div class="mb-3">
        <label>Assunto</label>
        <input type="text" class="form-control" name="assunto" required>
    </div>

    <div class="mb-3">
        <label>Subassunto</label>
        <textarea class="form-control" name="subassunto" rows="3" required></textarea>
    </div>

    <button class="btn btn-success">Salvar</button>
    <a href="?p=conteudos&action=index&edital_id=<?= $_GET['edital_id'] ?>" class="btn btn-secondary">Voltar</a>
</form>
    