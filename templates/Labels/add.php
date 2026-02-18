<h1>Nouveau</h1>
<?= $this->Form->create($label) ?>
    <?= $this->Form->link('tag', ['label' => 'tag']) ?>
    <?= $this->Form->button('Enregistrer') ?>
<?= $this->Form->end() ?>