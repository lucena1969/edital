<h2>Novo Edital</h2>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <div class="mb-3">
        <label for="titulo" class="form-label">Título do Edital</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="4" required></textarea>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="?p=editais" class="btn btn-secondary">Cancelar</a>
</form>
