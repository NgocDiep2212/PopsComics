<?php

declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Http\Client;
use Cake\ORM\TableRegistry;
use Cake\I18n\DateTime;
use Cake\Log\Log;

/**
 * SyncCategories command.
 */
class SyncCategoriesCommand extends Command
{
    /**
     * The name of this command.
     *
     * @var string
     */
    protected string $name = 'sync_categories';

    /**
     * Get the default command name.
     *
     * @return string
     */
    public static function defaultName(): string
    {
        return 'sync_categories';
    }

    /**
     * Get the command description.
     *
     * @return string
     */
    public static function getDescription(): string
    {
        return 'Sync categories from the API source.';
    }

    /**
     * Hook method for defining this command's option parser.
     *
     * @see https://book.cakephp.org/4/en/console-commands/commands.html#defining-arguments-and-options
     * @param \Cake\Console\ConsoleOptionParser $parser The parser to be defined
     * @return \Cake\Console\ConsoleOptionParser The built parser.
     */
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);
        $parser->setDescription(static::getDescription() . ' Processes up to 10 items per run.');

        return $parser;
    }

    /**
     * Implement this method with your command's logic.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io The console io
     * @return null|int The exit code or null for success
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $io->out('Starting category synchronization...');

        $apiSourcesTable = TableRegistry::getTableLocator()->get('ApiSources');
        $categoriesTable = TableRegistry::getTableLocator()->get('Categories');
        $syncLogsTable = TableRegistry::getTableLocator()->get('SyncLogs');

        $source = $apiSourcesTable->find()->where(['is_active' => true, 'name' => 'otruyenapi'])->first();

        if (!$source) {
            $io->error('No active API source named "otruyenapi" found.');
            return static::CODE_ERROR;
        }

        $http = new Client();
        $response = $http->get($source->base_url . '/the-loai');

        if (!$response->isOk()) {
            $io->error('Failed to fetch data from API.');
            $this->logSync($syncLogsTable, $source->id, 'categories', 'failed', 0, 0, 'API request failed.');
            return static::CODE_ERROR;
        }

        $data = $response->getJson();
        $items = $data['data']['items'] ?? [];

        if (empty($items)) {
            $io->warning('No categories found in the API response.');
            $this->logSync($syncLogsTable, $source->id, 'categories', 'success', 0, 0, 'No items in response.');
            return static::CODE_SUCCESS;
        }

        $limit = 10;
        $itemsToProcess = array_slice($items, 0, $limit);
        $io->out('Processing a maximum of ' . count($itemsToProcess) . ' items...');

        $processed = 0;
        $failed = 0;

        foreach ($itemsToProcess as $item) {
            try {
                $category = $categoriesTable->find()->where(['slug' => $item['slug']])->first();

                if (!$category) {
                    $category = $categoriesTable->newEmptyEntity();
                }

                $patchedEntity = $categoriesTable->patchEntity($category, [
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                ]);

                if ($categoriesTable->save($patchedEntity)) {
                    $processed++;
                } else {
                    $failed++;
                    Log::error('Failed to save category: ' . $item['slug']);
                }
            } catch (\Exception $e) {
                $failed++;
                Log::error('Exception while saving category ' . $item['slug'] . ': ' . $e->getMessage());
            }
        }

        $io->success("Synchronization complete. Processed: {$processed}, Failed: {$failed}");
        $this->logSync($syncLogsTable, $source->id, 'categories', $failed > 0 ? 'partial' : 'success', $processed, $failed);

        // Update last_sync_at
        $source->last_sync_at = new DateTime();
        $apiSourcesTable->save($source);

        return static::CODE_SUCCESS;
    }

    private function logSync($syncLogsTable, $sourceId, $type, $status, $processed, $failed, $message = ''): void
    {
        $logEntry = $syncLogsTable->newEntity([
            'api_source_id' => $sourceId,
            'sync_type' => $type,
            'status' => $status,
            'items_processed' => $processed,
            'items_failed' => $failed,
            'error_message' => $message,
        ]);
        $syncLogsTable->save($logEntry);
    }
}
