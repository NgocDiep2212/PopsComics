<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Tìm kiếm truyện</h1>
    <form method="get" action="/comics/search" class="mb-8 flex gap-2">
        <input type="text" name="keyword" value="<?= h($keyword ?? '') ?>" class="form-control w-1/2" placeholder="Nhập từ khóa...">
        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
    </form>
    <?php if (isset($keyword) && $keyword !== ''): ?>
        <h2 class="text-xl font-semibold mb-4">Kết quả cho: "<?= h($keyword) ?>"</h2>
        <div class="row">
            <?php foreach ($comics as $comic): ?>
                <div class="col-6 col-md-3 mb-4">
                    <div class="card h-100 shadow hover:shadow-lg transition">
                        <a href="/comics/view/<?= h($comic['id']) ?>">
                            <img src="<?= h($comic['thumbnail']) ?>" class="card-img-top w-full h-48 object-cover" alt="<?= h($comic['name']) ?>">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title text-lg font-semibold truncate">
                                <a href="/comics/view/<?= h($comic['id']) ?>" class="hover:underline">
                                    <?= h($comic['name']) ?>
                                </a>
                            </h5>
                            <p class="card-text text-sm text-gray-600 truncate">Tác giả: <?= h($comic['author'] ?? '') ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (empty($comics)): ?>
            <div class="alert alert-warning mt-4">Không tìm thấy truyện nào phù hợp.</div>
        <?php endif; ?>
    <?php endif; ?>
</div>
