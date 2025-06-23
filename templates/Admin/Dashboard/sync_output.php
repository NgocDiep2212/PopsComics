<?php
/**
 * @var \App\View\AppView $this
 * @var string $output
 */
?>
<h2>Sync Command Output</h2>
<pre style="background-color: #f5f5f5; padding: 15px; border: 1px solid #ccc; border-radius: 5px; white-space: pre-wrap; word-wrap: break-word;">
    <?= h($output) ?>
</pre>
<?= $this->Html->link('Back to Dashboard', ['action' => 'index'], ['class' => 'button']) ?>
