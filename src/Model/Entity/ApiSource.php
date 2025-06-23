<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ApiSource Entity
 *
 * @property int $id
 * @property string $name
 * @property string $base_url
 * @property bool $is_active
 * @property \Cake\I18n\DateTime $last_sync_at
 *
 * @property \App\Model\Entity\SyncLog[] $sync_logs
 */
class ApiSource extends Entity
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
        'name' => true,
        'base_url' => true,
        'is_active' => true,
        'last_sync_at' => true,
        'sync_logs' => true,
    ];
}
