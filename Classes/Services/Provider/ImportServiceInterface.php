<?php

namespace Fourviewture\Newssync\Services\Provider;

use FourViewture\Sync\Domain\Model\SyncConfiguration;
use GeorgRinger\News\Domain\Repository\NewsRepository;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;

use FourViewture\Sync\Services\Provider\ImportProviderInterface as OriginalImportServiceInterface;

/**
 * @deprecated
 */
interface ImportServiceInterface extends OriginalImportServiceInterface
{

}
