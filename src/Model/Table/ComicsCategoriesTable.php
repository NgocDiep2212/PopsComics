<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ComicsCategories Model
 *
 * @property \App\Model\Table\ComicsTable&\Cake\ORM\Association\BelongsTo $Comics
 * @property \App\Model\Table\CategoriesTable&\Cake\ORM\Association\BelongsTo $Categories
 *
 * @method \App\Model\Entity\ComicsCategory newEmptyEntity()
 * @method \App\Model\Entity\ComicsCategory newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ComicsCategory> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ComicsCategory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ComicsCategory findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ComicsCategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ComicsCategory> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ComicsCategory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ComicsCategory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ComicsCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ComicsCategory>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ComicsCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ComicsCategory> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ComicsCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ComicsCategory>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ComicsCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ComicsCategory> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ComicsCategoriesTable extends Table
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

        $this->setTable('comics_categories');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Comics', [
            'foreignKey' => 'comic_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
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
            ->integer('category_id')
            ->notEmptyString('category_id');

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
        $rules->add($rules->existsIn(['comic_id'], 'Comics'), ['errorField' => 'comic_id']);
        $rules->add($rules->existsIn(['category_id'], 'Categories'), ['errorField' => 'category_id']);

        return $rules;
    }
}
