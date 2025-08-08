<h2>Importar Edital em PDF</h2>

<form method="POST" enctype="multipart/form-data" action="?p=importar&action=upload">
    <div class="mb-3">
        <label for="edital_id" class="form-label">Selecione o Edital</label>
        <select name="edital_id" class="form-select" required>
            <option value="">-- Escolha --</option>
            <?php foreach ($editais as $edital): ?>
                <option value="<?= $edital['id'] ?>"><?= htmlspecialchars($edital['titulo']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="arquivo" class="form-label">Arquivo PDF</label>
        <input type="file" name="arquivo" class="form-control" accept="application/pdf" required>
    </div>

    <button type="submit" class="btn btn-primary">Enviar e Processar</button>
</form>
