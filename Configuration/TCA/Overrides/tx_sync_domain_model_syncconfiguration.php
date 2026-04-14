<?php

$GLOBALS['TCA']['tx_sync_domain_model_syncconfiguration'] = array_replace_recursive(
    $GLOBALS['TCA']['tx_sync_domain_model_syncconfiguration'],
    [
        'types' => [
            'Fourviewture\Newssync\Services\Provider\JsonImportService' => [
                'showitem' => 'sys_language_uid,--palette--,l10n_parent,l10n_diffsource,provider,hidden,title,uri,processingfolder,storage_pid,description,--div--;News,news_type,news_is_hidden_after_import,news_is_top_news,categories,--div--;Cache,auto_clear_cache_for_plugin,clear_cache_pages,--div--;Sync Log,lastsync,lastsynclog,--div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.access,starttime,endtime'
            ],
            'Fourviewture\Newssync\Services\Provider\RssImportService' => [
                'showitem' => 'sys_language_uid,--palette--,l10n_parent,l10n_diffsource,provider,hidden,title,uri,processingfolder,storage_pid,description,--div--;News,news_type,news_is_hidden_after_import,news_is_top_news,categories,--div--;Cache,auto_clear_cache_for_plugin,clear_cache_pages,--div--;Sync Log,lastsync,lastsynclog,--div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.access,starttime,endtime'
            ]
        ],
        'columns' => [
            'news_type' => $GLOBALS['TCA']['tx_news_domain_model_news']['columns']['type'],
            'news_is_hidden_after_import' => [
                'exclude' => 1,
                'label' => 'LLL:EXT:sync/Resources/Private/Language/locallang_db.xlf:tx_newssync_domain_model_syncconfiguration.news_is_hidden_after_import',
                'config' => ['type' => 'check', 'default' => 0]
            ],
            'news_is_top_news' => [
                'exclude' => 1,
                'label' => 'LLL:EXT:sync/Resources/Private/Language/locallang_db.xlf:tx_newssync_domain_model_syncconfiguration.news_is_top_news',
                'config' => ['type' => 'check', 'default' => 0]
            ],

        ]
    ]
);
