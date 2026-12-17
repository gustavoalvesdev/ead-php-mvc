<div class="cursoinfo">
    <img src="<?= BASE_URL ?>assets/cursos/<?= $curso->getImagem() ?>" height="60">

    <h3><?= $curso->getNome() ?></h3>

    <p><?= $curso->getDescricao() ?></p>
</div>
<!-- cursoinfo -->
<div class="curso_left">
    <?php foreach($modulos as $modulo): ?>
        <div class="modulo">
            <?php echo $modulo['nome']; ?>
        </div>
        <!-- modulo -->
        <?php foreach($modulo['aulas'] as $aula): ?>
        <a href="<?php echo BASE_URL; ?>cursos/aula/<?php echo $aula['id']; ?>">
        <div class="aula">
            <?php echo $aula['nome']; ?>
        </div>
        <!-- aula -->
        </a>
        <?php endforeach; ?>
    <?php endforeach; ?>
</div>
<!-- curso_left -->
<div class="curso_right">

</div>
<!-- curso_right -->