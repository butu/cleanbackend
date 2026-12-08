<?php

declare(strict_types=1);

defined('TYPO3') or die();

// First position on purpose: users without a stored theme see the first item as
// selected, so saving their settings would otherwise silently switch them to "fresh".
array_unshift(
    $GLOBALS['TCA']['be_users']['columns']['user_settings']['columns']['theme']['config']['items'],
    [
        'label' => 'LLL:EXT:clean_backend/Resources/Private/Language/locallang.xlf:theme.clean',
        'value' => 'clean',
    ],
    [
        'label' => 'LLL:EXT:clean_backend/Resources/Private/Language/locallang.xlf:theme.cleanFocus',
        'value' => 'clean-focus',
    ]
);
