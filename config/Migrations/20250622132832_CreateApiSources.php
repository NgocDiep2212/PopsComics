<?php

declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Migration for creating the api_sources table.
 *
 * This migration sets up the `api_sources` table to store information
 * about external APIs, including their name, base URL, and sync status.
 */
class CreateApiSources extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('api_sources');
        $table->addColumn('name', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('base_url', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('is_active', 'boolean', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('last_sync_at', 'datetime', [
            'default' => null,
            'null' => true,
        ]);
        $table->create();
    }
}
