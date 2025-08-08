<h2>Editar Edital</h2>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <div class="mb-3">
        <label for="titulo">Título</label>
        <input type="text" class="form-control" name="titulo" value="<?= htmlspecialchars($edital['titulo']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="descricao">Descrição</label>
        <textarea class="form-control" name="descricao" rows="4" required><?= htmlspecialchars($edital['descricao']) ?></textarea>
    </div>
    <button class="btn btn-primary">Atualizar</button>
    <a href="?p=editais" class="btn btn-secondary">Cancelar</a>
</form>
