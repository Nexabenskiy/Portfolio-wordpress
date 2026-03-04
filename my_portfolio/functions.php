<?php  

require_once(__DIR__ . '/widgets/widget_social_links.php');

// СВОИ ФУНКЦИИ
function _po_assets_path( $path ) {
   return  get_template_directory_uri() . '/assets/' . $path;
};

add_action('init', 'po_register_types');
function po_register_types() {
   register_post_type('sites', [
      'labels' => [
			'name'               => 'Сайты', // основное название для типа записи
			'singular_name'      => 'сайты', // название для одной записи этого типа
			'add_new'            => 'Добавить сайт', // для добавления новой записи
			'add_new_item'       => 'Добавление сайта', // заголовка у вновь создаваемой записи в админ-панели.
			'edit_item'          => 'Редактирование сайта', // для редактирования типа записи
			'new_item'           => 'Новый сайт', // текст новой записи
			'view_item'          => 'Смотреть сайты', // для просмотра записи этого типа.
			'search_items'       => 'Искать сайты', // для поиска по этим типам записи
			'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
			'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
			'parent_item_colon'  => '', // для родителей (у древовидных типов)
			'menu_name'          => 'Сайты', // название меню
		],
      'public'                 => true,
      'show_in_menu'           => null, // показывать ли в меню админки
		'menu_position'       => null,
		'menu_icon'           => _po_assets_path('img/sites.png'),
		'hierarchical'        => false,
		'supports'            => [ 'title', 'editor', 'custom-fields', 'thumbnail', 'excerpt' ], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
		'has_archive'         => true,
   ]);
   
}

add_action('show_admin_bar', function() {
   return false;
});

add_action('wp_enqueue_scripts', function() {
   // wp_enqueue_style('my-styles', get_template_directory_uri() . '/assets/css/dev/app.css');
   wp_enqueue_style('my-styles', get_template_directory_uri() . '/assets/css/dev/index_old.css');
   // wp_enqueue_style('my-styles', get_template_directory_uri() . '/assets/css/dev/app.css');
   // wp_enqueue_script('my-scripts', get_template_directory_uri() . '/assets/js/dev/index.js', [], null, true);
   // wp_enqueue_script('my-scripts', get_template_directory_uri() . '/assets/js/dev/app.js', [], null, true);
   wp_enqueue_script('my-scripts', get_template_directory_uri() . '/assets/js/dev/index_old.js', [], null, true);
});

add_action('after_setup_theme', function() {
   add_theme_support('custom-logo');
   add_theme_support('title-tag');
   add_theme_support('post-thumbnails');

   // регестрирую меню
   register_nav_menu('menu_header_home', 'Меню в шапке Home');
   register_nav_menu('menu_footer_home', 'Меню в подвале Home');
   register_nav_menu('menu_header_blog', 'Меню в шапке Blog');
   register_nav_menu('menu_footer_blog', 'Меню в подвале Blog');
});

add_action('widgets_init', function() {
   register_sidebar([
      'name' => 'Сайдбар в шапке',
      'id' => 'po_sidebar_header',
      'before_widget' => null,
      'after_widget' => null,
   ]);
   // виджет социальных сетей
   register_widget('po_widget_socials');
});


?>