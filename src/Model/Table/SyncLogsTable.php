<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SyncLogs Model
 *
 * @property \App\Model\Table\ApiSourcesTable&\Cake\ORM\Association\BelongsTo $ApiSources
 *
 * @method \App\Model\Entity\SyncLog newEmptyEntity()
 * @method \App\Model\Entity\SyncLog newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\SyncLog> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SyncLog get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\SyncLog findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\SyncLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\SyncLog> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SyncLog|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\SyncLog saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\SyncLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SyncLog>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SyncLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SyncLog> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SyncLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SyncLog>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SyncLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SyncLog> deleteManyOrFail(iterable $entities, array $options = [])
 */
class SyncLogsTable extends Table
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

        $this->setTable('sync_logs');
        $this->setDisplayField('sync_type');
        $this->setPrimaryKey('id');

        $this->belongsTo('ApiSources', [
            'foreignKey' => 'api_source_id',
            'joinType' => 'INNER',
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
            ->integer('api_source_id')
            ->notEmptyString('api_source_id');

        $validator
            ->scalar('sync_type')
            ->maxLength('sync_type', 255)
            ->requirePresence('sync_type', 'create')
            ->notEmptyString('sync_type');

        $validator
            ->scalar('status')
            ->maxLength('status', 255)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->integer('items_processed')
            ->requirePresence('items_processed', 'create')
            ->notEmptyString('items_processed');

        $validator
            ->integer('items_failed')
            ->requirePresence('items_failed', 'create')
            ->notEmptyString('items_failed');

        $validator
            ->scalar('error_message')
            ->requirePresence('error_message', 'create')
            ->notEmptyString('error_message');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['api_source_id'], 'ApiSources'), ['errorField' => 'api_source_id']);

        return $rules;
    }
}
