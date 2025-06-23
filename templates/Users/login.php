<?php
$this->layout = 'login';
$this->assign('title', 'Login');
?>
<div class="login-container">
    <div class="login-form">
        <?= $this->Flash->render() ?>
        <h3>Welcome Back</h3>
        <?= $this->Form->create() ?>
        <fieldset>
            <legend><?= __('Please enter your username and password') ?></legend>
            <div class="input text">
                <label for="username">Username</label>
                <?= $this->Form->control('username', ['label' => false, 'required' => true]) ?>
            </div>
            <div class="input password">
                 <label for="password">Password</label>
                <?= $this->Form->control('password', ['label' => false, 'required' => true]) ?>
            </div>
        </fieldset>
        <?= $this->Form->button(__('Login'), ['class' => 'button']); ?>
        <?= $this->Form->end() ?>
    </div>
</div>
