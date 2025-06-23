<!-- Banner Slider Full Width (ảnh truyện làm background, caption nổi phía trên, overlay mờ) -->
<div class="w-full bg-gradient-to-r from-orange-100 via-orange-200 to-orange-300 py-6 mb-8">
    <div class="max-w-4xl mx-auto relative">
        <div class="slider-banner">
            <?php foreach (array_slice($comics['truyen-moi']['items'], 0, 5) as $comic): ?>
                <?php $img = isset($comic['thumbnail']) ? h($comic['thumbnail']) : (isset($comic['thumb_url']) ? h('https://img.otruyenapi.com/uploads/comics/' . $comic['thumb_url']) : ''); ?>
                <div class="relative flex items-center justify-center min-h-[220px] md:min-h-[320px] rounded-2xl overflow-hidden shadow-lg" style="background: url('<?= $img ?>') center center / cover no-repeat;">
                    <div class="absolute inset-0 bg-black/50"></div>
                    <div class="relative z-10 w-full flex flex-col items-center justify-center py-8 px-4">
                        <h3 class="text-xl md:text-2xl font-extrabold text-white mb-1 truncate text-center drop-shadow-lg"><?= h($comic['name']) ?></h3>
                        <div class="text-orange-100 text-xs mb-1 truncate text-center">Tác giả: <?= h(is_array($comic['author'] ?? null) ? implode(', ', $comic['author']) : ($comic['author'] ?? '')) ?></div>
                        <div class="flex flex-wrap gap-2 mb-2 justify-center">
                            <?php if (!empty($comic['category'])): foreach ($comic['category'] as $cat): ?>
                                <span class="bg-white/80 text-orange-700 text-xs px-2 py-0.5 rounded-full font-semibold shadow-sm"><?= h($cat['name']) ?></span>
                            <?php endforeach; endif; ?>
                        </div>
                        <a href="/comics/view/<?= h($comic['slug']) ?>" class="inline-block px-4 py-1.5 bg-orange-500 text-white font-bold rounded-full shadow hover:bg-orange-600 transition text-sm">Đọc ngay</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Custom slick dots style -->
        <style>
        .slider-banner .slick-dots {
            bottom: -28px;
        }
        .slider-banner .slick-dots li button:before {
            font-size: 14px;
            color: #fb923c;
            opacity: 0.5;
        }
        .slider-banner .slick-dots li.slick-active button:before {
            color: #ea580c;
            opacity: 1;
        }
        </style>
    </div>
</div>
<div class="bg-gradient-to-b from-orange-50 to-white min-h-screen">
    <div class="container mx-auto py-10 px-4">
        <h1 class="text-4xl font-extrabold text-center mb-10 text-orange-500 drop-shadow-lg tracking-wide uppercase font-sans">Truyện tranh nổi bật</h1>
        <!-- Tabs Type -->
        <div class="max-w-7xl mx-auto px-4 pt-8">
            <div class="flex flex-wrap gap-2 justify-center mb-6">
                <?php foreach ($types as $key => $label): ?>
                    <button type="button" data-type="<?= $key ?>" class="tab-type px-4 py-2 rounded-full font-bold text-sm transition border border-orange-200 text-orange-600 bg-white hover:bg-orange-100 focus:bg-orange-500 focus:text-white <?= $key === 'truyen-moi' ? 'active bg-orange-500 text-white' : '' ?>">
                        <?= $label ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <?php foreach ($types as $key => $label): ?>
                <div class="tab-content-type <?= $key === 'truyen-moi' ? '' : 'hidden' ?>" data-type="<?= $key ?>">
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                        <?php if (!empty($comics[$key]['items'])): foreach (array_slice($comics[$key]['items'], 0, 5) as $comic): ?>
                            <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition duration-200 overflow-hidden group flex flex-col border border-orange-100 hover:scale-105">
                                <a href="/comics/view/<?= h($comic['slug']) ?>" class="block relative">
                                    <img src="<?= isset($comic['thumbnail']) ? h($comic['thumbnail']) : (isset($comic['thumb_url']) ? h('https://img.otruyenapi.com/uploads/comics/' . $comic['thumb_url']) : '') ?>" alt="<?= h($comic['name']) ?>" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-200 rounded-t-2xl">
                                    <span class="absolute top-2 left-2 bg-orange-500 text-white text-xs px-2 py-1 rounded shadow font-semibold">Mới</span>
                                </a>
                                <div class="p-4 flex-1 flex flex-col">
                                    <h2 class="text-base font-bold mb-1 truncate font-sans">
                                        <a href="/comics/view/<?= h($comic['slug']) ?>" class="hover:text-orange-500 transition-colors">
                                            <?= h($comic['name']) ?>
                                        </a>
                                    </h2>
                                    <div class="text-xs text-gray-500 mb-2 truncate font-medium">Tác giả: <?= h(is_array($comic['author'] ?? null) ? implode(', ', $comic['author']) : ($comic['author'] ?? '')) ?></div>
                                    <div class="flex flex-wrap gap-1 mb-2">
                                        <?php if (!empty($comic['category'])): foreach ($comic['category'] as $cat): ?>
                                            <span class="bg-orange-100 text-orange-600 text-xs px-2 py-0.5 rounded-full font-semibold"><?= h($cat['name']) ?></span>
                                        <?php endforeach; endif; ?>
                                    </div>
                                    <div class="mt-auto flex justify-between items-center">
                                        <span class="text-xs text-green-600 font-semibold">
                                            <?= h($comic['status'] ?? '') ?>
                                        </span>
                                        <a href="/comics/view/<?= h($comic['slug']) ?>" class="text-orange-500 text-xs font-bold hover:underline">Xem chi tiết</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; else: ?>
                            <div class="col-span-full text-center text-gray-400 py-8">Không có truyện nào.</div>
                        <?php endif; ?>
                    </div>
                    <div class="flex justify-center mt-8">
                        <a href="/comics/list/<?= $key ?>" class="px-8 py-3 bg-orange-500 text-white rounded-full font-bold shadow hover:bg-orange-600 transition text-lg">Xem thêm <?= strtolower($label) ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Danh sách thể loại nổi bật -->
        <?php if (!empty($categories) && !empty($categoryComics)): ?>
        <div class="max-w-7xl mx-auto px-4 pt-8">
            <h2 class="text-2xl font-extrabold text-orange-600 mb-4 text-center uppercase tracking-wide">Khám phá theo thể loại</h2>
            <div class="flex flex-wrap gap-3 justify-center mb-8">
                <?php foreach (['action', 'romance', 'comedy', 'fantasy'] as $slug): ?>
                    <?php $cat = null; foreach ($categories as $c) { if ($c['slug'] === $slug) { $cat = $c; break; } } ?>
                    <?php if ($cat): ?>
                        <a href="/comics/category/<?= h($cat['slug']) ?>" class="px-4 py-2 rounded-full bg-orange-100 text-orange-700 font-semibold shadow hover:bg-orange-200 transition text-sm">
                            <?= h($cat['name']) ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach (['action', 'romance', 'comedy', 'fantasy'] as $slug): ?>
                    <?php $cat = null; foreach ($categories as $c) { if ($c['slug'] === $slug) { $cat = $c; break; } } ?>
                    <?php if ($cat && !empty($categoryComics[$slug]['items'])): ?>
                        <div class="bg-white rounded-2xl shadow-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-orange-600"><?= h($cat['name']) ?></h3>
                                <a href="/comics/category/<?= h($cat['slug']) ?>" class="text-orange-500 text-sm font-bold hover:underline">Xem thêm</a>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                <?php foreach (array_slice($categoryComics[$slug]['items'], 0, 5) as $comic): ?>
                                    <a href="/comics/view/<?= h($comic['slug']) ?>" class="block group">
                                        <img src="<?= isset($comic['thumbnail']) ? h($comic['thumbnail']) : (isset($comic['thumb_url']) ? h('https://img.otruyenapi.com/uploads/comics/' . $comic['thumb_url']) : '') ?>" alt="<?= h($comic['name']) ?>" class="w-full h-32 object-cover rounded-xl shadow group-hover:scale-105 transition-transform duration-200 mb-2">
                                        <div class="text-xs font-semibold text-gray-700 truncate text-center"><?= h($comic['name']) ?></div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<script>
// Tabs switcher
if (typeof window !== 'undefined') {
    document.querySelectorAll('.tab-type').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-type').forEach(b => b.classList.remove('active', 'bg-orange-500', 'text-white'));
            this.classList.add('active', 'bg-orange-500', 'text-white');
            const type = this.getAttribute('data-type');
            document.querySelectorAll('.tab-content-type').forEach(tab => {
                tab.classList.toggle('hidden', tab.getAttribute('data-type') !== type);
            });
        });
    });
}
</script>
