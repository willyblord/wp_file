<?php

/**
 * @package Turio
 * @author Egens Lab
 */
if (!defined("ABSPATH")) {
	exit(); //exit if access directly
}

if (!class_exists('Turio_Core_Helper_Functions')) {

	class Turio_Core_Helper_Functions
	{
		/*
		* $instance
		* @since 1.0.0
		* */
		protected static $instance;

		public function __construct()
		{
		}

		/**
		 * getInstance()
		 * */
		public static function getInstance()
		{
			if (null == self::$instance) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Displays an optional post thumbnail.
		 *
		 * Wraps the post thumbnail in an anchor element on index views, or a div
		 * element when on single views.
		 */

		function post_thumbnail()
		{
			if (post_password_required() || is_attachment() || !has_post_thumbnail()) {
				return;
			}

			if (is_singular()) :
?>

				<div class="post-thumbnail thumb">
					<?php the_post_thumbnail('turio_classic'); ?>
				</div><!-- .post-thumbnail -->

			<?php else : ?>
				<div class="thumb">
					<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php
						the_post_thumbnail('turio_classic', array(
							'alt' => the_title_attribute(array(
								'echo' => false,
							)),
						));
						?>
					</a>
				</div>
<?php
			endif; // End is_singular().
		}

		/*
		 *  Frontend get post terms
		 *
		 * @since 1.0.0
		 * */
		public function get_terms_names($taxonomy_name = '', $output = '', $hide_empty = false)
		{
			$return_val = [];
			$terms      = get_terms(
				array(
					'taxonomy'   => $taxonomy_name,
					'hide_empty' => $hide_empty
				)
			);
			foreach ($terms as $term) {
				if ('id' == $output) {
					$return_val[$term->term_id] = $term->name;
				} else {
					$return_val[$term->slug] = $term->name;
				}
			}

			return $return_val;
		}
		public function get_all_terms_names($taxonomy_name = '', $output = '', $hide_empty = false)
		{
			$return_val = [];
			$terms    = get_terms(
				array(
					'taxonomy'   => $taxonomy_name,
					'hide_empty' => $hide_empty,
					'number' 	 =>  9,
				)
			);
			foreach ($terms as $term) {
				if ('id' == $output) {
					$return_val[$term->term_id] = $term->term_id;
				} else {
					$return_val[$term->slug] = $term->term_id;
				}
			}
			return $return_val;
		}
		/*
		 * sanitize_px
		 *
		 * @since 1.0.7
		 * */
		public function sanitize_px($value)
		{
			$return_val = $value;
			if (filter_var($value, FILTER_VALIDATE_INT)) {
				$return_val = $value . 'px';
			}

			return $return_val;
		}

		/*
		 * minify_css_lines
		 *
		 * @since 1.0.7
		 * */
		public function minify_css_lines($css)
		{
			// some of the following functions to minimize the css-output are directly taken
			// from the awesome CSS JS Booster: https://github.com/Schepp/CSS-JS-Booster
			// all credits to Christian Schaefer: http://twitter.com/derSchepp
			// remove comments
			$css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
			// backup values within single or double quotes
			preg_match_all('/(\'[^\']*?\'|"[^"]*?")/ims', $css, $hit, PREG_PATTERN_ORDER);
			for ($i = 0; $i < count($hit[1]); $i++) {
				$css = str_replace($hit[1][$i], '##########' . $i . '##########', $css);
			}
			// remove traling semicolon of selector's last property
			$css = preg_replace('/;[\s\r\n\t]*?}[\s\r\n\t]*/ims', "}\r\n", $css);
			// remove any whitespace between semicolon and property-name
			$css = preg_replace('/;[\s\r\n\t]*?([\r\n]?[^\s\r\n\t])/ims', ';$1', $css);
			// remove any whitespace surrounding property-colon
			$css = preg_replace('/[\s\r\n\t]*:[\s\r\n\t]*?([^\s\r\n\t])/ims', ':$1', $css);
			// remove any whitespace surrounding selector-comma
			$css = preg_replace('/[\s\r\n\t]*,[\s\r\n\t]*?([^\s\r\n\t])/ims', ',$1', $css);
			// remove any whitespace surrounding opening parenthesis
			$css = preg_replace('/[\s\r\n\t]*{[\s\r\n\t]*?([^\s\r\n\t])/ims', '{$1', $css);
			// remove any whitespace between numbers and units
			$css = preg_replace('/([\d\.]+)[\s\r\n\t]+(px|em|pt|%)/ims', '$1$2', $css);
			// shorten zero-values
			$css = preg_replace('/([^\d\.]0)(px|em|pt|%)/ims', '$1', $css);
			// constrain multiple whitespaces
			$css = preg_replace('/\p{Zs}+/ims', ' ', $css);
			// remove newlines
			$css = str_replace(array("\r\n", "\r", "\n"), '', $css);
			// Restore backupped values within single or double quotes
			for ($i = 0; $i < count($hit[1]); $i++) {
				$css = str_replace('##########' . $i . '##########', $hit[1][$i], $css);
			}

			return $css;
		}

		/*
		 * check is cs framework activated
		 *
		 * @since 1.0.0
		 * */
		public function is_cs_framework_active()
		{
			return (defined('CS_VERSION')) ? true : false;
		}

		/*
		 * Pages Links
		 *
		 * @since 1.0.0
		 * */
		public function link_pages()
		{

			$defaults = array(
				'before'         => '<div class="wp-link-pages"><span>' . esc_html__('Pages:', 'turio-core') . '</span>',
				'after'          => '</div>',
				'link_before'    => '',
				'link_after'     => '',
				'next_or_number' => 'number',
				'separator'      => ' ',
				'pagelink'       => '%',
				'echo'           => 1
			);
			wp_link_pages($defaults);
		}


		/**
		 * Post Meta Box Key Information
		 *
		 * @param  String $meta_key
		 */

		public static function egns_post_meta_box_value($post_id, $meta_key, $meta_key_value)
		{
			if (isset(get_post_meta($post_id, $meta_key, true)[$meta_key_value])) {
				return get_post_meta($post_id, $meta_key, true)[$meta_key_value];
			}
		}


		/**
		 * Prints HTML with meta information for the current post-date/time.
		 */
		public function posted_on()
		{

			$time_string = sprintf('<time class="entry-date published updated">%1$s</time>', esc_attr(get_the_date()));
			$time_string = sprintf(
				$time_string,
				esc_attr(get_the_date(DATE_W3C))
			);

			$posted_on = sprintf(
				/* translators: %s: post date. */
				esc_html_x(' %s', 'post date', 'turio-core'),
				'<a href="' . esc_url(get_permalink()) . '" rel="bookmark"><i class="fa fa-calendar" aria-hidden="true"></i> ' . $time_string . '</a>'
			);

			echo '<span class="posted-on">' . $posted_on . '</span>'; // WPCS: XSS OK.

		}

		/**
		 * Prints HTML with meta information of posted by or authors.
		 */
		public function posted_by()
		{
			$byline = sprintf(
				/* translators: %s: post author. */
				esc_html_x(' %s', 'post author', 'turio-core'),
				'<span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '"><i class="fa fa-user-o" aria-hidden="true"></i> ' . esc_html__('By ', 'turio-core') . esc_html(get_the_author()) . '</a></span>'
			);

			echo '<span class="byline"> ' . $byline . '</span>'; // WPCS: XSS OK.

		}

		/*
		* posted tags
		* @since 1.0.0
		* */
		public function posted_tag()
		{
			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list('', esc_html_x(' ', 'list item separator', 'turio-core'));
			if ($tags_list) {
				/* translators: 1: list of tags. */
				printf('<ul class="tags"><li class="title">' . esc_html__('Tags: ', 'turio-core') . '</li><li>' . ' %1$s' . '</li></ul>', $tags_list); // WPCS: XSS OK.
			}
		}

		/**
		 * The post navigation
		 * @since 1.0.0
		 * */
		public function post_navigation()
		{
			the_post_navigation(array(
				'prev_text' => '<i class="fa fa-angle-double-left" aria-hidden="true"></i>&nbsp;' . esc_html__('Prev Post', 'turio-core'),
				'next_text' => esc_html__('Next Post', 'turio-core') . '&nbsp;<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
			));
			echo wp_kses_post('<div class="clearfix"></div>');
		}

		/**
		 * is_home_page()
		 * */
		public static function is_home_page()
		{
			$check_home_page = true;
			if (is_home() && is_front_page()) {
				$check_home_page = true;
			} elseif (is_front_page() && !is_home()) {
				$check_home_page = true;
			} elseif (is_home() && !is_front_page()) {
				$check_home_page = false;
			}
			$return_val = $check_home_page;

			return $return_val;
		}

		/*
		 * get_teams_by_post_id()
		 * @since 1.0.0
		 * */
		public function get_terms_by_post_id($post_id, $taxonomy)
		{
			$all_terms     = array();
			$all_term_list = get_the_terms($post_id, $taxonomy);

			foreach ($all_term_list as $term_item) {
				$term_url               = get_term_link($term_item->term_id, $taxonomy);
				$all_terms[$term_url] = $term_item->name;
			}

			return $all_terms;
		}

		/*
		 * kses allowed html
		 * @since 1.0.0
		 * */
		public function kses_allowed_html($allowed_tags = 'all')
		{
			$allowed_html = array(
				'div'    => array('class' => array(), 'id' => array()),
				'header' => array('class' => array(), 'id' => array()),
				'h1'     => array('class' => array(), 'id' => array()),
				'h2'     => array('class' => array(), 'id' => array()),
				'h3'     => array('class' => array(), 'id' => array()),
				'h4'     => array('class' => array(), 'id' => array()),
				'h5'     => array('class' => array(), 'id' => array()),
				'h6'     => array('class' => array(), 'id' => array()),
				'p'      => array('class' => array(), 'id' => array()),
				'span'   => array('class' => array(), 'id' => array()),
				'i'      => array('class' => array(), 'id' => array()),
				'mark'   => array('class' => array(), 'id' => array()),
				'strong' => array('class' => array(), 'id' => array()),
				'br'     => array('class' => array(), 'id' => array()),
				'b'      => array('class' => array(), 'id' => array()),
				'em'     => array('class' => array(), 'id' => array()),
				'del'    => array('class' => array(), 'id' => array()),
				'ins'    => array('class' => array(), 'id' => array()),
				'u'      => array('class' => array(), 'id' => array()),
				's'      => array('class' => array(), 'id' => array()),
				'nav'    => array('class' => array(), 'id' => array()),
				'ul'     => array('class' => array(), 'id' => array()),
				'li'     => array('class' => array(), 'id' => array()),
				'form'   => array('class' => array(), 'id' => array()),
				'select' => array('class' => array(), 'id' => array()),
				'option' => array('class' => array(), 'id' => array()),
				'img'    => array('class' => array(), 'id' => array()),
				'a'      => array('class' => array(), 'id' => array(), 'href' => array()),
			);

			if ('all' == $allowed_tags) {
				return $allowed_html;
			} else {
				if (is_array($allowed_tags) && !empty($allowed_tags)) {
					$specific_tags = array();
					foreach ($allowed_tags as $allowed_tag) {
						if (array_key_exists($allowed_tag, $allowed_html)) {
							$specific_tags[$allowed_tag] = $allowed_html[$allowed_tag];
						}
					}

					return $specific_tags;
				}
			}
		}

		/**
		 * get Theme global info
		 * @since 1.0.6
		 * */
		public static function get_theme_info($type = 'name')
		{

			$theme_information = array();
			if (is_child_theme()) {
				$theme      = wp_get_theme();
				$parent     = $theme->get('Template');
				$theme_info = wp_get_theme($parent);
			} else {
				$theme_info = wp_get_theme();
			}
			$theme_information['THEME_NAME']       = $theme_info->get('Name');
			$theme_information['THEME_VERSION']    = $theme_info->get('Version');
			$theme_information['THEME_AUTHOR']     = $theme_info->get('Author');
			$theme_information['THEME_AUTHOR_URI'] = $theme_info->get('AuthorURI');

			switch ($type) {
				case ("name"):
					$return_val = $theme_information['THEME_NAME'];
					break;
				case ("version"):
					$return_val = $theme_information['THEME_VERSION'];
					break;
				case ("author"):
					$return_val = $theme_information['THEME_AUTHOR'];
					break;
				case ("author_uri"):
					$return_val = $theme_information['THEME_AUTHOR_URI'];
					break;
				default:
					$return_val = $theme_information;
					break;
			}

			return $return_val;
		}

		/**
		 * get_page_id()
		 * @since 1.0.0
		 * */
		public function page_id()
		{
			global $post, $wp_query;
			$page_type_id = (isset($post->ID) && in_array($post->ID, self::get_pages_id())) ? $post->ID : false;

			if (false == $page_type_id) {
				$page_type_id = isset($wp_query->post->ID) ? $wp_query->post->ID : false;
			}
			$page_id = (isset($page_type_id)) ? $page_type_id : false;
			$page_id = is_home() ? get_option('page_for_posts') : $page_id;

			return $page_id;
		}

		/**
		 * get_pages_id()
		 * @since 1.0.0
		 * */
		public function get_pages_id()
		{
			$pages_id = false;
			$pages    = get_pages(array(
				'post_type'   => 'page',
				'post_status' => 'publish'
			));

			if (!empty($pages) && is_array($pages)) {
				$pages_id = array();
				foreach ($pages as $page) {
					$pages_id[] = $page->ID;
				}
			}

			return $pages_id;
		}

		/**
		 * is turio active
		 * @sicne 1.0.0
		 * */
		public function is_turio_active()
		{
			$theme_name_array   = array('Turio', 'Turio Child');
			$current_theme      = wp_get_theme();
			$current_theme_name = $current_theme->get('Name');

			return in_array($current_theme_name, $theme_name_array) ? true : false;
		}

		/**
		 * is turio master active
		 * @sicne 1.0.0
		 * */
		public function is_turio_master_active()
		{
			return defined('TURIO_CORE_SELF_PATH') ? true : false;
		}

		/**
		 * get post list by post type
		 * @sicne 2.0.0
		 * */
		public function get_post_list_by_post_type($post_type)
		{
			$return_val = [];
			$args       = array(
				'post_type'      => $post_type,
				'posts_per_page' => -1,
				'post_status' 	 => 'publish',
			);
			$all_post   = new \WP_Query($args);

			while ($all_post->have_posts()) {
				$all_post->the_post();
				$return_val[get_the_ID()] = get_the_title();
			}
			wp_reset_query();
			return $return_val;
		}

		public function get_all_post_key($post_type)
		{
			$return_val = [];
			$args       = array(
				'post_type'      => $post_type,
				'posts_per_page' => 6,
				'post_status' 	 => 'publish',

			);
			$all_post   = new \WP_Query($args);

			while ($all_post->have_posts()) {
				$all_post->the_post();
				$return_val[] = get_the_ID();
			}
			wp_reset_query();
			return $return_val;
		}

		/**
		 * adding blog pagination by Maruf
		 */
		function egns_blog_pagination($post_per_page = 3)
		{
			add_filter('number_format_i18n', array($this, 'give_numbers_leading_zero'));
			$links = paginate_links(array(
				'current'  => max(1, get_query_var('paged')),
				'total'    => $post_per_page,
				'type'     => 'list',
				'mid_size' => apply_filters("egns_pagination_mid_size", 3),
				'prev_text'    => '<i class="bi bi-chevron-double-left"></i>',
				'next_text'    => '<i class="bi bi-chevron-double-right"></i>',
			));
			$links = str_replace("<ul class='page-numbers'>", "<ul class='pagination d-flex justify-content-center gap-md-3 gap-2'>", $links);
			$links = str_replace("<li>", "<li class='page-item'>", $links);
			$links = str_replace("page-numbers", "", $links);
			$links = str_replace("&laquo; Previous</a>", '&laquo;</a>', $links);
			$links = str_replace("Next &raquo;</a>", "&raquo;</a>", $links);
			$links = str_replace("next aria-label='Next'", "page-link", $links);
			$links = str_replace("prev aria-hidden='true'", "sr-only page-link", $links);
			$links = str_replace("<li class='page-item'><span", " <li class='page-item active'><a", $links);
			$links = str_replace('span', 'a', $links);

			echo wp_kses_post($links);
		}

		function give_numbers_leading_zero($number)
		{
			return sprintf("%02s", $number);
		}

		// End Destincation List
		/**
		 * render elementor content
		 * @since 2.0.0
		 * */
		public function render_elementor_content($content = null)
		{
			$return_val = '';
			if (defined('ELEMENTOR_VERSION')) {
				$el_plugin_instance = \Elementor\Plugin::instance();
				$return_val         = $el_plugin_instance->frontend->get_builder_content($content);
			}

			return $return_val;
		}

		/**
		 * Get list of nav menu
		 * @since 2.0.0
		 * */
		public static function get_nav_menu_list($output = 'slug')
		{
			$return_val    = [];
			$all_menu_list = wp_get_nav_menus();

			foreach ($all_menu_list as $menu) {
				if ($output == 'slug') {
					$return_val[$menu->slug] = $menu->name;
				} else {
					$return_val[$menu->term_id] = $menu->name;
				}
			}

			return $return_val;
		}
	} //end class
	if (class_exists('Turio_Core_Helper_Functions')) {
		Turio_Core_Helper_Functions::getInstance();
	}
}
