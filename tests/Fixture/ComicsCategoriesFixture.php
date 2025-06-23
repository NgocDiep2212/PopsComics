<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ComicsCategoriesFixture
 */
class ComicsCategoriesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'comic_id' => 1,
                'category_id' => 1,
            ],
        ];
        parent::init();
    }
}
