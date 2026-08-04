<?php
/**
 * Sitemap Market – установка: добавление ссылки на карту сайта в robots.txt
 *
 * Этот файл выполняется при установке плагина через админку Cotonti.
 * Он автоматически находит текущий файл robots.txt, удаляет из него все
 * старые упоминания sitemap-market.xml (если они были) и добавляет одну
 * актуальную строку `Sitemap: https://вашсайт/sitemap-market.xml`.
 *
 * Filename:    plugins/sitemap_market/setup/sitemap_market.install.php
 * Plugin URI:  https://abuyfile.com/ru/market/cotonti/plugs/sitemap-market-xml-i18n
 * Support:     https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:      https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 *
 * Date:       Aug 3, 2026
 * @package    sitemap_market
 * @version    1.0.1
 * @author     webitproff
 * @copyright  Copyright (c) webitproff 2026 | https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 * @license    BSD
 */

defined('COT_CODE') or die('Wrong URL');

// Путь к robots.txt относительно корня сайта
$robotsFile = './robots.txt';

// Проверяем, что файл существует и доступен для записи
if (file_exists($robotsFile) && is_writable($robotsFile)) {
    // Читаем текущее содержимое robots.txt построчно
    $lines = file($robotsFile);
    $newLines = [];

    // Собираем URL для добавления
    $baseUrl = rtrim(Cot::$cfg['mainurl'], '/');

    // Проверяем, работают ли ЧПУ через URLEditor
    $handyEnabled = cot_plugin_active('urleditor') 
        && !empty(Cot::$cfg['plugin']['urleditor']['preset']) 
        && Cot::$cfg['plugin']['urleditor']['preset'] !== 'none';

    if ($handyEnabled) {
        // ЧПУ включены — добавляем красивые ссылки
        $sitemapLinks = [
            $baseUrl . '/index.php?r=sitemap_market',              // основная карта
            $baseUrl . '/index.php?r=sitemap_market&a=index',      // индекс
            $baseUrl . '/sitemap-market.xml',
            $baseUrl . '/sitemap-market-index.xml',
        ];
    } else {
        // ЧПУ отключены — добавляем только прямые ссылки
        $sitemapLinks = [
            $baseUrl . '/index.php?r=sitemap_market',              // основная карта
            $baseUrl . '/index.php?r=sitemap_market&a=index',      // индекс
        ];
    }

    // Удаляем все старые строки, содержащие sitemap-market или sitemap_market
    foreach ($lines as $line) {
        if (stripos($line, 'sitemap-market') === false && stripos($line, 'sitemap_market') === false) {
            $newLines[] = $line;
        }
    }

    // Добавляем новые строки Sitemap
    foreach ($sitemapLinks as $url) {
        $newLines[] = "\nSitemap: " . $url . "\n";
    }

    // Записываем обновлённое содержимое обратно в robots.txt
    file_put_contents($robotsFile, implode('', $newLines));
}
