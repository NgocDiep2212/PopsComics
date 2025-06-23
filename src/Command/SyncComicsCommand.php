<?php

/**
 * Pops Comics
 *
 * @category  Command
 * @package   App
 * @author    Diep Trinh <diepttn@example.com>
 * @copyright 2024 Diep Tran
 * @license   https://opensource.org/licenses/MIT MIT
 * @version   1.0.0
 * @link      https://github.com/diepttn/pops-comics
 */

declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Http\Client;
use Cake\Datasource\ModelAwareTrait;
use Cake\I18n\DateTime;
use Cake\Log\Log;
use Exception;

/**
 * SyncComics command.
 *
 * @property \App\Model\Table\ApiSourcesTable $ApiSources
 * @property \App\Model\Table\ComicsTable $Comics
 * @property \App\Model\Table\SyncLogsTable $SyncLogs
 */
class SyncComicsCommand extends Command
{
    use ModelAwareTrait;

    protected $ApiSources;
    protected $Comics;
    protected $SyncLogs;

    private const API_SOURCE_NAME = 'otruyenapi';
    private const COMIC_TYPES = ['truyen-moi', 'sap-ra-mat', 'dang-phat-hanh', 'hoan-thanh'];

    /**
     * Hook method for defining this command's option parser.
     *
     * @param \Cake\Console\ConsoleOptionParser $parser The parser to be defined.
     *
     * @return \Cake\Console\ConsoleOptionParser The built parser.
     */
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);
        $parser->setDescription('Sync comics from the API source for all types. Processes up to 10 items per type per run.');

        return $parser;
    }

    /**
     * Main command logic.
     *
     * Fetches comic data from an active API source and saves it to the database.
     * It iterates through predefined comic types, fetches the list for each,
     * and then saves or updates individual comic records.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io   The console io.
     *
     * @return int|null The exit code or null for success.
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $io->out('Starting comics synchronization...');

        $this->ApiSources = $this->fetchTable('ApiSources');
        $this->Comics = $this->fetchTable('Comics');
        $this->SyncLogs = $this->fetchTable('SyncLogs');

        $source = $this->ApiSources->find()->where(['is_active' => true, 'name' => self::API_SOURCE_NAME])->first();
        if (!$source) {
            $io->error('No active API source named "' . self::API_SOURCE_NAME . '" found.');
            return static::CODE_ERROR;
        }

        $http = new Client(['timeout' => 30]);
        $totalProcessed = 0;
        $totalFailed = 0;

        foreach (self::COMIC_TYPES as $type) {
            $io->out("> Syncing type: {$type}");
            $this->_syncForType($io, $http, $source, $type, $totalProcessed, $totalFailed);
        }

        $io->success("Comics synchronization complete. Total Processed: {$totalProcessed}, Total Failed: {$totalFailed}");
        $this->_logSync($source->id, 'comics', $totalFailed > 0 ? 'partial' : 'success', $totalProcessed, $totalFailed);

        $source->last_sync_at = new DateTime();
        $this->ApiSources->save($source);

        return static::CODE_SUCCESS;
    }

    /**
     * Syncs all comics for a specific type.
     *
     * @param \Cake\Console\ConsoleIo     $io             The console io.
     * @param \Cake\Http\Client           $http           The http client.
     * @param \App\Model\Entity\ApiSource $source         The API source entity.
     * @param string                      $type           The comic type to sync.
     * @param int                         $totalProcessed Reference to the total processed counter.
     * @param int                         $totalFailed    Reference to the total failed counter.
     *
     * @return void
     */
    private function _syncForType(ConsoleIo $io, Client $http, $source, string $type, int &$totalProcessed, int &$totalFailed): void
    {
        $response = $http->get($source->base_url . "/danh-sach/{$type}");

        if (!$response->isOk()) {
            $io->warning("Failed to fetch list for type: {$type}. Skipping.");
            return;
        }

        $data = $response->getJson();
        $items = $data['data']['items'] ?? [];

        if (empty($items)) {
            $io->info("No comics found for type: {$type}");
            return;
        }

        $limit = 10;
        $itemsToProcess = array_slice($items, 0, $limit);
        $io->out("Processing a maximum of " . count($itemsToProcess) . " items for type '{$type}'...");

        foreach ($itemsToProcess as $item) {
            $this->_processItem($item, $type, $totalProcessed, $totalFailed);
        }
    }

    /**
     * Processes a single comic item from the API response.
     *
     * @param array $item           The comic data item.
     * @param string $type           The comic type.
     * @param int   $totalProcessed Reference to the total processed counter.
     * @param int   $totalFailed    Reference to the total failed counter.
     *
     * @return void
     */
    private function _processItem(array $item, string $type, int &$totalProcessed, int &$totalFailed): void
    {
        try {
            // Check for essential keys before processing
            if (empty($item['name']) || empty($item['slug']) || empty($item['thumb_url'])) {
                Log::warning('Skipping comic due to missing essential data: ' . json_encode($item));
                $totalFailed++;
                return;
            }

            $comic = $this->Comics->find()->where(['slug' => $item['slug']])->first() ?? $this->Comics->newEmptyEntity();

            $comicData = [
                'api_id' => $item['slug'],
                'title' => $item['name'],
                'slug' => $item['slug'],
                'cover_image' => $item['thumb_url'],
                'status' => $item['status'] ?? 'Đang cập nhật',
                'type' => $type,
                'last_synced_at' => new DateTime(),
            ];

            $patchedEntity = $this->Comics->patchEntity($comic, $comicData);

            if ($this->Comics->save($patchedEntity)) {
                $totalProcessed++;
            } else {
                $totalFailed++;
                Log::error("Failed to save comic: " . $item['slug'] . ' Errors: ' . json_encode($patchedEntity->getErrors()));
            }
        } catch (Exception $e) {
            $totalFailed++;
            Log::error('Exception for comic ' . ($item['slug'] ?? 'unknown') . ': ' . $e->getMessage());
        }
    }

    /**
     * Logs the result of the synchronization task.
     *
     * @param int    $sourceId  The ID of the API source.
     * @param string $type      The type of sync performed (e.g., 'comics').
     * @param string $status    The final status ('success', 'partial', 'failed').
     * @param int    $processed The number of items successfully processed.
     * @param int    $failed    The number of items that failed.
     * @param string $message   An optional message.
     *
     * @return void
     */
    private function _logSync(int $sourceId, string $type, string $status, int $processed, int $failed, string $message = ''): void
    {
        $logEntry = $this->SyncLogs->newEntity(
            [
                'api_source_id' => $sourceId,
                'sync_type' => $type,
                'status' => $status,
                'items_processed' => $processed,
                'items_failed' => $failed,
                'error_message' => $message,
            ]
        );
        $this->SyncLogs->save($logEntry);
    }
}
