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
use Cake\Datasource\ModelAwareTrait;
use Cake\Http\Client;
use Cake\I18n\DateTime;
use Cake\Log\Log;
use Exception;

/**
 * SyncChapters command.
 *
 * @property \App\Model\Table\ApiSourcesTable $ApiSources
 * @property \App\Model\Table\ComicsTable $Comics
 * @property \App\Model\Table\ChaptersTable $Chapters
 * @property \App\Model\Table\SyncLogsTable $SyncLogs
 */
class SyncChaptersCommand extends Command
{
    use ModelAwareTrait;

    protected $ApiSources;
    protected $Comics;
    protected $Chapters;
    protected $SyncLogs;

    private const API_SOURCE_NAME = 'otruyenapi';

    /**
     * Get the default command name.
     *
     * @return string
     */
    public static function defaultName(): string
    {
        return 'sync_chapters';
    }

    /**
     * Get the command description.
     *
     * @return string
     */
    public static function getDescription(): string
    {
        return 'Command description here.';
    }

    /**
     * Hook method for defining this command's option parser.
     *
     * @param \Cake\Console\ConsoleOptionParser $parser The parser to be defined.
     *
     * @return \Cake\Console\ConsoleOptionParser The built parser.
     * @see https://book.cakephp.org/5/en/console-commands/commands.html#defining-arguments-and-options
     */
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);
        $parser->setDescription('Syncs chapters and their images for all comics from the API source.');

        return $parser;
    }

    /**
     * Main command logic.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io   The console io.
     *
     * @return int|null
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $io->out('Starting chapters synchronization...');
        $this->ApiSources = $this->fetchTable('ApiSources');
        $this->Comics = $this->fetchTable('Comics');
        $this->Chapters = $this->fetchTable('Chapters');
        $this->SyncLogs = $this->fetchTable('SyncLogs');

        $source = $this->ApiSources->find()->where(['is_active' => true, 'name' => self::API_SOURCE_NAME])->first();
        if (!$source) {
            $io->error('No active API source named "' . self::API_SOURCE_NAME . '" found.');
            return static::CODE_ERROR;
        }

        $http = new Client(['timeout' => 30]);
        $totalChaptersAdded = 0;
        $totalComicsProcessed = 0;
        $totalFailed = 0;

        $comics = $this->Comics->find()->all();
        $comicsCount = $comics->count();
        $io->out("Found {$comicsCount} comics to process.");

        foreach ($comics as $comic) {
            $totalComicsProcessed++;
            $io->out("Processing comic ({$totalComicsProcessed}/{$comicsCount}): {$comic->title}");

            try {
                // Step 1: Get comic details to find chapter list
                $comicDetailResponse = $http->get($source->base_url . "/truyen-tranh/{$comic->slug}");
                if (!$comicDetailResponse->isOk()) {
                    $io->warning(" - Could not fetch details for comic: {$comic->slug}. Skipping.");
                    $totalFailed++;
                    continue;
                }

                $comicDetailData = $comicDetailResponse->getJson();
                $apiChapters = $comicDetailData['data']['item']['chapters'][0]['server_data'] ?? [];

                if (empty($apiChapters)) {
                    $io->info(" - No chapters found for comic: {$comic->slug}");
                    continue;
                }

                foreach ($apiChapters as $apiChapter) {
                    // Step 2: Check if chapter already exists
                    if (empty($apiChapter['chapter_api_data'])) {
                        continue;
                    }
                    $chapterApiId = basename($apiChapter['chapter_api_data']);

                    $existingChapter = $this->Chapters->find()->where(['api_id' => $chapterApiId])->first();
                    if ($existingChapter) {
                        continue; // Skip if chapter already exists
                    }

                    // Step 3: Fetch chapter images for the new chapter
                    $chapterImagesResponse = $http->get($apiChapter['chapter_api_data']);
                    if (!$chapterImagesResponse->isOk()) {
                        $io->warning("   - Could not fetch images for chapter: {$apiChapter['chapter_name']}. Skipping.");
                        $totalFailed++;
                        continue;
                    }

                    $chapterImagesData = $chapterImagesResponse->getJson();
                    $images = $chapterImagesData['data']['item']['chapter_image'] ?? [];

                    // Step 4: Save the new chapter
                    $chapterData = [
                        'comic_id' => $comic->id,
                        'api_id' => $chapterApiId,
                        'chapter_name' => $apiChapter['filename'],
                        'chapter_number' => $apiChapter['chapter_name'],
                        'images' => json_encode($images),
                        'view_count' => 0,
                    ];

                    $chapterEntity = $this->Chapters->newEntity($chapterData);
                    if ($this->Chapters->save($chapterEntity)) {
                        $io->out("   + Added chapter: {$apiChapter['filename']}");
                        $totalChaptersAdded++;
                    } else {
                        $io->warning("   - Failed to save chapter: {$apiChapter['filename']}");
                        Log::error("Failed to save chapter: " . json_encode($chapterEntity->getErrors()));
                        $totalFailed++;
                    }
                }
            } catch (Exception $e) {
                $totalFailed++;
                Log::error("Exception for comic {$comic->slug}: " . $e->getMessage());
                $io->error("   - An exception occurred: " . $e->getMessage());
            }
        }

        $io->success("Chapters synchronization complete. Added: {$totalChaptersAdded} chapters. Failed ops: {$totalFailed}.");
        $this->_logSync($source->id, 'chapters', $totalFailed > 0 ? 'partial' : 'success', $totalChaptersAdded, $totalFailed);

        return static::CODE_SUCCESS;
    }

    /**
     * Logs the result of the synchronization task.
     *
     * @param int    $sourceId  The ID of the API source.
     * @param string $type      The type of sync performed.
     * @param string $status    The final status.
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
