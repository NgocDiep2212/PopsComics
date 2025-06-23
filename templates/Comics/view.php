<div class="container mx-auto py-8">
    <?php if ($comic): ?>
        <div class="flex flex-col md:flex-row gap-8">
            <div class="flex-shrink-0">
                <img src="<?= h($imgDomain . '/uploads/comics/' . $comic['thumb_url']) ?>" alt="<?= h($comic['name']) ?>" class="rounded shadow w-64 h-96 object-cover">
            </div>
            <div>
                <h1 class="text-3xl font-bold mb-2"><?= h($comic['name']) ?></h1>
                <p class="text-gray-600 mb-2">Tác giả: <span class="font-medium"><?= h(implode(', ', $comic['author'] ?? [])) ?></span></p>
                <p class="mb-4 text-gray-700"><?= $comic['content'] ?></p>
                <div class="mt-4">
                    <span class="badge bg-success">Trạng thái: <?= h($comic['status']) ?></span>
                </div>
                <?php if (!empty($comic['category'])): ?>
                    <div class="mt-2">
                        <span class="font-semibold">Thể loại:</span>
                        <?php foreach ($comic['category'] as $cat): ?>
                            <span class="badge bg-info mr-1"><?= h($cat['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php if (!empty($comic['chapters'])): ?>
            <div class="mt-8">
                <h2 class="text-xl font-bold mb-4">Danh sách chương</h2>
                <?php foreach ($comic['chapters'] as $server): ?>
                    <div class="mb-2">
                        <span class="font-semibold"><?= h($server['server_name']) ?>:</span>
                        <?php foreach ($server['server_data'] as $chapter): ?>
                            <a href="/comics/chapter/<?= h($comic['slug']) ?>/<?= h(basename(parse_url($chapter['chapter_api_data'], PHP_URL_PATH))) ?>" class="btn btn-outline-primary btn-sm mx-1 mb-1">Chương <?= h($chapter['chapter_name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-danger">Không tìm thấy truyện.</div>
    <?php endif; ?>
</div>
