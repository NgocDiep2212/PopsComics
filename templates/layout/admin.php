<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        Admin:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake', 'app']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="admin-body">
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="<?= $this->Url->build('/admin') ?>">Pops Comics</a>
        </div>
        <nav class="sidebar-nav">
            <?= $this->Html->link('Dashboard', '/admin', ['class' => $this->request->getParam('action') === 'index' ? 'active' : '']) ?>
            <p><strong>Sync Tools</strong></p>
            <?= $this->Form->postLink(
                'Sync Comics',
                ['controller' => 'Dashboard', 'action' => 'syncComics'],
                ['confirm' => 'Are you sure you want to sync comics? This will process up to 10 items per type.']
            ) ?>
            <?= $this->Form->postLink(
                'Sync Categories',
                ['controller' => 'Dashboard', 'action' => 'syncCategories'],
                ['confirm' => 'Are you sure you want to sync categories? This will process up to 10 items.']
            ) ?>
        </nav>
        <div class="sidebar-footer">
             <?= $this->Form->postLink('Logout', ['prefix' => false, 'controller' => 'Users', 'action' => 'logout']) ?>
        </div>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <!-- Can add user info or other links here -->
        </div>
        <div class="message-container">
             <?= $this->Flash->render() ?>
        </div>
        <main class="main">
            <div class="container">
                <?= $this->fetch('content') ?>
            </div>
        </main>
    </div>
</body>
</html>
