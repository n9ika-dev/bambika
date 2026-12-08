<?php
/**
 * Title: Каркас статьи блога (SEO + GEO)
 * Slug: bambika/common-article-skeleton
 * Categories: bambika-blog, bambika-common
 * Block Types: core/post-content
 * Post Types: post
 * Description: Статья по прототипу и ТЗ SEO+GEO 4.4: лид (краткий ответ) → разделы H2 → подзаголовок и список → цитата → шаги → таблица → врезка «Обратите внимание» → вывод со ссылкой на коммерческую страницу → FAQ → источники. Рубрику, автора, даты, время чтения, оглавление и «Продолжить по теме» шаблон выводит сам; обложка — «Изображение записи», подпись к ней — подпись файла в медиатеке.
 * Viewport Width: 1100
 */

// Демо-статьи блога заполняются текстом прототипа; новая статья получает подсказки в квадратных скобках.
$bambika_demo = ! empty( $GLOBALS['bambika_article_demo'] );
$t            = function ( $hint, $demo ) use ( $bambika_demo ) {
	return $bambika_demo ? $demo : $hint;
};
?>
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php echo $t( '[Лид = краткий ответ на вопрос статьи и GEO-промпт: 2–3 предложения, основной запрос — в первом предложении. Оглавление появится под этим абзацем само — из заголовков H2.]', 'Разнообразный и богатый опыт показывает, что последовательное развитие проекта помогает рассмотреть задачу с разных сторон. На этом этапе важно собрать исходную информацию, определить приоритеты и согласовать дальнейший порядок работы.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo $t( '[H2 вопросом: с чего начинается подготовка?]', 'С чего начинается подготовка' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo $t( '[Один абзац — одна мысль, до 5 строк. Термин объясняется одной фразой при первом упоминании.]', 'Повседневная практика дает возможность сравнить несколько подходов и выбрать подходящий вариант. Внимание к деталям помогает сохранить общую логику, а понятные ориентиры упрощают обсуждение промежуточных результатов.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong><?php echo $t( '[Главная мысль раздела — полужирным, одной фразой.]', 'Каждый этап подготовки связан с общей задачей проекта.' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo $t( '[Факт с числом, единицей, периодом и источником: «… — по данным [источник], [дата]».]', 'Следующий этап предполагает уточнение отдельных условий и подготовку необходимых материалов. Каждый участник процесса получает представление о своей роли, последовательности действий и ожидаемом результате.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo $t( '[H2 вопросом: что важно предусмотреть?]', 'Что важно предусмотреть' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo $t( '[H3 — подзаголовок списка]', 'Основные вопросы' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo $t( '[Пункт списка]', 'Определить исходные условия и собрать информацию о проекте.' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo $t( '[Пункт списка]', 'Сопоставить несколько вариантов и обсудить приоритеты.' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo $t( '[Пункт списка]', 'Зафиксировать договоренности и подготовить следующий шаг.' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo $t( '[Цитата эксперта или партнера сети — дословно, со ссылкой на источник.]', '«Понятный порядок действий помогает увидеть общую картину и уделить внимание деталям на каждом этапе».' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo $t( '[Имя, роль, источник]', 'Цитата из материала' ); ?></cite></blockquote>
<!-- /wp:quote -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo $t( '[H2 вопросом: в каком порядке действовать?]', 'Последовательность действий' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"is-style-steps"} -->
<ol class="wp-block-list is-style-steps"><!-- wp:list-item -->
<li><?php echo $t( '[Шаг: глагол + результат]', 'Соберите исходные данные и определите цель.' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo $t( '[Шаг: глагол + результат]', 'Обсудите варианты, сроки и состав необходимых работ.' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo $t( '[Шаг: глагол + результат]', 'Проверьте готовность материалов и согласуйте дальнейшие действия.' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php echo $t( '[Связка с следующим разделом — одна-две фразы.]', 'Таким образом, продуманная организация работы создает основу для дальнейших решений. По мере появления новой информации первоначальный план можно уточнять, сохраняя внимание к основным задачам и потребностям участников.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo $t( '[H2 вопросом: как сравнить варианты?]', 'Как сравнить варианты' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table><thead><tr><th scope="col">Критерий</th><th scope="col"><?php echo $t( '[Вариант 1]', 'Первый вариант' ); ?></th><th scope="col"><?php echo $t( '[Вариант 2]', 'Второй вариант' ); ?></th></tr></thead><tbody><tr><th scope="row">Подготовка</th><td><?php echo $t( '[…]', 'Описание подхода' ); ?></td><td><?php echo $t( '[…]', 'Описание подхода' ); ?></td></tr><tr><th scope="row">Сроки</th><td><?php echo $t( '[…]', 'Ориентир по этапам' ); ?></td><td><?php echo $t( '[…]', 'Ориентир по этапам' ); ?></td></tr><tr><th scope="row">Результат</th><td><?php echo $t( '[…]', 'Ожидаемый результат' ); ?></td><td><?php echo $t( '[…]', 'Ожидаемый результат' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo $t( '[Подпись: регион и дата данных, источник]', 'Сравнение подходов — пример оформления таблицы' ); ?></figcaption></figure>
<!-- /wp:table -->

<!-- wp:group {"className":"is-style-callout","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-callout"><!-- wp:paragraph -->
<p><strong>Обратите внимание</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo $t( '[Предупреждение или частая ошибка — 1–2 предложения.]', 'Исходные условия помогают определить порядок работы. К отдельным вопросам можно вернуться после уточнения деталей.' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-summary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-summary"><!-- wp:heading -->
<h2 class="wp-block-heading">Краткий вывод</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo $t( '[Вывод не пересказывает текст, а дает следующий шаг.]', 'Разнообразный и богатый опыт показывает, что последовательное развитие проекта помогает рассмотреть задачу с разных сторон. На этом этапе важно собрать исходную информацию, определить приоритеты и согласовать дальнейший порядок работы.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-note"} -->
<p class="is-style-note"><?php echo $t( '[Примечание к тексту, если нужно; иначе удалить абзац.]', 'Дополнительное пояснение или примечание к основному тексту.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo bambika_url( '/franchise/' ); ?>"><?php echo $t( '[Анкор коммерческой страницы по теме — ТЗ 4.4]', 'Подробнее о франшизе' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Частые вопросы</h2>
<!-- /wp:heading -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo $t( '[Вопрос 1?]', 'С чего начать подготовку?' ); ?></summary><!-- wp:paragraph -->
<p><?php echo $t( '[Ответ в первом предложении.]', 'С исходных данных: цели проекта, условий и сроков. Остальные решения опираются на них.' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo $t( '[Вопрос 2?]', 'Можно ли менять план по ходу работы?' ); ?></summary><!-- wp:paragraph -->
<p><?php echo $t( '[Ответ в первом предложении.]', 'Да. План уточняют по мере появления новой информации, сохраняя основные задачи.' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-faq"} -->
<details class="wp-block-details is-style-faq"><summary><?php echo $t( '[Вопрос 3?]', 'Как сравнить несколько вариантов?' ); ?></summary><!-- wp:paragraph -->
<p><?php echo $t( '[Ответ в первом предложении.]', 'По одинаковым критериям: подготовка, сроки и ожидаемый результат, — как в таблице выше.' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Источники</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"article-sources"} -->
<ul class="wp-block-list article-sources"><!-- wp:list-item -->
<li><span class="tbd">[ЗАПРОСИТЬ: название документа или публикации, ссылка на оригинал, дата проверки]</span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
