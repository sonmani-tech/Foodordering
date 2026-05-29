<?php
/**
 * Fresh Food Restaurant Theme Customizer.
 *
 * @package Fresh Food Restaurant
 */

 if ( ! class_exists( 'freshfoodrestaurant_Customizer' ) ) {

	/**
	 * Customizer Loader
	 *
	 * @since 1.0.0
	 */
	class freshfoodrestaurant_Customizer {

		/**
		 * Instance
		 *
		 * @access private
		 * @var object
		 */
		private static $instance;

		/**
		 * Initiator
		 */
		public static function get_instance() {
			if ( ! isset( self::$instance ) ) {
				self::$instance = new self;
			}
			return self::$instance;
		}

		/**
		 * Constructor
		 */
		public function __construct() {
			/**
			 * Customizer
			 */
			add_action( 'customize_preview_init',                  array( $this, 'freshfoodrestaurant_customize_preview_js' ) );
			add_action( 'customize_controls_enqueue_scripts', 	   array( $this, 'freshfoodrestaurant_customizer_script' ) );
			add_action( 'customize_register',                      array( $this, 'freshfoodrestaurant_customizer_register' ) );
			add_action( 'after_setup_theme',                       array( $this, 'freshfoodrestaurant_customizer_settings' ) );
		}
		
		/**
		 * Add postMessage support for site title and description for the Theme Customizer.
		 *
		 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
		 */
		function freshfoodrestaurant_customizer_register( $wp_customize ) {
			
			$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
			$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
			$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
			$wp_customize->get_setting( 'background_color' )->transport = 'postMessage';
			$wp_customize->get_setting('custom_logo')->transport = 'refresh';			
			
			/**
			 * Helper files
			 */
			require FRESH_FOOD_RESTAURANT_PARENT_INC_DIR . '/customizer/sanitization.php';
		}


	
		
		/**
		 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
		 */
		function freshfoodrestaurant_customize_preview_js() {
			wp_enqueue_script( 'freshfoodrestaurant-customizer', FRESH_FOOD_RESTAURANT_PARENT_INC_URI . '/customizer/assets/js/customizer-preview.js', array( 'customize-preview' ), '20151215', true );
		}
		
		
		function freshfoodrestaurant_customizer_script() {
			 wp_enqueue_script( 'freshfoodrestaurant-customizer-section', FRESH_FOOD_RESTAURANT_PARENT_INC_URI .'/customizer/assets/js/customizer-section.js', array("jquery"),'', true  );	
		}

		// Include customizer customizer settings.
			
		function freshfoodrestaurant_customizer_settings() {	
			   require FRESH_FOOD_RESTAURANT_PARENT_INC_DIR . '/customizer/customizer-options/freshfoodrestaurant-header.php';
			   require FRESH_FOOD_RESTAURANT_PARENT_INC_DIR . '/customizer/customizer-options/freshfoodrestaurant-frontpage.php';
			   require FRESH_FOOD_RESTAURANT_PARENT_INC_DIR . '/customizer/customizer-options/freshfoodrestaurant-footer.php';
			   require FRESH_FOOD_RESTAURANT_PARENT_INC_DIR . '/customizer/customizer-pro/class-customize.php';
		}

	}
}// End if().

/**
 *  Kicking this off by calling 'get_instance()' method
 */
freshfoodrestaurant_Customizer::get_instance();