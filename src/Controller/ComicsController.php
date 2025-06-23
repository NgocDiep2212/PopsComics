<?php

namespace App\Controller;

use Cake\Http\Client;
use Cake\Event\EventInterface;

class ComicsController extends AppController
{
    /**
     * {@inheritDoc}
     */
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['index', 'list', 'view', 'chapter', 'search', 'category']);
    }

    private $apiBase = 'https://otruyenapi.com/v1/api';

    public const TYPES = [
        'truyen-moi' => 'Truyện mới',
        'sap-ra-mat' => 'Sắp ra mắt',
        'dang-phat-hanh' => 'Đang phát hành',
        'hoan-thanh' => 'Hoàn thành',
    ];

    public function index()
    {
        $http = new Client();
        $comics = [];
        foreach (self::TYPES as $type => $label) {
            $response = $http->get($this->apiBase . "/danh-sach/{$type}");
            $comics[$type] = $response->isOk() ? $response->getJson()['data'] : [];
            if (!is_array($comics[$type])) {
                $comics[$type] = [];
            }
        }
        // Lấy danh sách thể loại
        $categories = [];
        $categoryComics = [];
        $resCate = $http->get($this->apiBase . '/the-loai');
        if ($resCate->isOk()) {
            $dataCate = $resCate->getJson()['data'] ?? [];
            $categories = $dataCate['items'] ?? [];
            // Lấy truyện demo cho một số thể loại nổi bật
            $featuredSlugs = ['action', 'romance', 'comedy', 'fantasy'];
            foreach ($categories as $cat) {
                if (in_array($cat['slug'], $featuredSlugs)) {
                    $resComics = $http->get($this->apiBase . '/the-loai/' . $cat['slug']);
                    $categoryComics[$cat['slug']] = $resComics->isOk() ? $resComics->getJson()['data'] : [];
                    if (!is_array($categoryComics[$cat['slug']])) {
                        $categoryComics[$cat['slug']] = [];
                    }
                }
            }
        }
        $types = self::TYPES;
        $this->set(compact('comics', 'types', 'categories', 'categoryComics'));
    }

    public function list($type = 'truyen-moi')
    {
        $http = new Client();
        $response = $http->get($this->apiBase . "/danh-sach/{$type}");
        $comics = $response->isOk() ? $response->getJson()['data'] : [];
        if (!is_array($comics)) {
            $comics = [];
        }
        $types = self::TYPES;
        $this->set(compact('comics', 'type', 'types'));
    }

    public function view($slug = null)
    {
        $http = new Client();
        $response = $http->get($this->apiBase . "/truyen-tranh/{$slug}");
        $data = $response->isOk() ? $response->getJson()['data'] : [];
        $comic = $data['item'] ?? null;
        $imgDomain = $data['APP_DOMAIN_CDN_IMAGE'] ?? '';
        $this->set(compact('comic', 'imgDomain'));
    }

    public function chapter($slug = null, $chapterApiId = null)
    {
        $http = new Client();
        $response = $http->get("https://sv1.otruyencdn.com/v1/api/chapter/{$chapterApiId}");
        $data = $response->isOk() ? $response->getJson()['data'] : [];
        // $responseAllChapter = $http->get("https://sv1.otruyencdn.com/v1/api/chapter/{$chapterApiId}/all");
        // $dataAllChapter = $responseAllChapter->isOk() ? $responseAllChapter->getJson()['data'] : [];
        // dd($dataAllChapter);
        $responseComic = $http->get($this->apiBase . "/truyen-tranh/{$slug}");
        $dataComic = $responseComic->isOk() ? $responseComic->getJson()['data'] : [];
        $comic = $dataComic['item'] ?? null;
        $domainCdn = $data['domain_cdn'] ?? '';
        $chapter = $data['item'] ?? null;
        $allChapter = $data['all_chapter'] ?? null;
        // Xử lý phân trang chapter nếu có
        $firstChapterId = $lastChapterId = $prevChapterId = $nextChapterId = null;
        $allChapterIds = [];
        // Lấy danh sách chapter từ $comic để phân trang
        if (!empty($comic['chapters'])) {
            foreach ($comic['chapters'] as $server) {
                foreach ($server['server_data'] as $c) {
                    $cid = basename(parse_url($c['chapter_api_data'], PHP_URL_PATH));
                    $allChapterIds[$cid] = 'Chương ' . $c['chapter_name'];
                }
            }
            $chapterIds = array_keys($allChapterIds);
            $currentIndex = array_search($chapterApiId, $chapterIds);
            $firstChapterId = $chapterIds[0] ?? null;
            $lastChapterId = $chapterIds[count($chapterIds) - 1] ?? null;
            $prevChapterId = $chapterIds[$currentIndex - 1] ?? null;
            $nextChapterId = $chapterIds[$currentIndex + 1] ?? null;
        }

        $this->set(compact('chapter', 'domainCdn', 'firstChapterId', 'lastChapterId', 'prevChapterId', 'nextChapterId', 'allChapterIds', 'slug', 'comic'));
    }

    public function search()
    {
        $keyword = $this->request->getQuery('keyword');
        $comics = [];
        if ($keyword) {
            $http = new Client();
            $response = $http->get($this->apiBase . "/tim-kiem/{$keyword}");
            $comics = $response->isOk() ? $response->getJson()['data'] : [];
            if (!is_array($comics)) {
                $comics = [];
            }
        }
        $this->set(compact('comics', 'keyword'));
    }

    public function category($slug = null)
    {
        $http = new Client();
        // Lấy danh sách thể loại
        $categories = [];
        $resCate = $http->get($this->apiBase . '/the-loai');
        if ($resCate->isOk()) {
            $dataCate = $resCate->getJson()['data'] ?? [];
            $categories = $dataCate['items'] ?? [];
        }
        // Lấy truyện theo thể loại
        $response = $http->get($this->apiBase . "/the-loai/{$slug}");
        $comics = $response->isOk() ? $response->getJson()['data'] : [];
        if (!is_array($comics)) {
            $comics = [];
        }
        $this->set(compact('comics', 'slug', 'categories'));
    }
}
