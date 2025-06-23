<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SyncLog Entity
 *
 * @property int $id
 * @property int $api_source_id
 * @property string $sync_type
 * @property string $status
 * @property int $items_processed
 * @property int $items_failed
 * @property string $error_message
 *
 * @property \App\Model\Entity\ApiSource $api_source
 */
class SyncLog extends Entity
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
        'api_source_id' => true,
        'sync_type' => true,
        'status' => true,
        'items_processed' => true,
        'items_failed' => true,
        'error_message' => true,
        'api_source' => true,
    ];
}
