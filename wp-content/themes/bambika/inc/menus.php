<?php
/**
 * Меню шапки и подвала. Разметка повторяет верстку (выпадающие списки, мобильная панель),
 * поэтому вместо Walker строим дерево пунктов и выводим его в шаблонах.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Дерево пунктов меню в области $location.
 * Каждый пункт: title, url, target, current (сам пункт — текущая страница), active (текущая страница внутри), children.
 */
function bambika_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ], array( 'update_post_term_cache' => false ) );
	if ( empty( $items ) ) {
		return array();
	}
	_wp_menu_item_classes_by_context( $items );

	$by_id = array();
	foreach ( $items as $item ) {
		$classes          = (array) $item->classes;
		$by_id[ $item->ID ] = array(
			'id'       => (int) $item->ID,
			'parent'   => (int) $item->menu_item_parent,
			'title'    => $item->title,
			'url'      => $item->url,
			'target'   => $item->target,
			'current'  => in_array( 'current-menu-item', $classes, true ),
			'active'   => (bool) array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current-page-ancestor' ), $classes ),
			'children' => array(),
		);
	}

	$tree = array();
	foreach ( $by_id as $id => &$node ) {
		if ( $node['parent'] && isset( $by_id[ $node['parent'] ] ) ) {
			$by_id[ $node['parent'] ]['children'][] = &$node;
		} else {
			$tree[] = &$node;
		}
	}
	unset( $node );

	return $tree;
}

/** Иконка из спрайта в шапке. */
function bambika_icon( $name, $class = 'icon' ) {
	return '<svg class="' . esc_attr( $class ) . '" aria-hidden="true"><use href="#i-' . esc_attr( $name ) . '"/></svg>';
}

/** Атрибуты ссылки: target, rel, aria-current. */
function bambika_link_attrs( $item ) {
	$attrs = ' href="' . esc_url( $item['url'] ) . '"';
	if ( '_blank' === $item['target'] ) {
		$attrs .= ' target="_blank" rel="noopener"';
	}
	if ( $item['current'] ) {
		$attrs .= ' aria-current="page"';
	}
	return $attrs;
}

function bambika_new_tab_note( $item ) {
	return '_blank' === $item['target'] ? '<span class="visually-hidden"> (откроется в новой вкладке)</span>' : '';
}

/** Простой список ссылок для колонок подвала. */
function bambika_footer_links( $location, $ul_class = '' ) {
	$tree = bambika_menu_tree( $location );
	if ( ! $tree ) {
		return;
	}
	echo '<ul' . ( $ul_class ? ' class="' . esc_attr( $ul_class ) . '"' : '' ) . '>';
	foreach ( $tree as $item ) {
		echo '<li><a' . bambika_link_attrs( $item ) . '>' . esc_html( $item['title'] ) . bambika_new_tab_note( $item ) . '</a></li>';
	}
	echo '</ul>';
}

/** Название области меню — заголовок колонки подвала. */
function bambika_menu_name( $location, $fallback ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return $fallback;
	}
	$menu = wp_get_nav_menu_object( $locations[ $location ] );
	return $menu ? $menu->name : $fallback;
}
