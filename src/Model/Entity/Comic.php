<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Comic Entity
 *
 * @property int $id
 * @property string $api_id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $cover_image
 * @property string $author
 * @property string $status
 * @property string $type
 * @property int $view_count
 * @property \Cake\I18n\DateTime $last_synced_at
 *
 * @property \App\Model\Entity\Chapter[] $chapters
 * @property \App\Model\Entity\Category[] $categories
 */
class Comic extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'api_id' => true,
        'title' => true,
        'slug' => true,
        'description' => true,
        'cover_image' => true,
        'author' => true,
        'status' => true,
        'type' => true,
        'view_count' => true,
        'last_synced_at' => true,
        'chapters' => true,
        'categories' => true,
    ];
}
