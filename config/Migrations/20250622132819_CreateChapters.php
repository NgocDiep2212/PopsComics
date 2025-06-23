<?php

declare(strict_types=1);

use Migrations\BaseMigration;

class CreateChapters extends BaseMigration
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
        $table = $this->table('chapters');
        $table->addColumn('comic_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('api_id', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('chapter_name', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('chapter_number', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('images', 'json', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('view_count', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addIndex([
            'comic_id',

            ], [
            'name' => 'comics',
            'unique' => false,
        ]);
        $table->addIndex([
            'api_id',

            ], [
            'name' => 'UNIQUE_API_ID',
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
