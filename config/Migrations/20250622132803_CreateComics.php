<?php

declare(strict_types=1);

use Migrations\BaseMigration;

class CreateComics extends BaseMigration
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
        $table = $this->table('comics');
        $table->addColumn('api_id', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('title', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('slug', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('description', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('cover_image', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('author', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('status', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('type', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('view_count', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('last_synced_at', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->addIndex([
            'api_id',

            ], [
            'name' => 'UNIQUE_API_ID',
            'unique' => true,
        ]);
        $table->addIndex([
            'slug',

            ], [
            'name' => 'UNIQUE_SLUG',
            'unique' => true,
        ]);
        $table->addIndex([
            'view_count',

            ], [
            'name' => 'BY_VIEW_COUNT',
            'unique' => false,
        ]);
        $table->create();
    }
}
