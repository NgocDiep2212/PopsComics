<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ApiSources Model
 *
 * @property \App\Model\Table\SyncLogsTable&\Cake\ORM\Association\HasMany $SyncLogs
 *
 * @method \App\Model\Entity\ApiSource newEmptyEntity()
 * @method \App\Model\Entity\ApiSource newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ApiSource> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ApiSource get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ApiSource findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ApiSource patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ApiSource> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ApiSource|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ApiSource saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ApiSource>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ApiSource>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ApiSource>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ApiSource> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ApiSource>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ApiSource>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ApiSource>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ApiSource> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ApiSourcesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('api_sources');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('SyncLogs', [
            'foreignKey' => 'api_source_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('base_url')
            ->maxLength('base_url', 255)
            ->requirePresence('base_url', 'create')
            ->notEmptyString('base_url');

        $validator
            ->boolean('is_active')
            ->requirePresence('is_active', 'create')
            ->notEmptyString('is_active');

        $validator
            ->dateTime('last_sync_at')
            ->requirePresence('last_sync_at', 'create')
            ->notEmptyDateTime('last_sync_at');

        return $validator;
    }
}
