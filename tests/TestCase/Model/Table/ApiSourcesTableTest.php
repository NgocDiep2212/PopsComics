<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ApiSourcesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ApiSourcesTable Test Case
 */
class ApiSourcesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ApiSourcesTable
     */
    protected $ApiSources;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.ApiSources',
        'app.SyncLogs',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ApiSources') ? [] : ['className' => ApiSourcesTable::class];
        $this->ApiSources = $this->getTableLocator()->get('ApiSources', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ApiSources);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\ApiSourcesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
