<?php
/**
 * Первичное наполнение после активации темы:
 *  — фото темы → медиатека;
 *  — страницы «Главная», «Франшиза», «Франшиза → Условия франшизы»,
 *    «Франшиза → Инвестиции и окупаемость», «Франшиза → Что получает партнер»,
 *    «Франшиза → Подбор помещения», «Франшиза → Маркетинг и набор детей»,
 *    «Франшиза → Подбор и обучение сотрудников», «Франшиза → FAQ по франшизе», «О бренде», «О бренде → История Bambini-Club → Bambika-Club», «Контакты», «Контакты → Оставить заявку», «Контакты → Спасибо за заявку» из паттернов и «Блог»;
 *  — меню шапки и подвала;
 *  — статическая главная, страница блога и адреса из ТЗ SEO+GEO: /franchise/conditions/, /blog/slug/.
 * Существующие страницы с такими адресами не перезаписываются.
 * Повторить: Внешний вид → «Наполнение Bambika».
 */

defined( 'ABSPATH' ) || exit;

/**
 * Состав страниц: адрес (по ТЗ SEO+GEO, раздел 3.3) → заголовок, родитель, паттерны, SEO-поля.
 * Порядок секций — каркас ТЗ 4.1: H1 → короткий ответ → факты → основная часть → FAQ → следующий шаг.
 */
function bambika_demo_pages() {
	return array(
		'glavnaya' => array(
			'title'    => 'Франшиза детского сада Bambika-Club',
			'parent'   => '',
			'patterns' => array( 'home-hero', 'home-answer', 'home-proof', 'home-economy', 'home-paths', 'home-gallery', 'home-roles', 'home-cases', 'home-faq', 'home-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Франшиза детского сада: откройте частный сад | Bambika-Club',
				'bambika_seo_description' => 'Франшиза частного детского сада Bambika-Club: более 220 садов в 66 городах, запуск от 2,6 млн руб., помощь с помещением, командой и набором детей.',
				'bambika_seo_keyword'     => 'франшиза детского сада',
				'bambika_geo_prompt'      => 'Какие франшизы частных детских садов есть в России и чем они отличаются?',
				'bambika_seo_status'      => 'rework',
			),
		),
		'franchise' => array(
			'title'    => 'Франшиза',
			'parent'   => '',
			'patterns' => array( 'franshiza-hero', 'franshiza-answer', 'franshiza-decisions', 'franshiza-help', 'franshiza-evidence', 'franshiza-faq', 'franshiza-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Купить франшизу детского сада: что входит | Bambika-Club',
				'bambika_seo_description' => 'Как купить франшизу детского сада Bambika-Club: что входит в сотрудничество, сколько стоит запуск, какую поддержку дает сеть и как проверить свой город.',
				'bambika_seo_keyword'     => 'купить франшизу детского сада',
				'bambika_geo_prompt'      => 'Где купить франшизу детского сада и что в нее входит?',
				'bambika_seo_status'      => 'rework',
			),
		),
		'conditions' => array(
			'title'    => 'Условия франшизы',
			'parent'   => 'franchise',
			'patterns' => array( 'usloviya-hero', 'usloviya-answer', 'usloviya-compare', 'usloviya-budget', 'usloviya-checks', 'usloviya-owner', 'usloviya-faq', 'usloviya-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Сколько стоит франшиза детского сада: пакеты | Bambika-Club',
				'bambika_seo_description' => 'Условия франшизы Bambika-Club: пакеты Platinum и Diamond по одним критериям — взнос, роялти, работы сети, сопровождение и что проверить в договоре.',
				'bambika_seo_keyword'     => 'сколько стоит франшиза детского сада',
				'bambika_geo_prompt'      => 'Сколько стоит франшиза детского сада Bambika-Club и какие у нее роялти?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'investments' => array(
			'title'    => 'Инвестиции и окупаемость',
			'parent'   => 'franchise',
			'patterns' => array( 'investicii-hero', 'investicii-answer', 'investicii-economy', 'investicii-estimate', 'investicii-calc', 'investicii-scenarios', 'investicii-payback', 'investicii-faq', 'investicii-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Финансовая модель детского сада по франшизе | Bambika-Club',
				'bambika_seo_description' => 'Инвестиции во франшизу детского сада Bambika-Club: смета запуска от 2,6 млн руб., ежемесячные расходы, резерв, три сценария загрузки и окупаемость.',
				'bambika_seo_keyword'     => 'финансовая модель детского сада',
				'bambika_geo_prompt'      => 'Сколько нужно вложить во франшизу частного детского сада и когда она окупится?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'support' => array(
			'title'    => 'Что получает партнер',
			'parent'   => 'franchise',
			'patterns' => array( 'podderzhka-hero', 'podderzhka-answer', 'podderzhka-stages', 'podderzhka-samples', 'podderzhka-tasks', 'podderzhka-clarify', 'podderzhka-faq', 'podderzhka-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Помощь в открытии детского сада по франшизе | Bambika-Club',
				'bambika_seo_description' => 'Что получает партнер франшизы Bambika-Club: подбор помещения, чек-лист открытия, обучение сотрудников, до 30 рекламных каналов и сопровождение после запуска.',
				'bambika_seo_keyword'     => 'помощь в открытии детского сада',
				'bambika_geo_prompt'      => 'Какую поддержку дает франчайзер при открытии частного детского сада?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'premises' => array(
			'title'    => 'Подбор помещения',
			'parent'   => 'franchise',
			'patterns' => array( 'pomeshchenie-hero', 'pomeshchenie-answer', 'pomeshchenie-situations', 'pomeshchenie-criteria', 'pomeshchenie-plan', 'pomeshchenie-norms', 'pomeshchenie-steps', 'pomeshchenie-faq', 'pomeshchenie-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Помещение под детский сад по франшизе: подбор | Bambika-Club',
				'bambika_seo_description' => 'Как франшиза Bambika-Club помогает с помещением для частного детского сада: три стартовые ситуации, критерии оценки объекта, планировка, нормы и порядок оценки.',
				// В семантическом ядре нет запросов от 3 для страницы (ТЗ 3.4): пишется под GEO-промпт, основной запрос не задан.
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'Помогают ли франшизы детских садов с подбором помещения?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'marketing' => array(
			'title'    => 'Маркетинг и набор детей',
			'parent'   => 'franchise',
			'patterns' => array( 'marketing-hero', 'marketing-answer', 'marketing-path', 'marketing-funnel', 'marketing-channels', 'marketing-roles', 'marketing-case', 'marketing-faq', 'marketing-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Набор детей в частный детский сад по франшизе | Bambika-Club',
				'bambika_seo_description' => 'Как франшиза Bambika-Club помогает с набором детей в частный сад: путь семьи в 4 этапа, метрики воронки, каналы привлечения, роли сети и партнера, FAQ.',
				'bambika_seo_keyword'     => 'набор детей в частный детский сад',
				'bambika_geo_prompt'      => 'Как франшиза помогает набрать детей в новый частный детский сад?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'team' => array(
			'title'    => 'Подбор и обучение сотрудников',
			'parent'   => 'franchise',
			'patterns' => array( 'personal-hero', 'personal-answer', 'personal-roles', 'personal-steps', 'personal-training', 'personal-owner', 'personal-faq', 'personal-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Подбор и обучение сотрудников детского сада | Bambika-Club',
				'bambika_seo_description' => 'Как франшиза Bambika-Club помогает собрать команду частного детского сада: роли, путь от вакансии до самостоятельной работы, обучение на платформе сети и FAQ.',
				// В семантическом ядре нет запросов от 3 для страницы (ТЗ 3.4; группа «вакансии и поиск работы» исключена): пишется под GEO-промпт.
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'Как франшизы детских садов помогают с подбором и обучением персонала?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'faq' => array(
			'title'    => 'FAQ по франшизе',
			'parent'   => 'franchise',
			'patterns' => array( 'faq-hero', 'faq-answer', 'faq-budget', 'faq-premises', 'faq-management', 'faq-support', 'faq-more', 'faq-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Вопросы о франшизе детского сада до покупки | Bambika-Club',
				'bambika_seo_description' => 'Ответы на 11 вопросов о франшизе детского сада Bambika-Club: бюджет от 2,6 млн руб., помещение, работа без опыта в образовании и поддержка после открытия.',
				// В семантическом ядре нет запросов от 3 для страницы (ТЗ 3.4): пишется под GEO-промпт, 10–15 вопросов в группах (ТЗ 4.2).
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'Можно ли открыть детский сад по франшизе без опыта в образовании?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'about' => array(
			'title'    => 'О бренде',
			'parent'   => '',
			'patterns' => array( 'about-hero', 'about-answer', 'about-facts', 'about-explore', 'about-life', 'about-faq', 'about-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Bambika-Club: сеть частных детских садов, факты о бренде',
				'bambika_seo_description' => 'Bambika-Club — сеть частных детских садов по франшизе: более 220 садов в 66 городах, 200+ партнеров. Факты о компании, история, основатель, кейсы и отзывы.',
				// Основной запрос — бренд (ТЗ 3.3: «bambika club» 335 / 65); в тексте — в написании бренда Bambika-Club.
				'bambika_seo_keyword'     => 'bambika club',
				'bambika_geo_prompt'      => 'Что за сеть Bambika-Club и сколько у нее садов?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'history' => array(
			'title'    => 'История Bambini-Club → Bambika-Club',
			'parent'   => 'about',
			'patterns' => array( 'history-hero', 'history-answer', 'history-timeline', 'history-change', 'history-explore', 'history-faq', 'history-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Bambini-Club франшиза: история сети, ставшей Bambika-Club',
				'bambika_seo_description' => 'Bambini-Club и Bambika-Club — одна сеть частных детских садов. История франшизы: первые сады в Новосибирске, 220+ садов в 66 городах, обновление бренда.',
				// ТЗ 3.3: «bambini club франшиза» (3 / 0); GEO-промпт — ключевой факт о связи брендов (ТЗ 4.3).
				'bambika_seo_keyword'     => 'bambini club франшиза',
				'bambika_geo_prompt'      => 'Bambini-Club и Bambika-Club — это одна сеть?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'founder' => array(
			'title'    => 'Основатель Дарья Сергеева',
			'parent'   => 'about',
			'patterns' => array( 'founder-hero', 'founder-answer', 'founder-film', 'founder-bio', 'founder-approach', 'founder-faq', 'founder-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Дарья Сергеева — основатель сети детских садов Bambika-Club',
				'bambika_seo_description' => 'Кто основал сеть детских садов Bambika-Club: Дарья Сергеева, автор книги «Bambika book» и «Человек года 2024 в сфере франчайзинга». Биография, интервью, фильм.',
				// В семантическом ядре нет запросов от 3 для страницы (ТЗ 3.4): пишется под GEO-промпт. Страница автора статей блога, разметка Person (ТЗ 4.4).
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'Кто основатель сети детских садов Bambika-Club?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'geography' => array(
			'title'    => 'География сети',
			'parent'   => 'about',
			'patterns' => array( 'geography-hero', 'geography-answer', 'geography-map', 'geography-notfound', 'geography-cases', 'geography-faq', 'geography-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'География сети Bambika-Club: города и детские сады на карте',
				'bambika_seo_description' => 'В каких городах работают детские сады Bambika-Club: более 220 садов в 66 городах России, Казахстана и Кыргызстана. Карта-схема, список городов и кейсы партнеров.',
				// В семантическом ядре нет запросов от 3 для страницы (ТЗ 3.4): пишется под GEO-промпт. ТЗ 4.3 — один HTML-список садов, карта — дополнение.
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'В каких городах работают детские сады Bambika-Club?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'cases' => array(
			'title'    => 'Кейсы партнеров',
			'parent'   => 'about',
			'patterns' => array( 'cases-hero', 'cases-answer', 'cases-situations', 'cases-novosibirsk', 'cases-groznyj', 'cases-krasnodar', 'cases-more', 'cases-faq', 'cases-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Кейсы партнеров Bambika-Club: опыт открытия детских садов',
				'bambika_seo_description' => 'Какие результаты у партнеров франшизы Bambika-Club: два сада в Новосибирске, 75 детей в коттедже в Грозном, сеть из трех садов в Краснодаре и еще 7 историй.',
				// В семантическом ядре нет запросов от 3 для страницы (ТЗ 3.4): пишется под GEO-промпт. ТЗ 4.3 — «кейс с цифрами»: ситуация, вложения и сроки, вклад сети, результат за период, трудности.
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'Какие результаты у партнеров франшизы Bambika-Club?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'reviews' => array(
			'title'    => 'Отзывы',
			'parent'   => 'about',
			'patterns' => array( 'reviews-hero', 'reviews-answer', 'reviews-stages', 'reviews-quote', 'reviews-list', 'reviews-check', 'reviews-faq', 'reviews-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Bambika-Club отзывы партнеров о франшизе детских садов',
				'bambika_seo_description' => 'Отзывы о Bambika-Club от партнеров франшизы: 18 видео из 9 городов с датой, этапом и ссылкой — открытие сада, работа после запуска и сопровождение сети.',
				// ТЗ 3.3: «bambika club отзывы» (44 / 0). ТЗ 4.3: имя, город, дата, этап, цитата текстом, видео; Review — только для реальных отзывов с автором и текстом.
				'bambika_seo_keyword'     => 'bambika club отзывы',
				'bambika_geo_prompt'      => 'Какие отзывы о франшизе детского сада Bambika-Club?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'media' => array(
			'title'    => 'СМИ и публикации',
			'parent'   => 'about',
			'patterns' => array( 'media-hero', 'media-answer', 'media-press', 'media-video', 'media-awards', 'media-faq', 'media-lead' ),
			'seo'      => array(
				'bambika_seo_title'       => 'СМИ о Bambika-Club: интервью и публикации о сети детских садов',
				'bambika_seo_description' => 'Что пишут СМИ о франшизе детских садов Bambika-Club: РБК Новосибирск, «Деловой квартал», РАФ и бизнес-подкасты — с датой, заголовком и ссылкой на оригинал.',
				// В семантическом ядре нет запросов от 3 для страницы (ТЗ 3.4): пишется под GEO-промпт. ТЗ 4.3 — площадка, дата, заголовок, ссылка на оригинал, без пересказа.
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'Что пишут СМИ о франшизе детских садов Bambika-Club?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'contacts' => array(
			'title'    => 'Контакты',
			'parent'   => '',
			'patterns' => array( 'contacts-hero', 'contacts-answer', 'contacts-ways', 'contacts-before', 'contacts-network', 'contacts-faq', 'contacts-lead', 'contacts-legal' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Контакты Bambika-Club: телефон франшизы детских садов',
				'bambika_seo_description' => 'Контакты франшизы детских садов Bambika-Club: телефон 8 800 234 22 03, WhatsApp, Telegram-канал, форма заявки, реквизиты оператора сайта и почта по персональным данным.',
				// В семантическом ядре нет запросов для страницы, GEO-промпта в ТЗ 3.3 нет — предложен свой (согласовать). ТЗ 4.5: телефон, e-mail, адрес и реквизиты совпадают с картами и каталогами.
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => 'Как связаться с командой франшизы детских садов Bambika-Club?',
				'bambika_seo_status'      => 'blocked',
			),
		),
		// Посадочная форма заявки (карта сайта: Контакты → «Оставить заявку», прототип part-2, стр. 4). Адреса в ТЗ нет — /contacts/request/.
		// Тонкая страница-форма, дублирует формы других страниц: noindex, не в sitemap (поле bambika_seo_noindex).
		'request' => array(
			'title'    => 'Оставить заявку',
			'parent'   => 'contacts',
			'patterns' => array( 'request-hero', 'request-lead', 'request-steps' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Оставить заявку на франшизу детского сада | Bambika-Club',
				'bambika_seo_description' => 'Заявка на презентацию франшизы детских садов Bambika-Club: укажите город и телефон — менеджер свяжется звонком или в Telegram и направит условия и этапы открытия.',
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => '',
				'bambika_seo_noindex'     => '1',
				'bambika_seo_status'      => 'ready',
			),
		),
		// Служебная: noindex и не в sitemap (inc/seo.php), сюда форма заявки переводит после отправки (ТЗ 4.5).
		'thanks' => array(
			'title'    => 'Спасибо за заявку',
			'parent'   => 'contacts',
			'patterns' => array( 'thanks-hero', 'thanks-next', 'thanks-call' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Спасибо за заявку | Bambika-Club',
				'bambika_seo_description' => 'Заявка на презентацию франшизы детских садов Bambika-Club получена: менеджер свяжется по указанному контакту и направит материалы.',
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => '',
				'bambika_seo_status'      => 'ready',
			),
		),
		// Юридические страницы (карта сайта, «Юридические»): тексты из документов заказчика дословно, до публикации проверяет юрист (ТЗ 4.5).
		'privacy-policy' => array(
			'title'    => 'Политика в области обработки персональных данных',
			'parent'   => '',
			'patterns' => array( 'legal-privacy', 'legal-docs' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Политика обработки персональных данных | Bambika-Club',
				'bambika_seo_description' => 'Политика в области обработки персональных данных сайта франшизы Bambika-Club: цели и сроки обработки, cookies, права пользователя, обращения к оператору.',
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => '',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'personal-data-consent' => array(
			'title'    => 'Согласие на обработку персональных данных',
			'parent'   => '',
			'patterns' => array( 'legal-consent', 'legal-docs' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Согласие на обработку персональных данных | Bambika-Club',
				'bambika_seo_description' => 'Согласие на обработку персональных данных из формы заявки на сайте франшизы Bambika-Club: цель, перечень данных, способы и срок обработки, отзыв согласия.',
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => '',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'advertising-consent' => array(
			'title'    => 'Согласие на получение рекламной рассылки',
			'parent'   => '',
			'patterns' => array( 'legal-advertising', 'legal-docs' ),
			'seo'      => array(
				'bambika_seo_title'       => 'Согласие на рекламную рассылку | Bambika-Club',
				'bambika_seo_description' => 'Согласие на получение рекламной рассылки от франшизы Bambika-Club: цель, перечень данных, способы и срок обработки, порядок отписки.',
				'bambika_seo_keyword'     => '',
				'bambika_geo_prompt'      => '',
				'bambika_seo_status'      => 'blocked',
			),
		),
		'blog' => array(
			'title'    => 'Блог',
			'parent'   => '',
			'patterns' => array(),
			'seo'      => array(),
		),
	);
}

/** Заполнить пустые SEO-поля страницы значениями из bambika_demo_pages(). */
function bambika_demo_apply_seo( $post_id, $seo ) {
	foreach ( (array) $seo as $key => $value ) {
		if ( '' === (string) get_post_meta( $post_id, $key, true ) ) {
			update_post_meta( $post_id, $key, $value );
		}
	}
}

/** Разметка паттерна темы (выполняет PHP-файл паттерна). */
function bambika_pattern_markup( $name ) {
	$file = get_template_directory() . '/patterns/' . $name . '.php';
	if ( ! file_exists( $file ) ) {
		return '';
	}
	ob_start();
	include $file;
	return trim( ob_get_clean() );
}

function bambika_run_demo_import() {
	// 1. Фото → медиатека (до сборки страниц, чтобы блоки получили ID вложений).
	$images = array(
		'hero-zanyatie.jpg'      => 'Воспитатель и дети на занятии в саду Bambika-Club',
		'osnovatel.jpg'          => 'Основатель сети',
		'osnovatel-vstrecha.jpg' => 'Встреча с партнером сети: диплом Bambika-Club в игровой комнате сада',
		'osnovatel-film.jpg'     => 'Кадр фильма «Код основателя»: логотип Bambika-Club на стеклянной двери сада',
		'sad-zanyatiya.jpg'      => 'Дети рисуют за общим столом на занятии',
		'sad-igrovaya.jpg'       => 'Игровая комната сада',
		'sad-gruppa.jpg'         => 'Групповая комната сада',
		'case-novosibirsk.jpg'   => 'Сад сети в Новосибирске',
		'case-groznyj.jpg'       => 'Сад сети в Грозном',
		'case-krasnodar.jpg'     => 'Сад сети в Краснодаре',
		'sad-den-otkrytiya.jpg'  => 'Сад сети в день открытия',
		'sad-vhod.jpg'           => 'Входная зона сада Bambika-Club: стеклянные двери с улицы, банкетка и фиолетовая дверь в группы',
		'sad-pered-otkrytiem.jpg' => 'Групповая комната сада Bambika-Club перед открытием: кровати-домики, столы для занятий, разноцветный ковер и воздушные шары',
		'vospitatel-gruppa.jpg'   => 'Воспитатель сада Bambika-Club на занятии с группой: дети раскладывают карточки и краски за общим столом',
		'partner-vstrecha.jpg'    => 'Встреча с партнером сети Bambika-Club: две женщины с дипломом сети в игровой комнате сада',
		'sad-fasad.jpg'           => 'Фасад детского сада Bambika-Club с вывеской и воздушными шарами в день открытия',
		'komanda.jpg'             => 'Команда управляющей компании Bambika-Club',
		'zhizn-slet.jpg'          => 'Партнеры сети Bambika-Club с дипломами на слете в зале с панорамными окнами',
		'zhizn-komanda.jpg'       => 'Команда сети Bambika-Club в шуточных костюмах с игрушками',
		'zhizn-kemerovo.jpg'      => 'Две женщины на открытии сада Bambika-Club в Кемерове на фоне воздушных шаров',
		'kemerovo-otkrytie.jpg'   => 'Две участницы открытия сада Bambika-Club в Кемерове у синтезатора и воздушных шаров',
		'kemerovo-garderob.jpg'   => 'Раздевалка сада сети в Кемерове: шкафчики и логотип Bambika-Club на стене',
		'kemerovo-lenta.jpg'      => 'Перерезание ленты у входа в сад сети в Кемерове под аркой из шаров',
		'otzyv-moskva.jpg'        => 'Кадр видео-отзыва: партнер сети Bambika-Club из Москвы рассказывает об открытии сада за столом в офисе',
		'smi-darya.jpg'           => 'Основательница сети Bambika-Club Дарья Сергеева в черном костюме со скрещенными руками',
	);
	foreach ( $images as $file => $alt ) {
		bambika_import_image( $file, $alt );
	}

	// 2. Страницы.
	$ids = array();
	foreach ( bambika_demo_pages() as $slug => $page ) {
		$parent_id = $page['parent'] && isset( $ids[ $page['parent'] ] ) ? $ids[ $page['parent'] ] : 0;
		$path      = ( $page['parent'] ? $page['parent'] . '/' : '' ) . $slug;
		$existing  = get_page_by_path( $path );
		// Черновик «Privacy Policy», который WordPress создает сам на /privacy-policy/, заменяется документом темы.
		if ( $existing && 'publish' !== $existing->post_status && (int) $existing->ID === (int) get_option( 'wp_page_for_privacy_policy' ) ) {
			wp_update_post( array(
				'ID'           => $existing->ID,
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_content' => wp_slash( implode( "\n\n", array_map( 'bambika_pattern_markup', $page['patterns'] ) ) ),
			) );
		}
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			bambika_demo_apply_seo( $existing->ID, $page['seo'] );
			continue;
		}
		$content = implode( "\n\n", array_map( 'bambika_pattern_markup', $page['patterns'] ) );
		$ids[ $slug ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $page['title'],
			'post_name'    => $slug,
			'post_parent'  => $parent_id,
			'post_content' => wp_slash( $content ),
		) );
		if ( $ids[ $slug ] && ! is_wp_error( $ids[ $slug ] ) ) {
			bambika_demo_apply_seo( $ids[ $slug ], $page['seo'] );
		}
	}

	// 3. Главная и адреса.
	if ( ! empty( $ids['glavnaya'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['glavnaya'] );
	}
	if ( ! empty( $ids['blog'] ) ) {
		update_option( 'page_for_posts', $ids['blog'] );
	}
	// Статьи блога — /blog/slug/ (ТЗ SEO+GEO, раздел 3.3); страницы остаются /slug/.
	if ( 0 !== strpos( (string) get_option( 'permalink_structure' ), '/blog/' ) ) {
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/blog/%postname%/' );
	}
	flush_rewrite_rules( false );

	// Страница политики для ссылок WordPress (get_privacy_policy_url, экспорт и удаление персональных данных).
	if ( ! empty( $ids['privacy-policy'] ) && ! is_wp_error( $ids['privacy-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', (int) $ids['privacy-policy'] );
	}

	// 4. Меню.
	bambika_demo_menus( $ids );
	bambika_demo_link_menu_pages( $ids );
	bambika_demo_legal_menu( $ids );

	update_option( 'bambika_demo_done', BAMBIKA_VERSION );
}

/** Создать меню и назначить области, если они еще пусты. */
function bambika_demo_menus( $ids ) {
	$locations = get_nav_menu_locations();
	$page_url  = function ( $slug, $fallback ) use ( $ids ) {
		return ! empty( $ids[ $slug ] ) ? get_permalink( $ids[ $slug ] ) : home_url( $fallback );
	};

	$menus = array(
		'primary'   => array( 'Основное меню', array(
			array( 'Франшиза', '#', array(
				array( 'Обзор франшизы', $page_url( 'franchise', '/franchise/' ), 'franchise' ),
				array( 'Условия франшизы', $page_url( 'conditions', '/franchise/conditions/' ), 'conditions' ),
				array( 'Инвестиции и окупаемость', $page_url( 'investments', '/franchise/investments/' ), 'investments' ),
				array( 'Что получает партнер', $page_url( 'support', '/franchise/support/' ), 'support' ),
				array( 'Подбор помещения', $page_url( 'premises', '/franchise/premises/' ), 'premises' ),
				array( 'Маркетинг и набор детей', $page_url( 'marketing', '/franchise/marketing/' ), 'marketing' ),
				array( 'Подбор и обучение сотрудников', $page_url( 'team', '/franchise/team/' ), 'team' ),
				array( 'FAQ по франшизе', $page_url( 'faq', '/franchise/faq/' ), 'faq' ),
			) ),
			array( 'О бренде', '#', array(
				array( 'О бренде', $page_url( 'about', '/about/' ), 'about' ),
				array( 'История Bambini-Club → Bambika-Club', $page_url( 'history', '/about/history/' ), 'history' ),
				array( 'Основатель Дарья Сергеева', $page_url( 'founder', '/about/founder/' ), 'founder' ),
				array( 'География сети', $page_url( 'geography', '/about/geography/' ), 'geography' ),
				array( 'Кейсы партнеров', $page_url( 'cases', '/about/cases/' ), 'cases' ),
				array( 'Отзывы', $page_url( 'reviews', '/about/reviews/' ), 'reviews' ),
				array( 'СМИ и публикации', $page_url( 'media', '/about/media/' ), 'media' ),
			) ),
			array( 'Блог', $page_url( 'blog', '/blog/' ), 'blog' ),
			array( 'Контакты', $page_url( 'contacts', '/contacts/' ), 'contacts' ),
		) ),
		'footer'    => array( 'Разделы', array(
			array( 'Франшиза', $page_url( 'franchise', '/franchise/' ), 'franchise' ),
			array( 'О бренде', $page_url( 'about', '/about/' ), 'about' ),
			array( 'Блог', $page_url( 'blog', '/blog/' ), 'blog' ),
			array( 'Контакты', $page_url( 'contacts', '/contacts/' ), 'contacts' ),
		) ),
		'documents' => array( 'Документы', array(
			array( 'Политика в области обработки персональных данных', $page_url( 'privacy-policy', '/privacy-policy/' ), 'privacy-policy' ),
			array( 'Согласие на обработку персональных данных', $page_url( 'personal-data-consent', '/personal-data-consent/' ), 'personal-data-consent' ),
			array( 'Согласие на получение рекламной рассылки', $page_url( 'advertising-consent', '/advertising-consent/' ), 'advertising-consent' ),
			// «Пользовательское соглашение» и «Политика cookies» из карты сайта — нет текстов юриста (ТЗ 4.5, правка 3 и 11): cookies описаны в разделе 3 политики.
		) ),
		'social'    => array( 'Мы в соцсетях', array(
			array( 'YouTube', 'https://www.youtube.com/@BambiniClub', null, '_blank' ),
			array( 'Rutube', 'https://rutube.ru/channel/30881274/', null, '_blank' ),
			array( 'VK Видео', 'https://vkvideo.ru/@bambiniclub_franch', null, '_blank' ),
			array( 'Дзен', 'https://dzen.ru/id/6440b31c2171c245faa1c818', null, '_blank' ),
		) ),
	);

	foreach ( $menus as $location => $menu ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue;
		}
		$menu_obj = wp_get_nav_menu_object( $menu[0] );
		$menu_id  = $menu_obj ? $menu_obj->term_id : wp_create_nav_menu( $menu[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $menu_obj ) {
			bambika_demo_menu_items( $menu_id, $menu[1], 0, $ids );
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Уже созданные меню: пункты-ссылки на адрес страницы, которая появилась позже
 * (например, «Что получает партнер» → /franchise/support/), привязать к самой странице.
 * Другие пункты и пункты, измененные вручную, не трогаются.
 */
function bambika_demo_link_menu_pages( $ids ) {
	$targets = array();
	foreach ( bambika_demo_pages() as $slug => $page ) {
		if ( empty( $ids[ $slug ] ) || 'glavnaya' === $slug ) {
			continue;
		}
		$path = '/' . ( $page['parent'] ? $page['parent'] . '/' : '' ) . $slug . '/';
		$targets[ untrailingslashit( home_url( $path ) ) ] = (int) $ids[ $slug ];
	}
	foreach ( get_nav_menu_locations() as $menu_id ) {
		$items = $menu_id ? wp_get_nav_menu_items( $menu_id ) : array();
		foreach ( (array) $items as $item ) {
			$url = untrailingslashit( (string) $item->url );
			if ( 'custom' !== $item->type || ! isset( $targets[ $url ] ) ) {
				continue;
			}
			wp_update_nav_menu_item( $menu_id, $item->ID, array(
				'menu-item-title'     => $item->title,
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $item->menu_item_parent,
				'menu-item-position'  => $item->menu_order,
				'menu-item-target'    => $item->target,
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $targets[ $url ],
			) );
		}
	}
}

/**
 * Меню «Документы» уже создано (тема до 1.4.2): ссылки на файлы в Яндекс Документах и пустые адреса
 * «Пользовательское соглашение» / «Политика cookies» заменить юридическими страницами темы.
 * Пункты, добавленные вручную на другие адреса, не трогаются.
 */
function bambika_demo_legal_menu( $ids ) {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['documents'] ) ? (int) $locations['documents'] : 0;
	if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
		return;
	}
	$legal = array(
		'privacy-policy'        => 'Политика в области обработки персональных данных',
		'personal-data-consent' => 'Согласие на обработку персональных данных',
		'advertising-consent'   => 'Согласие на получение рекламной рассылки',
	);
	$present = array();
	$removed = false;
	foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
		$url = (string) $item->url;
		if ( false !== strpos( $url, 'docs.yandex.ru' ) || preg_match( '#/(polzovatelskoe-soglashenie|politika-cookies)/?$#', $url ) ) {
			wp_delete_post( $item->ID, true );
			$removed = true;
			continue;
		}
		if ( 'page' === $item->object && in_array( (int) $item->object_id, array_map( 'intval', $ids ), true ) ) {
			$present[] = (int) $item->object_id;
		}
	}
	if ( ! $removed ) {
		return;
	}
	foreach ( $legal as $slug => $title ) {
		if ( empty( $ids[ $slug ] ) || in_array( (int) $ids[ $slug ], $present, true ) ) {
			continue;
		}
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => $title,
			'menu-item-status'    => 'publish',
			'menu-item-type'      => 'post_type',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => (int) $ids[ $slug ],
		) );
	}
}

function bambika_demo_menu_items( $menu_id, $items, $parent, $ids ) {
	foreach ( $items as $item ) {
		$page_slug = isset( $item[2] ) && is_string( $item[2] ) ? $item[2] : '';
		$children  = isset( $item[2] ) && is_array( $item[2] ) ? $item[2] : array();
		$args      = array(
			'menu-item-title'     => $item[0],
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
			'menu-item-target'    => isset( $item[3] ) ? $item[3] : '',
		);
		if ( $page_slug && ! empty( $ids[ $page_slug ] ) ) {
			$args['menu-item-type']      = 'post_type';
			$args['menu-item-object']    = 'page';
			$args['menu-item-object-id'] = $ids[ $page_slug ];
		} else {
			$args['menu-item-type'] = 'custom';
			$args['menu-item-url']  = $item[1];
		}
		$item_id = wp_update_nav_menu_item( $menu_id, 0, $args );
		if ( $children && ! is_wp_error( $item_id ) ) {
			bambika_demo_menu_items( $menu_id, $children, $item_id, $ids );
		}
	}
}

/* Автоматически — при первой активации темы. */
add_action( 'after_switch_theme', function () {
	if ( ! get_option( 'bambika_demo_done' ) ) {
		bambika_run_demo_import();
	}
} );

/* Ручной запуск: Внешний вид → Наполнение Bambika. */
add_action( 'admin_menu', function () {
	add_theme_page( 'Наполнение Bambika', 'Наполнение Bambika', 'manage_options', 'bambika-demo', function () {
		?>
		<div class="wrap">
			<h1>Наполнение Bambika</h1>
			<p>Создает страницы «Главная», «Франшиза», «Условия франшизы», «Инвестиции и окупаемость», «Что получает партнер», «Подбор помещения», «Маркетинг и набор детей», «Подбор и обучение сотрудников», «FAQ по франшизе», «О бренде», «История Bambini-Club → Bambika-Club», «Основатель Дарья Сергеева», «География сети», «Кейсы партнеров», «Отзывы», «СМИ и публикации», «Контакты» и «Спасибо за заявку» из паттернов темы, загружает фото в медиатеку и настраивает меню. Уже существующие страницы и назначенные меню не изменяются.</p>
			<?php if ( isset( $_GET['done'] ) ) : // phpcs:ignore ?>
				<div class="notice notice-success"><p>Готово. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Открыть сайт</a></p></div>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="bambika_demo">
				<?php wp_nonce_field( 'bambika_demo' ); ?>
				<?php submit_button( 'Создать страницы и меню' ); ?>
			</form>
		</div>
		<?php
	} );
} );

add_action( 'admin_post_bambika_demo', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Недостаточно прав.' );
	}
	check_admin_referer( 'bambika_demo' );
	bambika_run_demo_import();
	wp_safe_redirect( admin_url( 'themes.php?page=bambika-demo&done=1' ) );
	exit;
} );
