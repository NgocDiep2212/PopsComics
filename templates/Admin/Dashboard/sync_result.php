<?php
/**
 * @var \App\View\AppView $this
 * @var string $output
 */
?>
<h1>Synchronization Result</h1>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Command Output</h5>
    </div>
    <div class="card-body bg-light">
        <pre class="pre-scrollable"><?= $this->Text->autoParagraph(h($output)) ?></pre>
    </div>
</div>

<div class="mt-4">
    <?= $this->Html->link('Back to Dashboard', ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
</div>

<style>
.pre-scrollable {
    max-height: 400px;
    overflow-y: auto;
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
    border: 1px solid #dee2e6;
}
</style>
