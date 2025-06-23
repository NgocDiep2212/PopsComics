<div class="container mx-auto py-8">
    <?php if ($chapter): ?>
        <h1 class="text-2xl font-bold mb-4">Đọc truyện: <?= h($chapter['comic_name']) ?> - Chương <?= h($chapter['chapter_name']) ?></h1>
        <div class="flex justify-between mt-8">
            <?php if (!empty($firstChapterId) && $firstChapterId !== $chapter['_id']): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($firstChapterId) ?>" class="btn btn-outline-secondary">&laquo; Đầu</a>
            <?php endif; ?>
            <?php if (!empty($prevChapterId)): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($prevChapterId) ?>" class="btn btn-secondary">&lsaquo; Trước</a>
            <?php endif; ?>
            <?php if (!empty($nextChapterId)): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($nextChapterId) ?>" class="btn btn-secondary ml-auto">Tiếp &rsaquo;</a>
            <?php endif; ?>
            <?php if (!empty($lastChapterId) && $lastChapterId !== $chapter['_id']): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($lastChapterId) ?>" class="btn btn-outline-secondary">Cuối &raquo;</a>
            <?php endif; ?>
        </div>
        <div class="flex flex-col items-center">
            <?php foreach ($chapter['chapter_image'] as $img): ?>
                <img src="<?= h($domainCdn . '/' . $chapter['chapter_path'] . '/' . $img['image_file']) ?>" alt="Trang <?= h($img['image_page']) ?>" class="mb-4 shadow rounded max-w-full">
            <?php endforeach; ?>
        </div>
        <div class="flex flex-wrap justify-center gap-2 mt-8">
            <?php foreach ($allChapterIds as $cid => $cname): ?>
                <a href="/comics/chapter/<?= h($cid) ?>" class="btn btn-sm <?= ($cid == $chapter['_id']) ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <?= h($cname) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="flex justify-between mt-8">
            <?php if (!empty($firstChapterId) && $firstChapterId !== $chapter['_id']): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($firstChapterId) ?>" class="btn btn-outline-secondary">&laquo; Đầu</a>
            <?php endif; ?>
            <?php if (!empty($prevChapterId)): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($prevChapterId) ?>" class="btn btn-secondary">&lsaquo; Trước</a>
            <?php endif; ?>
            <?php if (!empty($nextChapterId)): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($nextChapterId) ?>" class="btn btn-secondary ml-auto">Tiếp &rsaquo;</a>
            <?php endif; ?>
            <?php if (!empty($lastChapterId) && $lastChapterId !== $chapter['_id']): ?>
                <a href="/comics/chapter/<?= h($slug) ?>/<?= h($lastChapterId) ?>" class="btn btn-outline-secondary">Cuối &raquo;</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-danger">Không tìm thấy chương truyện.</div>
    <?php endif; ?>
</div>
