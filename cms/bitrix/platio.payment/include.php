<?php

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses('platio.payment', [
    'Platio\\Payment\\PaySystem\\PlatioHandler' => 'lib/PaySystem/PlatioHandler.php',
    'Platio\\Payment\\Api\\PlatioApi' => 'lib/Api/PlatioApi.php',
]);
