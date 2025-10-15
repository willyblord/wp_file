<?php

/**
 * One Click Install
 * @return Import Demos - Needed Import Demo's
 */
function turio_core_import_files()
{

	return array(
		array(
			'import_file_name'           => esc_html('turio'),
			'import_file_url'            => trailingslashit(TURIO_CORE_ROOT_URL) . 'demo-data-import/demo-data/contents.xml',
			'import_widget_file_url'     => trailingslashit(TURIO_CORE_ROOT_URL) . 'demo-data-import/demo-data/widgets.wie',
			'import_customizer_file_url' => trailingslashit(TURIO_CORE_ROOT_URL) . 'demo-data-import/demo-data/customizer.dat',
			'import_notice'              => __('Import process may take 3-5 minutes, please be patient. It\'s really based on your network speed.', 'turio-core'),
			'preview_url'                => 'https://www.turio-wp.egenslab.com/',
		),
	);
}

add_filter('ocdi/import_files', 'turio_core_import_files');

/**
 * Front Page, Post Page & Menu Set
 */
function turio_core_after_import_setup()
{
	// Assign menus to their locations.
	$main_menu = get_term_by('name', 'Main Menu', 'nav_menu');

	set_theme_mod(
		'nav_menu_locations',
		array(
			'primary-menu' => $main_menu->term_id,
		)
	);

	// Assign front page and posts page (blog page).
	$front_page_id = get_page_by_title('Home One');
	$blog_page_id  = get_page_by_title('Blog Standard');

	update_option('show_on_front', 'page');
	update_option('page_on_front', $front_page_id->ID);
	update_option('page_for_posts', $blog_page_id->ID);

	$options_data = file_get_contents(TURIO_CORE_ROOT_URL . 'demo-data-import/demo-data/theme_option.txt'); // set file path 'EGNS_CORE_ROOT_URL'
	$out = wp_kses_post_deep(json_decode(trim($options_data), true));
	update_option('turio_theme_options', $out); // update option with proper option table name 'turio_theme_options'


	/* WooCommerce Settings */
	function woocommerce_settings()
	{
		$woopages = array(
			'woocommerce_shop_page_id' 			=> 'Shop',
			'woocommerce_cart_page_id' 			=> 'Cart',
			'woocommerce_checkout_page_id' 		=> 'Checkout',
			'woocommerce_myaccount_page_id' 	=> 'My Account',
		);
		foreach ($woopages as $woo_page_name => $woo_page_title) {
			$woopage = get_page_by_title($woo_page_title);
			if (isset($woopage->ID) && $woopage->ID) {
				update_option($woo_page_name, $woopage->ID);
			}
		}


		if (class_exists('WC_Admin_Notices')) {
			WC_Admin_Notices::remove_notice('install');
		}
		delete_transient('_wc_activation_redirect');

		// Update permalink 
		update_option('permalink_structure', '/%postname%/');
		flush_rewrite_rules();
	}

	/* Update WooCommerce Loolup Table */
	function update_woocommerce_lookup_table()
	{
		if (function_exists('wc_update_product_lookup_tables_is_running') && function_exists('wc_update_product_lookup_tables')) {
			if (!wc_update_product_lookup_tables_is_running()) {
				if (!defined('WP_CLI')) {
					define('WP_CLI', true);
				}
				wc_update_product_lookup_tables();
			}
		}
	}


	woocommerce_settings();
	update_woocommerce_lookup_table();

	// Update permalink 
	update_option('permalink_structure', '/%postname%/');
	flush_rewrite_rules();
}

add_action('ocdi/after_import', 'turio_core_after_import_setup');



// Model Popup - Width Increased
function turio_core_ocdi_confirmation_dialog_options($options)
{
	return array_merge($options, array(
		'width'       => 600,
		'dialogClass' => 'wp-dialog',
		'resizable'   => false,
		'height'      => 'auto',
		'modal'       => true,
	));
}

add_filter('ocdi/confirmation_dialog_options', 'turio_core_ocdi_confirmation_dialog_options', 10, 1);

// Disable the branding notice - ProteusThemes
add_filter('ocdi/disable_pt_branding', '__return_true');

function ocdi_plugin_intro_text($default_text)
{
	$default_text .= '<h1>Import Turio Demo</h1>
    <div class="turio_toolkit_intro-text dl-demo-one-click">
    <div id="poststuff">

      <div class="postbox important-notes">
        <h3><span>Important notes:</span></h3>
        <div class="inside">
          <ol>
            <li>Please note, this import process will take time. So, please be patient.</li>
			<li>Please make sure you\'ve installed recommended plugins before you import this content.</li>
            <li>All images are demo purposes only. So, images may repeat in your site content.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>';

	return $default_text;
}

add_filter('ocdi/plugin_intro_text', 'ocdi_plugin_intro_text');
