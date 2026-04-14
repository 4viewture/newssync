<?php

namespace Fourviewture\Newssync\Services\Provider;

use FourViewture\Sync\Services\Provider\AbstractImportService as OriginalImportService;
use FourViewture\Sync\Domain\Model\SyncConfiguration;
use FourViewture\Sync\Services\Provider\ImportProviderInterface;
use GeorgRinger\News\Domain\Model\FileReference;
use GeorgRinger\News\Domain\Model\Link;
use GeorgRinger\News\Domain\Model\News;
use GeorgRinger\News\Domain\Model\NewsDefault;
use GeorgRinger\News\Domain\Repository\NewsRepository;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\HiddenRestriction;
use TYPO3\CMS\Core\DataHandling\Model\RecordStateFactory;
use TYPO3\CMS\Core\DataHandling\SlugHelper;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Resource\Exception\ExistingTargetFileNameException;
use TYPO3\CMS\Core\Resource\Folder;
use TYPO3\CMS\Core\Resource\Index\FileIndexRepository;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Object\ObjectManager;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\CMS\Extbase\Service\CacheService;

abstract class AbstractImportService extends OriginalImportService implements ImportProviderInterface, ImportServiceInterface
{
    public const IMPORT_ID = 'newssync_unknown';
    public const PRIORITY = 0;

    /**
     * @var NewsRepository
     */
    protected $newsRepository = null;

    public function injectNewsRepository(NewsRepository $newsRepository)
    {
        $this->newsRepository = $newsRepository;
    }

    /**
     * @param News $news
     * @param $uri
     * @throws ExistingTargetFileNameException
     */
    protected function addFalMediaByUri(\Fourviewture\Newssync\Domain\Model\SyncConfiguration $syncConfiguration, News $news, $uri): void
    {
        $newFile = $this->getFileByContent($syncConfiguration, $uri);

        foreach($news->getFalMedia() as $media) {
            if ($media instanceof FileReference) {
                if ($media->getFileUid() === $newFile->getUid()); {
                    $this->log('      FalMedia already assigned');
                    return;
                }
            }
        }

        $fileReference = new FileReference();
        $fileReference->setFileUid($newFile->getUid());
        $fileReference->setShowinpreview(true);
        $news->addFalMedia($fileReference);
    }

    protected function addDownloadFilesByUri(SyncConfiguration $syncConfiguration, News $news, string $uri, ?string $forceFileName = null): void
    {
        $newFile = $this->getFileByContent($syncConfiguration, $uri, $forceFileName);

        foreach ($news->getFalRelatedFiles()->toArray() as $file) {
            if ($file instanceof FileReference) {
                if ($file->getFileUid() === $newFile->getUid()) {
                    $this->log('      FalDownload already assigned');
                    return;
                }
            } else {
                throw new \Exception(get_class($file));
            }
        }

        $fileReference = new FileReference();
        $fileReference->setFileUid($newFile->getUid());
        $fileReference->setTitle($forceFileName ?? $newFile->getName());
        $news->addFalRelatedFile($fileReference);
    }

    protected function addUri(News $news, string $uri): void
    {
        foreach ($news->getRelatedLinks()->toArray() as $link) {
            if ($link instanceof Link) {
                if ($link->getUri() === $uri) {
                    $this->log('      Uri already assigned: ' . $uri);
                    return;
                }
            }
        }

        $this->log('      Uri assigned: ' . $uri);

        $link = new Link();
        $link->setCrdate(new \DateTime());
        $link->setPid($news->getPid());
        $link->setUri($uri);
        $news->addRelatedLink($link);
    }

    public function prepareNews(SyncConfiguration $syncConfiguration, string $syncKey, string $title): News
    {
        $news = $this->newsRepository->findOneByImportSourceAndImportId(static::IMPORT_ID, $syncKey);

        if ($news === null) {
            $news = new NewsDefault();
        }

        $news->setTitle($title);
        $news->setImportSource(static::IMPORT_ID);
        $news->setImportId($syncKey);
        $news->setPid($syncConfiguration->getStoragePid());
        $news->setType($syncConfiguration->getNewsType() ?? 0);
        $news->setCrdate(new \DateTime());
        $news->setDatetime(new \DateTime());
        $news->setType($syncConfiguration->getNewsType());

        $news->setHidden($syncConfiguration->getNewsIsHiddenAfterImport());
        $news->setIstopnews($syncConfiguration->getNewsIsTopNews());

        foreach ($syncConfiguration->getCategories() as $category) {
            if (!$news->getCategories()->contains($category)) {
                $news->addCategory($category);
            }
        }

        $this->log('Working on News: ' . $news->getTitle());

        return $news;
    }

    protected function saveNews(SyncConfiguration $syncConfiguration, News $news) {
        if ($this->persistenceManager->isNewObject($news)) {
            $this->log('  Importing ' . $news->getTitle());
            $this->newsRepository->add($news);
        } else {
            $this->log('  Updating ' . $news->getTitle());
            $this->newsRepository->update($news);
        }
        $this->persistenceManager->persistAll();
        $this->log('    with key: ' . $news->getImportId() . ' to ' . $syncConfiguration->getStoragePid());
        $slug = $this->generateSlug($this->persistenceManager->getIdentifierByObject($news));
        $this->log('    with slug: ' . $slug);
    }

    public function getGroupForTca(): string
    {
        return 'News';
    }
}
