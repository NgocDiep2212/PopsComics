<?php

declare(strict_types=1);

use Migrations\BaseMigration;

class CreateSyncLogs extends BaseMigration
{
    public function change(): void
    {
        $table = $this->table('sync_logs');
        $table->addColumn('api_source_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('sync_type', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('status', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('items_processed', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('items_failed', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('error_message', 'text', [
            'default' => null,
            'null' => true,
        ]);
        $table->addIndex(
            [
            'api_source_id',
            ],
            [
            'name' => 'sync_logs_api_source_id_idx',
            'unique' => false,
            ]
        );
        $table->create();
    }
}
