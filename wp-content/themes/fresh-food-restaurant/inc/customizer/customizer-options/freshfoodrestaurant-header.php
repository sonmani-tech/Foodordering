<?php
function freshfoodrestaurant_header_settings( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Header Settings Panel
	=========================================*/
	$wp_customize->add_panel( 
		'header_section', 
		array(
			'priority'      => 2,
			'capability'    => 'edit_theme_options',
			'title'			=> __('Header', 'fresh-food-restaurant'),
		) 
	);

	
	/*=========================================
	Fresh Food Restaurant Site Identity
	=========================================*/
	$wp_customize->add_section(
        'title_tagline',
        array(
        	'priority'      => 1,
            'title' 		=> __('Site Identity','fresh-food-restaurant'),
			'panel'  		=> 'header_section',
		)
    );


	// topheader Logo Width
    $wp_customize->add_setting('topheader_logowidth',array(
        'default' => 100,
        'sanitize_callback' => 'freshfoodrestaurant_sanitize_float'
    ));
    $wp_customize->add_control(new freshfoodrestaurant_Custom_Control( $wp_customize, 'topheader_logowidth',array(
	    'label' => __('Logo Width','fresh-food-restaurant'),
	    'section' => 'title_tagline',
	    'input_attrs' => array(
	            'min' => 0,
	            'max' => 500,
	            'step' => 1,
	        ),
    )));

	
	// logo section padding 
	$wp_customize->add_setting('freshfoodrestaurant_logo_padding',array(
		'sanitize_callback'   => 'esc_html'
	));
	$wp_customize->add_control('freshfoodrestaurant_logo_padding',array(
		'label' => __('Logo Padding','fresh-food-restaurant'),
		'section' => 'title_tagline'
	));

	$wp_customize->add_setting('freshfoodrestaurant_logo_top_padding',array(
		'default' => '2',
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('freshfoodrestaurant_logo_top_padding',array(
		'type' => 'number',
		'label' => __('Top','fresh-food-restaurant'),
		'section' => 'title_tagline',
	));

	$wp_customize->add_setting('freshfoodrestaurant_logo_left_padding',array(
		'default' => '2',
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('freshfoodrestaurant_logo_left_padding',array(
		'type' => 'number',
		'label' => __('Left','fresh-food-restaurant'),
		'section' => 'title_tagline',
	));

	$wp_customize->add_setting('freshfoodrestaurant_logo_bottom_padding',array(
		'default' => '2',
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('freshfoodrestaurant_logo_bottom_padding',array(
		'type' => 'number',
		'label' => __('Bottom','fresh-food-restaurant'),
		'section' => 'title_tagline',
	));

	$wp_customize->add_setting('freshfoodrestaurant_logo_right_padding',array(
		'default' => '2',
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('freshfoodrestaurant_logo_right_padding',array(
		'type' => 'number',
		'label' => __('Right','fresh-food-restaurant'),
		'section' => 'title_tagline',
	));


    // top header Site Title Color
	$topheadersitetitlecol = esc_html__('#000', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'topheader_sitetitlecol',
    	array(
			'default' => $topheadersitetitlecol,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'topheader_sitetitlecol',
		array(
		    'label'   		=> __('Site Title Color','fresh-food-restaurant'),
		    'section'		=> 'title_tagline',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// top header Tagline Color
	$topheadertaglinecol = esc_html__('#000', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'topheader_taglinecol',
    	array(
			'default' => $topheadertaglinecol,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 4,
		)
	);	

	$wp_customize->add_control( 
		'topheader_taglinecol',
		array(
		    'label'   		=> __('Tagline Color','fresh-food-restaurant'),
		    'section'		=> 'title_tagline',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);
	
 
	/*=========================================
	Fresh Food Restaurant header
	=========================================*/
	$wp_customize->add_section(
        'top_header',
        array(
        	'priority'      => 5,
            'title' 		=> __('Header','fresh-food-restaurant'),
			'panel'  		=> 'header_section',
		)
    );	

	
    $wp_customize->add_setting('freshfoodrestaurant_top_header_tabs', array(
	   'sanitize_callback' => 'wp_kses_post',
	));

	$wp_customize->add_control(new freshfoodrestaurant_Tab_Control($wp_customize, 'freshfoodrestaurant_top_header_tabs', array(
	   'section' => 'top_header',
	   'priority' => 1,
	   'buttons' => array(
	      array(
     		'name' => esc_html__('General', 'fresh-food-restaurant'),
 			'icon' => 'dashicons dashicons-welcome-write-blog',
            'fields' => array(
            	'hide_show_sticky',
				'tophead_fblink',
				'tophead_instalink',
				'tophead_youtubelink',
				'tophead_tiktoklink',
				'topheader_btntext',
				'topheader_btntextlink'
            ),
            'active' => true,
         ),
	      array(
            'name' => esc_html__('Style', 'fresh-food-restaurant'),
            'icon' => 'dashicons dashicons-art',
            'fields' => array(
				'header_topheadbgcolor',
				'header_topheadiconscolor',
				'header_topheadiconshvrcolor',
            	'header_menuscolor',
            	'header_menushovercolor',
            	'header_submenusbgcolor',
            	'header_submenusbordercolor',
            	'header_submenutextcolor',
				'header_submenutexticoncolor',
            	'header_submenusbghovercolor',
            	'header_submenustxthovercolor',
				'header_accountcarticoncolor',
				'header_accountcarticonbgcolor',
				'header_cartnumbercolor',
				'header_cartnumberbgcolor',
            	'header_btntxtcolor',
            	'header_btnbgcolor',
            	'header_btntxthrvcolor'
            ),
         )
	    
    	),
	)));


	// general setting

	// sticky header
	$wp_customize->add_setting( 'hide_show_sticky',array(
        'default' => false,
        'sanitize_callback' => 'freshfoodrestaurant_switch_sanitization'
   	) );
   	$wp_customize->add_control( new freshfoodrestaurant_Toggle_Switch_Custom_Control( $wp_customize, 'hide_show_sticky',array(
        'label' => __( 'Show Sticky Header','fresh-food-restaurant' ),
        'section' => 'top_header'
   	)));


	// tophead fblink
	$topheadfblink = esc_html__('#', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'tophead_fblink',
    	array(
			'default' => $topheadfblink,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 7,
		)
	);	

	$wp_customize->add_control( 
		'tophead_fblink',
		array(
		    'label'   		=> __('Facebook Link','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'text',
			'transport'         => $selective_refresh,
		)  
	);

	// tophead instalink
	$topheadinstalink = esc_html__('#', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'tophead_instalink',
    	array(
			'default' => $topheadinstalink,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 7,
		)
	);	

	$wp_customize->add_control( 
		'tophead_instalink',
		array(
		    'label'   		=> __('Instagtram Link','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'text',
			'transport'         => $selective_refresh,
		)  
	);

	// tophead youtubelink
	$topheadyoutubelink = esc_html__('#', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'tophead_youtubelink',
    	array(
			'default' => $topheadyoutubelink,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 7,
		)
	);	

	$wp_customize->add_control( 
		'tophead_youtubelink',
		array(
		    'label'   		=> __('Youtube Link','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'text',
			'transport'         => $selective_refresh,
		)  
	);

	// tophead tiktoklink
	$topheadtiktoklink = esc_html__('#', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'tophead_tiktoklink',
    	array(
			'default' => $topheadtiktoklink,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 7,
		)
	);	

	$wp_customize->add_control( 
		'tophead_tiktoklink',
		array(
		    'label'   		=> __('Tiktok Link','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'text',
			'transport'         => $selective_refresh,
		)  
	);


	// topheader btntext
	$topheaderbtntext = esc_html__('ORDER ONLINE', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'topheader_btntext',
    	array(
			'default' => $topheaderbtntext,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 7,
		)
	);	

	$wp_customize->add_control( 
		'topheader_btntext',
		array(
		    'label'   		=> __('Button Text','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'text',
			'transport'         => $selective_refresh,
		)  
	);

	// topheader btntextlink
	$topheaderbtntextlink = esc_html__('#', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'topheader_btntextlink',
    	array(
			'default' => $topheaderbtntextlink,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 7,
		)
	);	

	$wp_customize->add_control( 
		'topheader_btntextlink',
		array(
		    'label'   		=> __('Button Link','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'text',
			'transport'         => $selective_refresh,
		)  
	);


	// Style setting

	// header bg Color
	$headerbgcolor = esc_html__('#4E4E4E', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_topheadbgcolor',
    	array(
			'default' => $headerbgcolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_topheadbgcolor',
		array(
		    'label'   		=> __('Top Head BG Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	$headertopheadiconscolor = esc_html__('#fff', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_topheadiconscolor',
    	array(
			'default' => $headertopheadiconscolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_topheadiconscolor',
		array(
		    'label'   		=> __('Top Head Icons Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	$headertopheadiconshvrcolor = esc_html__('#FE9900', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_topheadiconshvrcolor',
    	array(
			'default' => $headertopheadiconshvrcolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_topheadiconshvrcolor',
		array(
		    'label'   		=> __('Top Head Icons Hover Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header menus Color
	$headermenuscolor = esc_html__('#002434', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_menuscolor',
    	array(
			'default' => $headermenuscolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_menuscolor',
		array(
		    'label'   		=> __('Menus Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header menushover Color
	$headermenushovercolor = esc_html__('#FE9900', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_menushovercolor',
    	array(
			'default' => $headermenushovercolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_menushovercolor',
		array(
		    'label'   		=> __('Menus Hover & Active Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	$headersubmenusbgcolor = esc_html__('#fff', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_submenusbgcolor',
    	array(
			'default' => $headersubmenusbgcolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_submenusbgcolor',
		array(
		    'label'   		=> __('SubMenus BG Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	$headersubmenusbordercolor = esc_html__('#FE9900', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_submenusbordercolor',
    	array(
			'default' => $headersubmenusbordercolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_submenusbordercolor',
		array(
		    'label'   		=> __('SubMenus Border Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);


	// header submenutext Color
	$headersubmenutextcolor = esc_html__('#FE9900', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_submenutextcolor',
    	array(
			'default' => $headersubmenutextcolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_submenutextcolor',
		array(
		    'label'   		=> __('SubMenus Text Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header submenutexticon Color
	$headersubmenutexticoncolor = esc_html__('#000', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_submenutexticoncolor',
    	array(
			'default' => $headersubmenutexticoncolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_submenutexticoncolor',
		array(
		    'label'   		=> __('SubMenus Text Icon Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header submenusbghover Color
	$headersubmenusbghovercolor = esc_html__('#FE9900', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_submenusbghovercolor',
    	array(
			'default' => $headersubmenusbghovercolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_submenusbghovercolor',
		array(
		    'label'   		=> __('SubMenus BG Hover Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header submenustxthover Color
	$headersubmenustxthovercolor = esc_html__('#fff', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_submenustxthovercolor',
    	array(
			'default' => $headersubmenustxthovercolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_submenustxthovercolor',
		array(
		    'label'   		=> __('SubMenus Text Hover Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header accountcarticon Color
	$headeraccountcarticoncolor = esc_html__('#000', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_accountcarticoncolor',
    	array(
			'default' => $headeraccountcarticoncolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_accountcarticoncolor',
		array(
		    'label'   		=> __('Account & Cart Icon Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header accountcarticonbg Color
	$headeraccountcarticonbgcolor = esc_html__('#fff', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_accountcarticonbgcolor',
    	array(
			'default' => $headeraccountcarticonbgcolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_accountcarticonbgcolor',
		array(
		    'label'   		=> __('Account & Cart Icon BG Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header cartnumber Color
	$headercartnumbercolor = esc_html__('#fff', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_cartnumbercolor',
    	array(
			'default' => $headercartnumbercolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_cartnumbercolor',
		array(
		    'label'   		=> __('Cart Number Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header cartnumberbg Color
	$headercartnumberbgcolor = esc_html__('#FE9900', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_cartnumberbgcolor',
    	array(
			'default' => $headercartnumberbgcolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_cartnumberbgcolor',
		array(
		    'label'   		=> __('Cart Number BG Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);
	

	// header btntxt Color
	$headermailtxtcolor = esc_html__('#fff', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_btntxtcolor',
    	array(
			'default' => $headermailtxtcolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_btntxtcolor',
		array(
		    'label'   		=> __('Button Text Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);

	// header btnbg Color
	$headermailtxthovercolor = esc_html__('#FE9900', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_btnbgcolor',
    	array(
			'default' => $headermailtxthovercolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_btnbgcolor',
		array(
		    'label'   		=> __('Button BG Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);
	

	// header btntxthrv Color
	$headerbordercolor = esc_html__('#002434', 'fresh-food-restaurant' );
	$wp_customize->add_setting(
    	'header_btntxthrvcolor',
    	array(
			'default' => $headerbordercolor,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'wp_kses_post',
			'priority'      => 3,
		)
	);	

	$wp_customize->add_control( 
		'header_btntxthrvcolor',
		array(
		    'label'   		=> __('Button Text Hover Color','fresh-food-restaurant'),
		    'section'		=> 'top_header',
			'type' 			=> 'color',
			'transport'         => $selective_refresh,
		)  
	);



	$wp_customize->register_control_type('freshfoodrestaurant_Tab_Control');
	$wp_customize->register_panel_type( 'freshfoodrestaurant_WP_Customize_Panel' );
	$wp_customize->register_section_type( 'freshfoodrestaurant_WP_Customize_Section' );

}
add_action( 'customize_register', 'freshfoodrestaurant_header_settings' );



if ( class_exists( 'WP_Customize_Panel' ) ) {
  	class freshfoodrestaurant_WP_Customize_Panel extends WP_Customize_Panel {
	   public $panel;
	   public $type = 'freshfoodrestaurant_panel';
	   public function json() {

	      $array = wp_array_slice_assoc( (array) $this, array( 'id', 'description', 'priority', 'type', 'panel', ) );
	      $array['title'] = html_entity_decode( $this->title, ENT_QUOTES, get_bloginfo( 'charset' ) );
	      $array['content'] = $this->get_content();
	      $array['active'] = $this->active();
	      $array['instanceNumber'] = $this->instance_number;
	      return $array;
    	}
  	}
}

if ( class_exists( 'WP_Customize_Section' ) ) {
  	class freshfoodrestaurant_WP_Customize_Section extends WP_Customize_Section {
	   public $section;
	   public $type = 'freshfoodrestaurant_section';
	   public function json() {

	      $array = wp_array_slice_assoc( (array) $this, array( 'id', 'description', 'priority', 'panel', 'type', 'description_hidden', 'section', ) );
	      $array['title'] = html_entity_decode( $this->title, ENT_QUOTES, get_bloginfo( 'charset' ) );
	      $array['content'] = $this->get_content();
	      $array['active'] = $this->active();
	      $array['instanceNumber'] = $this->instance_number;

	      if ( $this->panel ) {
	        $array['customizeAction'] = sprintf( 'Customizing &#9656; %s', esc_html( $this->manager->get_panel( $this->panel )->title ) );
	      } else {
	        $array['customizeAction'] = 'Customizing';
	      }
	      return $array;
    	}
  	}
}






