<?php

declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Migration for creating the comics_categories table.
 *
 * This migration sets up the `comics_categories` table to store the relationship
 * between comics and categories, allowing for multiple categories per comic.
 */
class CreateComicsCategories extends BaseMigration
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
        $table = $this->table('comics_categories');
        $table->addColumn('comic_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('category_id', 'integer', [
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
            'category_id',

            ], [
            'name' => 'categories',
            'unique' => false,
        ]);
        $table->create();
    }
}
