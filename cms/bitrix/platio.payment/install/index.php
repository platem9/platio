<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadMessages(__FILE__);

class platio_payment extends CModule
{
    public $MODULE_ID = 'platio.payment';
    public $MODULE_VERSION = '1.0.0';
    public $MODULE_VERSION_DATE = '2025-01-01';
    public $MODULE_NAME = 'Platio Payment';
    public $MODULE_DESCRIPTION = 'Модуль оплаты через Platio';
    public $PARTNER_NAME = 'Platio';
    public $PARTNER_URI = 'https://platio.by';

    public function __construct()
    {
        $arModuleVersion = [];

        include __DIR__ . '/version.php';

        if (is_array($arModuleVersion) && array_key_exists('VERSION', $arModuleVersion)) {
            $this->MODULE_VERSION = $arModuleVersion['VERSION'];
            $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        }
    }

    public function DoInstall(): void
    {
        ModuleManager::registerModule($this->MODULE_ID);
    }

    public function DoUninstall(): void
    {
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }
}
