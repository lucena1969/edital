<h2>Conteúdos do Edital #<?= htmlspecialchars($_GET['edital_id']) ?></h2>
<a href="?p=conteudos&action=create&edital_id=<?= $_GET['edital_id'] ?>" class="btn btn-success mb-3">Adicionar Conteúdo</a>

<div class="accordion" id="accordionTree">
<?php
$lastDisc = '';
$lastAssunto = '';
$i = 0;
foreach ($conteudos as $item):
    if ($item['disciplina'] !== $lastDisc):
        if ($i > 0) echo '</div></div>';
        $i++;
?>
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading<?= $i ?>">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>">
                <?= htmlspecialchars($item['disciplina']) ?>
            </button>
        </h2>
        <div id="collapse<?= $i ?>" class="accordion-collapse collapse show">
            <div class="accordion-body">
<?php
    endif;
    echo "<strong>" . htmlspecialchars($item['assunto']) . ":</strong> " . htmlspecialchars($item['subassunto']) . "<br>";
    $lastDisc = $item['disciplina'];
endforeach;
if ($i > 0) echo '</div></div>';
?>
</div>
