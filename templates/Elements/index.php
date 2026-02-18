<?php foreach ($elements as $element): ?>
    <p>
        - <?= $this->Html->link($element->content, ['action' => 'profil', $element->id]) ?>
    </p>
<?php endforeach; ?>