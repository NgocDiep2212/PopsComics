<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ChaptersFixture
 */
class ChaptersFixture extends TestFixture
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
                'api_id' => 'Lorem ipsum dolor sit amet',
                'chapter_name' => 'Lorem ipsum dolor sit amet',
                'chapter_number' => 'Lorem ipsum dolor sit amet',
                'images' => '',
                'view_count' => 1,
            ],
        ];
        parent::init();
    }
}
