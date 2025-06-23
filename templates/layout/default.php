<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'My Comics';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <!-- Chỉ sử dụng Tailwind CSS, loại bỏ các CSS cũ để tránh xung đột -->
    <link rel="stylesheet" href="/css/tailwind-output.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="bg-gradient-to-b from-orange-50 to-white min-h-screen font-sans">
    <!-- Navigation Bar -->
    <nav class="w-full bg-white shadow sticky top-0 z-30">
        <div class="container mx-auto flex items-center justify-between py-3 px-4">
            <div class="flex items-center gap-2">
                <span class="font-bold text-orange-500 text-xl tracking-wide ml-2">POPS Comics</span>
            </div>
            <ul class="hidden md:flex gap-6 font-semibold text-gray-700 text-base items-center">
                <li><a href="/" class="hover:text-orange-500 transition">Trang chủ</a></li>
                <li class="relative group">
                    <button type="button" class="hover:text-orange-500 transition flex items-center gap-1 focus:outline-none">Thể loại <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                    <ul class="absolute left-0 top-full mt-2 w-48 bg-white rounded shadow-lg z-40 invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 transition-all duration-150">
                        <?php if (!empty($categories)): foreach (array_slice($categories, 0, 12) as $cat): ?>
                            <li><a href="comics/category/<?= h($cat['slug']) ?>" class="block px-4 py-2 hover:bg-orange-50 text-gray-700 hover:text-orange-600 transition"> <?= h($cat['name']) ?> </a></li>
                        <?php endforeach; endif; ?>
                        <li><a href="/comics/category/action" class="block px-4 py-2 text-orange-500 font-bold hover:bg-orange-50">Xem tất cả</a></li>
                    </ul>
                </li>
                <li class="relative group">
                    <button type="button" class="hover:text-orange-500 transition flex items-center gap-1 focus:outline-none">Type <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                    <ul class="absolute left-0 top-full mt-2 w-48 bg-white rounded shadow-lg z-40 invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 transition-all duration-150">
                        <?php if (!empty($types)): foreach ($types as $key => $label): ?>
                            <li><a href="/comics/list/<?= h($key) ?>" class="block px-4 py-2 hover:bg-orange-50 text-gray-700 hover:text-orange-600 transition"> <?= h($label) ?> </a></li>
                        <?php endforeach; endif; ?>
                    </ul>
                </li>
                <li><a href="comics/list/truyen-moi" class="hover:text-orange-500 transition">Truyện mới</a></li>
            </ul>
            <div class="flex gap-2 items-center">
                <?php
                $identity = $this->request->getAttribute('identity');
                if ($identity) {
                    $username = $identity->username;
                ?>
                    <span class="font-semibold text-gray-700">Hi, <?= h($username) ?></span>
                    <?= $this->Html->link('Đăng xuất', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'px-4 py-1 rounded-full bg-orange-500 text-white font-semibold hover:bg-orange-600 transition text-sm', 'escape' => false]) ?>
                <?php } else { ?>
                    <?= $this->Html->link('Đăng nhập', ['controller' => 'Users', 'action' => 'login'], ['class' => 'px-4 py-1 rounded-full border border-orange-500 text-orange-500 font-semibold hover:bg-orange-50 transition text-sm', 'escape' => false]) ?>
                    <?= $this->Html->link('Đăng ký', ['controller' => 'Users', 'action' => 'register'], ['class' => 'px-4 py-1 rounded-full bg-orange-500 text-white font-semibold hover:bg-orange-600 transition text-sm', 'escape' => false]) ?>
                <?php } ?>
            </div>
        </div>
    </nav>
    <main class="main min-h-screen">
        <div class="container mx-auto px-4">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer class="mt-10 text-center text-xs text-gray-400 py-4">
        © <?= date('Y') ?> POPS Comics. All rights reserved.
    </footer>
    <?= $this->fetch('script') ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
    $(function() {
        // Slick banner
        if ($('.slider-banner').length) {
            $('.slider-banner').slick({
                dots: true,
                infinite: true,
                speed: 500,
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3500,
                arrows: true,
                adaptiveHeight: true,
            });
        }
    });
    </script>
</body>
</html>
