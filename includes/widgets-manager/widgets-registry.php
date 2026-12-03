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
		),
	),

	'core' => array(
		'label'       => esc_html__( 'Core Widgets', 'kodely-widgets-for-elementor' ),
		'description' => esc_html__( 'Accordion, section titles, text editors, and counters.', 'kodely-widgets-for-elementor' ),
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
		),
	),

	);
} )();
