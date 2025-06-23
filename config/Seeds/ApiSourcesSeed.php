<?php

declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * ApiSources seed.
 */
class ApiSourcesSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/migrations/4/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'otruyenapi',
                'base_url' => 'https://otruyenapi.com/v1/api',
                'is_active' => 1,
                'last_sync_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $table = $this->table('api_sources');
        $table->insert($data)->save();
    }
}
