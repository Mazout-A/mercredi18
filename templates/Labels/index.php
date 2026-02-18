<h1>Labls</h1>
<?= $this->Html->link('Nouveau tag', ['action' => 'add']) ?>


    <?php foreach ($labels as $label): ?>
    <p>
        <?= $this->Html->link($label->tag, ['action' => 'view', $label->id]) ?>
    </p>
    <?php endforeach; ?>
