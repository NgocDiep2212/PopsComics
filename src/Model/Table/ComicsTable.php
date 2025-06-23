<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Comics Model
 *
 * @property \App\Model\Table\ChaptersTable&\Cake\ORM\Association\HasMany $Chapters
 * @property \App\Model\Table\CategoriesTable&\Cake\ORM\Association\BelongsToMany $Categories
 *
 * @method \App\Model\Entity\Comic newEmptyEntity()
 * @method \App\Model\Entity\Comic newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Comic> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Comic get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Comic findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Comic patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Comic> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Comic|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Comic saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Comic>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Comic>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Comic>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Comic> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Comic>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Comic>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Comic>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Comic> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ComicsTable extends Table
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

        $this->setTable('comics');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->hasMany('Chapters', [
            'foreignKey' => 'comic_id',
        ]);
        $this->belongsToMany('Categories', [
            'foreignKey' => 'comic_id',
            'targetForeignKey' => 'category_id',
            'joinTable' => 'comics_categories',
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
            ->scalar('api_id')
            ->maxLength('api_id', 255)
            ->requirePresence('api_id', 'create')
            ->notEmptyString('api_id')
            ->add('api_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('title')
            ->maxLength('title', 255)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
            ->requirePresence('slug', 'create')
            ->notEmptyString('slug')
            ->add('slug', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('cover_image')
            ->maxLength('cover_image', 255)
            ->allowEmptyFile('cover_image');

        $validator
            ->scalar('author')
            ->maxLength('author', 255)
            ->allowEmptyString('author');

        $validator
            ->scalar('status')
            ->maxLength('status', 255)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->scalar('type')
            ->maxLength('type', 255)
            ->requirePresence('type', 'create')
            ->notEmptyString('type');

        $validator
            ->integer('view_count')
            ->allowEmptyString('view_count');

        $validator
            ->dateTime('last_synced_at')
            ->requirePresence('last_synced_at', 'create')
            ->notEmptyDateTime('last_synced_at');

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
        $rules->add($rules->isUnique(['slug']), ['errorField' => 'slug']);

        return $rules;
    }
}
