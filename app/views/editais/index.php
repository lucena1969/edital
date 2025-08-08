<h2>Editais Cadastrados</h2>
<a href="?p=editais&action=create" class="btn btn-success mb-3">Novo Edital</a>
<table class="table table-bordered">
    <thead>
        <tr><th>ID</th><th>Título</th><th>Ações</th></tr>
    </thead>
    <tbody>
        <?php foreach ($editais as $edital): ?>
            <tr>
                <td><?= $edital['id'] ?></td>
                <td><?= htmlspecialchars($edital['titulo']) ?></td>
                <td>
                <a href="?p=conteudos&action=index&edital_id=<?= $edital['id'] ?>" class="btn btn-sm btn-info">Ver Conteúdos</a>
                <a href="?p=editais&action=edit&id=<?= $edital['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                <a href="?p=editais&action=delete&id=<?= $edital['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
