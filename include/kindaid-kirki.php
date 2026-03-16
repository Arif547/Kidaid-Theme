
<?php

//Kirki Customize

new \Kirki\Panel(
	'kindaid_panel',
	[
		'priority'    => 10,
		'title'       => esc_html__( 'KindAid Options', 'kirki' ),
		'description' => esc_html__( 'Kindaid all Option Description.', 'kirki' ),
	]
);


//Header Button Section

new \Kirki\Section(
	'header_info_section',
	[
		'title'       => esc_html__( 'Header Information', 'kirki' ),
		'description' => esc_html__( 'Header Information Description.', 'kirki' ),
		'panel'       => 'kindaid_panel',
		'priority'    => 160,
	]
);


new \Kirki\Field\Text(
	[
		'settings' => 'button_text',
		'label'    => esc_html__( 'Button Text', 'kirki' ),
		'section'  => 'header_info_section',
		'default'  => esc_html__( 'Donate Now', 'kirki' ),
		'priority' => 10,
	]
);
new \Kirki\Field\Text(
	[
		'settings' => 'button_url',
		'label'    => esc_html__( 'Button URL', 'kirki' ),
		'section'  => 'header_info_section',
		'default'  => esc_html__( '#', 'kirki' ),
		'priority' => 10,
	]
);

//Header Logo Section

new \Kirki\Section(
	'header_logo_section',
	[
		'title'       => esc_html__( 'Header Logo', 'kirki' ),
		'description' => esc_html__( 'Header logo set.', 'kirki' ),
		'panel'       => 'kindaid_panel',
		'priority'    => 160,
	]
);


new \Kirki\Field\Image(
	[
		'settings'    => 'logo',
		'label'       => esc_html__( 'Main Logo', 'kirki' ),
		'description' => esc_html__( 'Set You Logo.', 'kirki' ),
		'section'     => 'header_logo_section',
		'default'     => '',
	]
);