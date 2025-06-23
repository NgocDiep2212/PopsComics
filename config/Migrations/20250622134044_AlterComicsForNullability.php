<?php

declare(strict_types=1);

use Migrations\AbstractMigration;

/**
 * Migration for altering the comics table to allow null values.
 *
 * This migration modifies the `description`, `cover_image`, `author`, and `view_count`
 * columns in the `comics` table to allow them to be `NULL`.
 */
class AlterComicsForNullability extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/3/en/index.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('comics');
        $table->changeColumn('description', 'text', [
            'null' => true,
        ]);
        $table->changeColumn('cover_image', 'string', [
            'limit' => 255,
            'null' => true,
        ]);
        $table->changeColumn('author', 'string', [
            'limit' => 255,
            'null' => true,
        ]);
        $table->changeColumn('view_count', 'integer', [
            'default' => 0,
            'null' => true,
        ]);
        $table->update();
    }
}
