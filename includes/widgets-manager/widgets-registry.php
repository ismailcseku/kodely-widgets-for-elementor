<?php
/**
 * Registry of every Elementor widget shipped by Kodely Widgets.
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return ( static function () {
	$ns = 'KodelyAddons\\Widgets\\';

	return array(

	'general' => array(
		'label'       => esc_html__( 'Content Widgets', 'kodely-widgets-for-elementor' ),
		'description' => esc_html__( 'Blocks for teams, services, galleries, testimonials, features, counters, and process steps.', 'kodely-widgets-for-elementor' ),
		'widgets'     => array(
			'team-block' => array(
				'label'  => esc_html__( 'Team Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TeamBlock\\TM_Elementor_TeamBlock',
				'folder' => 'widgets/team-block',
			),
			'testimonial-block' => array(
				'label'  => esc_html__( 'Testimonial Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TestimonialBlock\\TM_Elementor_TestimonialBlock',
				'folder' => 'widgets/testimonial-block',
			),
			'service-block' => array(
				'label'  => esc_html__( 'Service Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'ServiceBlock\\TM_Elementor_ServiceBlock',
				'folder' => 'widgets/service-block',
			),
			'image-gallery' => array(
				'label'  => esc_html__( 'Image Gallery', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'ImageGallery\\TM_Elementor_Image_Gallery',
				'folder' => 'widgets/image-gallery',
			),
			'features-block' => array(
				'label'  => esc_html__( 'Features Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'FeaturesBlock\\TM_Elementor_FeaturesBlock',
				'folder' => 'widgets/features-block',
			),
			'counter-block' => array(
				'label'  => esc_html__( 'Counter Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'CounterBlock\\TM_Elementor_CounterBlock',
				'folder' => 'widgets/counter-block',
			),
			'working-block' => array(
				'label'  => esc_html__( 'Working Process Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'WorkingBlock\\TM_Elementor_WorkingBlock',
				'folder' => 'widgets/working-block',
			),
			'award-block' => array(
				'label'  => esc_html__( 'Award Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'AwardBlock\\TM_Elementor_AwardBlock',
				'folder' => 'widgets/award-block',
			),
			'pricing-block' => array(
				'label'  => esc_html__( 'Pricing Block', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'PricingBlock\\TM_Elementor_PricingBlock',
				'folder' => 'widgets/pricing-block',
			),
			'pricing-plan' => array(
				'label'  => esc_html__( 'Pricing Plan', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'PricingPlan\\TM_Elementor_Pricing_Plan',
				'folder' => 'widgets/pricing-plan',
			),
			'theme-button' => array(
				'label'  => esc_html__( 'Theme Button', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'ThemeButton\\TM_Elementor_Theme_Button',
				'folder' => 'widgets/theme-button',
			),
			'swiper-carousel-arrow' => array(
				'label'  => esc_html__( 'Swiper Carousel Arrow', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Swiper_Carousel_Arrow',
				'folder' => 'widgets/swiper-carousel-arrow',
			),
			'clients-logo' => array(
				'label'  => esc_html__( 'Clients Logo', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Clients_logo',
				'folder' => 'widgets/clients-logo',
			),
			'blog' => array(
				'label'  => esc_html__( 'Blog / News Grid', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'Blog\\TM_Elementor_Blog',
				'folder' => 'cpt/blog',
			),
			'circle-text' => array(
				'label'  => esc_html__( 'Circle Text', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Circle_Text',
				'folder' => 'widgets/circle-text',
			),
			'before-after-slider' => array(
				'label'  => esc_html__( 'Before After Slider', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Before_After_Slider',
				'folder' => 'widgets/before-after-slider',
			),
		),
	),

	'core' => array(
		'label'       => esc_html__( 'Core Widgets', 'kodely-widgets-for-elementor' ),
		'description' => esc_html__( 'Accordion, titles, text, lists, forms, and animated layers.', 'kodely-widgets-for-elementor' ),
		'widgets'     => array(
			'accordion' => array(
				'label'  => esc_html__( 'Accordion', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'Accordion\\TM_Elementor_Accordion',
				'folder' => 'widgets/accordion',
			),
			'section-title' => array(
				'label'  => esc_html__( 'Section Title', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Section_Title',
				'folder' => 'widgets/section-title',
			),
			'text-editor' => array(
				'label'  => esc_html__( 'Text Editor', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_TextEditor',
				'folder' => 'widgets/text-editor',
			),
			'text-editor-advanced' => array(
				'label'  => esc_html__( 'Text Editor Advanced', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_TextEditorAdvanced',
				'folder' => 'widgets/text-editor-advanced',
			),
			'funfact-counter' => array(
				'label'  => esc_html__( 'Funfact Counter', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Funfact_Counter',
				'folder' => 'widgets/funfact-counter',
			),
			'animated-layers' => array(
				'label'  => esc_html__( 'Animated Layers', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Animated_Layers',
				'folder' => 'widgets/animated-layers',
			),
			'contact-form-7' => array(
				'label'  => esc_html__( 'Contact Form 7', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_Contact_Form_7',
				'folder' => 'widgets/contact-form-7',
			),
			'list' => array(
				'label'  => esc_html__( 'List', 'kodely-widgets-for-elementor' ),
				'class'  => $ns . 'TM_Elementor_List',
				'folder' => 'widgets/list',
			),
		),
	),

	);
} )();
