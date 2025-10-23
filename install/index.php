<?php
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Loader;
use Bitrix\Main\Application;

Loc::loadMessages(__FILE__);

class yungpluxury_smartprocbutton extends CModule
{
    public function __construct()
    {
        $this->MODULE_ID = 'yungpluxury.smartprocbutton';

        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'] ?? '1.0.0';
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'] ?? '2025-10-05 00:00:00';
        $this->MODULE_NAME = Loc::getMessage('TEST_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('TEST_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = 'yungpluxury';
        $this->PARTNER_URI = 'https://github.com/yungpluxury';
    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallEvents();
        $this->InstallFiles();
        return true;
    }

    public function DoUninstall()
    {
        $this->UnInstallFiles();
        $this->UnInstallEvents();
        ModuleManager::unRegisterModule($this->MODULE_ID);
        return true;
    }

    public function InstallEvents()
    {
        RegisterModuleDependences('main', 'OnProlog', $this->MODULE_ID, 'Yungpluxury\\Smartprocbutton\\EventHandlers', 'onProlog');
        return true;
    }

    public function UnInstallEvents()
    {
        UnRegisterModuleDependences('main', 'OnProlog', $this->MODULE_ID, 'Yungpluxury\\Smartprocbutton\\EventHandlers', 'onProlog');
        return true;
    }

    public function InstallFiles()
    {
        return true;
    }

    public function UnInstallFiles()
    {
        return true;
    }
}


