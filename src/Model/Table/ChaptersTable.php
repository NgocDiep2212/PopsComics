<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Chapters Model
 *
 * @property \App\Model\Table\ComicsTable&\Cake\ORM\Association\BelongsTo $Comics
 *
 * @method \App\Model\Entity\Chapter newEmptyEntity()
 * @method \App\Model\Entity\Chapter newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Chapter> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Chapter get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Chapter findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Chapter patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Chapter> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Chapter|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Chapter saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Chapter>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chapter>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Chapter>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chapter> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Chapter>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chapter>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Chapter>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chapter> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ChaptersTable extends Table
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

        $this->setTable('chapters');
        $this->setDisplayField('api_id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Comics', [
            'foreignKey' => 'comic_id',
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
            ->integer('comic_id')
            ->notEmptyString('comic_id');

        $validator
            ->scalar('api_id')
            ->maxLength('api_id', 255)
            ->requirePresence('api_id', 'create')
            ->notEmptyString('api_id')
            ->add('api_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('chapter_name')
            ->maxLength('chapter_name', 255)
            ->requirePresence('chapter_name', 'create')
            ->notEmptyString('chapter_name');

        $validator
            ->scalar('chapter_number')
            ->maxLength('chapter_number', 255)
            ->requirePresence('chapter_number', 'create')
            ->notEmptyString('chapter_number');

        $validator
            ->requirePresence('images', 'create')
            ->notEmptyString('images');

        $validator
            ->integer('view_count')
            ->requirePresence('view_count', 'create')
            ->notEmptyString('view_count');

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
        $rules->add($rules->isUnique(['api_id']), ['errorField' => 'api_id']);
        $rules->add($rules->existsIn(['comic_id'], 'Comics'), ['errorField' => 'comic_id']);

        return $rules;
    }
}
