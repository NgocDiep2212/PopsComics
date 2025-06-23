<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ApiSourcesFixture
 */
class ApiSourcesFixture extends TestFixture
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
                'name' => 'Lorem ipsum dolor sit amet',
                'base_url' => 'Lorem ipsum dolor sit amet',
                'is_active' => 1,
                'last_sync_at' => '2025-06-22 13:33:11',
            ],
        ];
        parent::init();
    }
}
