<?php
/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgSimpleAcc module for xoops
 *
 * @copyright      2026 XOOPS Project (https://xooops.org)
 * @license        GPL 2.0 or later
 * @package        wgsimpleacc
 * @author         Goffy - XOOPS Development Team - Email:<webmaster@wedega.com> - Website:<https://xoops.wedega.com>
 */


use Xoops\ModuleTools\Common;

require_once \dirname(__DIR__) . '/preloads/autoloader.php';
require_once __DIR__ . '/header.php';

// Template Index
$templateMain = 'wgsimpleacc_admin_index.tpl';

// Count elements
$countTransactions = $transactionsHandler->getCount();
$countTrahistories = $trahistoriesHandler->getCount();
$countAssets = $assetsHandler->getCount();
$countFiles = $filesHandler->getCount();
$countFilhistories = $filhistoriesHandler->getCount();
$countAccounts = $accountsHandler->getCount();
$countAllocations = $allocationsHandler->getCount();
$countCurrencies = $currenciesHandler->getCount();
$countTaxes = $taxesHandler->getCount();
$countBalances = $balancesHandler->getCount();
$countTratemplates = $tratemplatesHandler->getCount();
$countOuttemplates = $outtemplatesHandler->getCount();
$countClients = $clientsHandler->getCount();
$countProcessings = $processingHandler->getCount();

// InfoBox Statistics
$adminObject->addInfoBox(\_AM_WGSIMPLEACC_STATISTICS);
// Info elements
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_TRANSACTIONS . '</label>', $countTransactions));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_TRAHISTORIES . '</label>', $countTrahistories));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_ASSETS . '</label>', $countAssets));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_FILES . '</label>', $countFiles));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_FILHISTORIES . '</label>', $countFilhistories));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_ACCOUNTS . '</label>', $countAccounts));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_ALLOCATIONS . '</label>', $countAllocations));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_CURRENCIES . '</label>', $countCurrencies));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_TAXES . '</label>', $countTaxes));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_BALANCES . '</label>', $countBalances));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_TRATEMPLATES . '</label>', $countTratemplates));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_OUTTEMPLATES . '</label>', $countOuttemplates));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_CLIENTS . '</label>', $countClients));
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGSIMPLEACC_THEREARE_PROCESSING . '</label>', $countProcessings));
// Upload Folders
$configurator = new Common\Configurator($helper->path());
if ($configurator->uploadFolders && \is_array($configurator->uploadFolders)) {
    foreach (\array_keys($configurator->uploadFolders) as $i) {
        $folder[] = $configurator->uploadFolders[$i];
    }
}
// Uploads Folders Created
foreach (\array_keys($folder) as $i) {
    $adminObject->addConfigBoxLine($folder[$i], 'folder');
    $adminObject->addConfigBoxLine([$folder[$i], '777'], 'chmod');
}

/*
if (!\is_dir(\XOOPS_ROOT_PATH . '/modules/wgphpoffice')) {
    $adminObject->addConfigBoxLine('<span style="color:#ff0000;"><img src="' . $pathIcon16 . '/0.png" alt="!">' . \_AM_WGSIMPLEACC_ERROR_NO_WGPHPOFFICE . '</span>', 'default');
}
$adminObject->addConfigBoxLine('wgphpoffice', 'module');
*/

// Render Index
$GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('index.php'));
// Test Data
if ($helper->getConfig('displaySampleButton')) {
    \xoops_loadLanguage('admin/modulesadmin', 'system');
    require_once \dirname(__DIR__) . '/testdata/index.php';
    $adminObject->addItemButton(\constant('_CO_WGSIMPLEACC_ADD_SAMPLEDATA'), '__DIR__ . /../../testdata/index.php?op=load');
    $adminObject->addItemButton(\constant('_CO_WGSIMPLEACC_SAVE_SAMPLEDATA'), '__DIR__ . /../../testdata/index.php?op=save');
//    $adminObject->addItemButton(\constant('_CO_WGSIMPLEACC_EXPORT_SCHEMA'), '__DIR__ . /../../testdata/index.php?op=exportschema', 'add');
    $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
}
$GLOBALS['xoopsTpl']->assign('index', $adminObject->renderIndex());
// End Test Data
require_once __DIR__ . '/footer.php';
