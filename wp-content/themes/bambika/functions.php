<?php
/**
 * Bambika-Club — функции темы.
 *
 * Структура:
 *  inc/setup.php      — поддержка возможностей, подключение стилей и скриптов, стили блоков, категории паттернов
 *  inc/options.php    — контакты и реквизиты (Внешний вид → Настроить → Контакты Bambika)
 *  inc/menus.php      — дерево меню для шапки и подвала
 *  inc/media.php      — изображения темы в медиатеке и разметка блока «Изображение» для паттернов
 *  inc/lead.php       — заявки: тип записи, REST-обработчик, письмо менеджеру
 *  inc/blocks.php     — собственные блоки «Форма заявки», «Хлебные крошки», «Калькулятор модели», «Контакт из настроек»
 *  inc/demo.php       — первичное наполнение: страницы из паттернов, меню, главная
 *  inc/seo.php        — SEO и GEO по ТЗ: мета-теги, OG, JSON-LD, robots.txt, sitemap, Метрика, редиректы
 *  inc/migrate.php    — перенос уже созданных страниц на адреса и мета-теги из ТЗ
 */

defined( 'ABSPATH' ) || exit;

define( 'BAMBIKA_VERSION', '1.4.3' );

require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/options.php';
require_once __DIR__ . '/inc/menus.php';
require_once __DIR__ . '/inc/media.php';
require_once __DIR__ . '/inc/lead.php';
require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/demo.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/security.php';
require_once __DIR__ . '/inc/migrate.php';
require_once __DIR__ . '/inc/blog.php';
