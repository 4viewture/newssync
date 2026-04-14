<?php

namespace Fourviewture\Newssync\Services;

use Fourviewture\Newssync\Domain\Model\SyncConfiguration;
use Fourviewture\Newssync\Services\Exception\SyncException;
use Fourviewture\Newssync\Services\Provider\AbstractImportService;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Object\ObjectManager;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use FourViewture\Sync\Services\ImportService as OriginalImportService;


/**
 * Class ImportService
 * @package Fourviewture\Newssync\Services
 * @singleton
 * @deprecated
 */
class ImportService extends OriginalImportService
{
}
