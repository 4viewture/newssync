<?php

namespace Fourviewture\Newssync\Services\Provider;

use FourViewture\Sync\Services\Provider\ImportProviderInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('4viewture.sync.provider')]
class JsonImportService extends AbstractImportService implements ImportProviderInterface
{
    public const IMPORT_ID = 'newssync_json_import';
}
