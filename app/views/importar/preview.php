<h2>Pré-visualização do Edital (PDF → Texto)</h2>

<p><strong>Edital:</strong> #<?= htmlspecialchars($_GET['edital_id']) ?></p>
<p><strong>Arquivo:</strong> <?= htmlspecialchars($_GET['arquivo']) ?></p>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <div class="mb-3">
        <label class="form-label">Conteúdo extraído</label>
        <textarea name="conteudo" class="form-control" rows="22"><?= htmlspecialchars($textoExtraido ?? '') ?></textarea>
        <div class="form-text">Revise/ajuste antes de salvar. (Você poderá parsear em disciplinas/assuntos na próxima etapa.)</div>
    </div>

    <div class="d-flex gap-2">
        <a href="?p=importar" class="btn btn-secondary">Voltar</a>
        <button type="submit" class="btn btn-primary">Salvar texto bruto</button>
        <a class="btn btn-outline-info"
           href="?p=conteudos&action=index&edital_id=<?= htmlspecialchars($_GET['edital_id']) ?>">Ir para Conteúdos</a>
    </div>
</form>
