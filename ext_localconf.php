<?php

declare(strict_types=1);

defined('TYPO3') or die();

// All rules are scoped to [data-theme=clean], so loading the stylesheet globally
// leaves users on the core themes untouched.
$GLOBALS['TYPO3_CONF_VARS']['BE']['stylesheets']['clean_backend'] = 'EXT:clean_backend/Resources/Public/Css/';
