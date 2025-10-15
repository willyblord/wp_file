<?php

//recent post custom widget

class Turio_Gallery_Widget extends WP_Widget
{

    function __construct()
    {
        parent::__construct(

            // Base ID of our widget
            'turio_gallery_post',

            // Widget name
            __('Turio Gallery', 'turio-core'),

            // Widget description
            array('description' => __('Turio Gallery', 'turio-core'),)
        );
        $this->l10n = array_merge(
			$this->l10n,
			array(
				'no_media_selected' => __( 'No images selected' ),
				'add_media'         => _x( 'Add Images', 'label for button in the gallery widget; should not be longer than ~13 characters long' ),
				'replace_media'     => '',
				'edit_media'        => _x( 'Edit Gallery', 'label for button in the gallery widget; should not be longer than ~13 characters long' ),
			)
		);
    }

    public function widget($args, $instance)
    {
        
?>
    <div class="col-lg-4 col-md-8">
        <div class="footer-widget">
            <h4 class="footer-widget-title text-center">Gallery</h4>

            <div class="footer-gallary-grid">
                <div class="footer-gallary-item">
                    <a href="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" data-fancybox="footer" data-caption="Caption Here"><img src="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" alt=""></a>
                </div>
                <div class="footer-gallary-item">
                    <a href="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" data-fancybox="footer" data-caption="Caption Here"><img src="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" alt=""></a>
                </div>
                <div class="footer-gallary-item">
                    <a href="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" data-fancybox="footer" data-caption="Caption Here"><img src="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" alt=""></a>
                </div>
                <div class="footer-gallary-item">
                    <a href="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" data-fancybox="footer" data-caption="Caption Here"><img src="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" alt=""></a>
                </div>
                <div class="footer-gallary-item">
                    <a href="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" data-fancybox="footer" data-caption="Caption Here"><img src="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" alt=""></a>
                </div>
                <div class="footer-gallary-item">
                    <a href="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" data-fancybox="footer" data-caption="Caption Here"><img src="https://www.turio.egenslab.com/wp-content/uploads/2022/01/fg-6.png" alt=""></a>
                </div>
            </div>
        </div>
    </div>
    <?php
    }

    // Widget Backend
    public function form($instance)
    {
        
    ?>
        <!--Title-->
        
<?php
    }


}

if (!function_exists('Turio_Gallery_Widget')) {
    function Turio_Gallery_Widget()
    {
        register_widget('Turio_Gallery_Widget');
    }
    add_action('widgets_init', 'Turio_Gallery_Widget');
}
