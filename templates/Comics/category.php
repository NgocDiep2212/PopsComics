<div class="max-w-7xl mx-auto py-8 px-4">
    <h1 class="text-3xl font-extrabold text-orange-600 mb-8 text-center uppercase tracking-wide">
        <?php
        $catName = '';
        if (!empty($categories) && !empty($slug)) {
            foreach ($categories as $cat) {
                if ($cat['slug'] === $slug) {
                    $catName = $cat['name'];
                    break;
                }
            }
        }
        ?>
        Thể loại: <?= h($catName ?: $slug) ?>
    </h1>
    <!-- Filter thể loại -->
    <div class="flex flex-wrap gap-2 justify-center mb-8">
        <?php foreach ($categories as $cat): ?>
            <a href="/comics/category/<?= h($cat['slug']) ?>" class="px-4 py-2 rounded-full <?= $cat['slug'] === $slug ? 'bg-orange-500 text-white' : 'bg-orange-100 text-orange-700' ?> font-semibold shadow hover:bg-orange-200 transition text-sm">
                <?= h($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        <?php if (!empty($comics['items'])): foreach ($comics['items'] as $comic): ?>
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-200 overflow-hidden group flex flex-col border border-orange-100 hover:scale-105">
                <a href="/comics/view/<?= h($comic['slug']) ?>" class="block relative">
                    <img src="<?= isset($comic['thumbnail']) ? h($comic['thumbnail']) : (isset($comic['thumb_url']) ? h('https://img.otruyenapi.com/uploads/comics/' . $comic['thumb_url']) : '') ?>" alt="<?= h($comic['name']) ?>" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-200 rounded-t-2xl">
                </a>
                <div class="p-4 flex-1 flex flex-col">
                    <h2 class="text-base font-bold mb-1 truncate font-sans">
                        <a href="/comics/view/<?= h($comic['slug']) ?>" class="hover:text-orange-500 transition-colors">
                            <?= h($comic['name']) ?>
                        </a>
                    </h2>
                    <div class="text-xs text-gray-500 mb-2 truncate font-medium">Tác giả: <?= h(is_array($comic['author'] ?? null) ? implode(', ', $comic['author']) : ($comic['author'] ?? '')) ?></div>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div class="col-span-full text-center text-gray-400 py-8">Không có truyện nào.</div>
        <?php endif; ?>
    </div>
</div>
