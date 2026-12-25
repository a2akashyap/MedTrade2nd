<?php
/**
 * Editable sections per template. Defaults are the copy from the original website.
 *
 * Contexts: front, about, what-we-do, solutions, partnerships, quality, contact,
 * page (any other page, e.g. legal pages), solution, post.
 *
 * Links may be root-relative ("/contact/"); they resolve against the site URL.
 * Image defaults use "stock:<key>" — a photo bundled with the theme and imported into
 * the Media Library (see inc/media.php). Saved image values are attachment IDs.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

// Reusable sub-field sets.
$icon_title_text = array(
	'icon'  => array(
		'label' => 'Icon',
		'type'  => 'icon',
	),
	'title' => array(
		'label' => 'Title',
		'type'  => 'text',
	),
	'text'  => array(
		'label' => 'Text',
		'type'  => 'textarea',
		'rows'  => 2,
	),
);
$icon_text       = array(
	'icon' => array(
		'label' => 'Icon',
		'type'  => 'icon',
	),
	'text' => array(
		'label' => 'Text',
		'type'  => 'text',
	),
);

$guarantee_items = array(
	array(
		'icon'  => 'life-buoy',
		'title' => 'We are here to assist you',
		'text'  => 'We follow you every step of the way.',
	),
	array(
		'icon'  => 'messages-square',
		'title' => 'We communicate effectively',
		'text'  => 'We understand your issues, anticipate your needs and inform you of any significant developments.',
	),
	array(
		'icon'  => 'badge-check',
		'title' => 'Good distribution practice',
		'text'  => 'We source only from certified, reliable and efficient suppliers and manufacturers.',
	),
	array(
		'icon'  => 'warehouse',
		'title' => 'Quality in our warehouse',
		'text'  => 'Medicines are consistently stored, transported and handled under suitable conditions, as required by the marketing authorisation or product specification.',
	),
	array(
		'icon'  => 'truck',
		'title' => 'We can reach you',
		'text'  => 'We work only with the best logistics partners to deliver products with the highest standards of quality and flexibility.',
	),
	array(
		'icon'  => 'headset',
		'title' => 'Active customer care',
		'text'  => 'We put our clients first, with a relentless focus on delivering a service that excels.',
	),
);

$business_items = array(
	array(
		'icon'  => 'store',
		'title' => 'Pharmacies',
		'text'  => 'We manage and operate pharmacies across the Maldives.',
	),
	array(
		'icon'  => 'hospital',
		'title' => 'Medical clinics',
		'text'  => 'We operate and manage medical clinics, including multi-speciality health centres developed with Apollo Healthcare.',
	),
	array(
		'icon'  => 'truck',
		'title' => 'Distribution',
		'text'  => 'We distribute healthcare and branded beauty products from a portfolio of more than 20,000 products.',
	),
);

$icon_help = 'Icon names come from <a href="https://lucide.dev/icons/" target="_blank" rel="noopener noreferrer">lucide.dev/icons</a> (for example <code>heart-pulse</code>).';

return array(

	/* ------------------------------------------------------------------
	 * Shared: page hero + SEO
	 * --------------------------------------------------------------- */
	'page_hero'          => array(
		'title'       => 'Page hero',
		'contexts'    => array( 'about', 'what-we-do', 'solutions', 'partnerships', 'quality', 'contact', 'page' ),
		'description' => 'The large heading uses the page title. The background photo is the page’s Featured image (set it in the sidebar); the image below is only used when no Featured image is set.',
		'fields'      => array(
			'hero_eyebrow' => array(
				'label'   => 'Eyebrow (small label above the title)',
				'type'    => 'text',
				'default' => '',
			),
			'hero_heading' => array(
				'label'   => 'Heading (optional)',
				'type'    => 'text',
				'default' => '',
				'help'    => 'Leave empty to use the page title. Wrap words in &lt;em&gt; for the accent colour.',
			),
			'hero_intro'   => array(
				'label'   => 'Intro',
				'type'    => 'textarea',
				'rows'    => 2,
				'default' => '',
			),
			'hero_image'   => array(
				'label'   => 'Fallback background image',
				'type'    => 'image',
				'default' => '',
			),
			'show_cta'     => array(
				'label'   => 'Call-to-action banner',
				'type'    => 'checkbox',
				'text'    => 'Show the "Let’s talk" banner at the bottom of this page',
				'default' => '1',
			),
			'cta_title'    => array(
				'label'   => 'Banner heading (optional)',
				'type'    => 'text',
				'default' => '',
				'help'    => 'Leave empty to use the site-wide banner text from Appearance → Customize.',
			),
			'cta_intro'    => array(
				'label'   => 'Banner text (optional)',
				'type'    => 'textarea',
				'rows'    => 2,
				'default' => '',
			),
		),
	),

	'seo'                => array(
		'title'       => 'SEO',
		'contexts'    => array( 'front', 'about', 'what-we-do', 'solutions', 'partnerships', 'quality', 'contact', 'page', 'solution', 'post' ),
		'position'    => 'normal',
		'description' => 'Used for the browser title, search results and social sharing. These fields are ignored when an SEO plugin (Yoast, Rank Math, AIOSEO, SEOPress) is active.',
		'fields'      => array(
			'seo_title'       => array(
				'label'   => 'SEO title',
				'type'    => 'text',
				'default' => '',
				'help'    => 'Leave empty for “Page title | Site name”.',
			),
			'seo_description' => array(
				'label'   => 'Meta description',
				'type'    => 'textarea',
				'rows'    => 2,
				'default' => '',
				'help'    => 'About 150 characters.',
			),
			'seo_noindex'     => array(
				'label'   => 'Search engines',
				'type'    => 'checkbox',
				'text'    => 'Hide this page from search engines (noindex)',
				'default' => '0',
			),
		),
	),

	/* ------------------------------------------------------------------
	 * Home page
	 * --------------------------------------------------------------- */
	'front_hero'         => array(
		'title'    => 'Home: Hero',
		'contexts' => array( 'front' ),
		'fields'   => array(
			'hero_badge'     => array(
				'label'   => 'Badge',
				'type'    => 'text',
				'default' => 'Healthcare solutions · Maldives',
			),
			'hero_title'     => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'A single window for all your <em>healthcare needs.</em>',
				'help'    => 'Wrap words in &lt;em&gt; for the accent colour.',
			),
			'hero_lead'      => array(
				'label'   => 'Intro',
				'type'    => 'textarea',
				'rows'    => 3,
				'default' => 'Medtrade brings the latest medical technology, pharmaceuticals and complete hospital solutions to the Maldives, backed by consultancy, project management and after-sales service.',
			),
			'hero_btn1_text' => array(
				'label'   => 'Main button text',
				'type'    => 'text',
				'default' => 'Explore solutions',
			),
			'hero_btn1_url'  => array(
				'label'   => 'Main button link',
				'type'    => 'url',
				'default' => '/solutions/',
			),
			'hero_btn2_text' => array(
				'label'   => 'Second button text',
				'type'    => 'text',
				'default' => 'Contact us',
			),
			'hero_btn2_url'  => array(
				'label'   => 'Second button link',
				'type'    => 'url',
				'default' => '/contact/',
			),
			'hero_trust'     => array(
				'label'   => 'Trust line',
				'type'    => 'text',
				'default' => 'Serving government, semi-government & private hospitals',
			),
			'hero_image'     => array(
				'label'   => 'Background image',
				'type'    => 'image',
				'default' => 'stock:surgical-team',
				'help'    => 'A Featured image on this page replaces it.',
			),
			'hero_cards'     => array(
				'label'     => 'Highlight cards',
				'type'      => 'repeater',
				'add_label' => 'Add card',
				'help'      => $icon_help,
				'sub'       => array(
					'icon'  => array(
						'label' => 'Icon',
						'type'  => 'icon',
					),
					'title' => array(
						'label' => 'Title',
						'type'  => 'text',
					),
					'text'  => array(
						'label' => 'Text',
						'type'  => 'text',
					),
					'url'   => array(
						'label' => 'Link',
						'type'  => 'url',
					),
				),
				'default'   => array(
					array(
						'icon'  => 'handshake',
						'title' => 'Apollo Clinic JV',
						'text'  => 'Multi-speciality health centres with Asia’s largest healthcare group',
						'url'   => '/partnerships/',
					),
					array(
						'icon'  => 'award',
						'title' => 'Exclusive dealer',
						'text'  => 'Narang Medical · Maldives & Sri Lanka',
						'url'   => '/partnerships/',
					),
					array(
						'icon'  => 'badge-check',
						'title' => 'FDA · CE · UL',
						'text'  => 'Standards across our solutions',
						'url'   => '/quality/',
					),
				),
			),
		),
	),

	'front_stats'        => array(
		'title'    => 'Home: Key figures',
		'contexts' => array( 'front' ),
		'fields'   => array(
			'stats' => array(
				'label'     => 'Figures',
				'type'      => 'repeater',
				'add_label' => 'Add figure',
				'help'      => 'Numbers count up when scrolled into view. Use verified figures only.',
				'sub'       => array(
					'label'  => array(
						'label' => 'Label (for screen readers)',
						'type'  => 'text',
					),
					'number' => array(
						'label' => 'Number',
						'type'  => 'number',
					),
					'suffix' => array(
						'label' => 'Suffix (e.g. +)',
						'type'  => 'text',
					),
					'text'   => array(
						'label' => 'Description',
						'type'  => 'text',
					),
				),
				'default'   => array(
					array(
						'label'  => 'Experience',
						'number' => '3',
						'suffix' => '+',
						'text'   => 'Years leading healthcare solutions in the Maldives',
					),
					array(
						'label'  => 'Portfolio',
						'number' => '20000',
						'suffix' => '+',
						'text'   => 'Products in a growing portfolio',
					),
					array(
						'label'  => 'Solutions',
						'number' => '9',
						'suffix' => '',
						'text'   => 'Specialist solution areas',
					),
					array(
						'label'  => 'Reach',
						'number' => '2',
						'suffix' => '',
						'text'   => 'Countries with exclusive dealerships: Maldives & Sri Lanka',
					),
				),
			),
		),
	),

	'front_about'        => array(
		'title'    => 'Home: Who we are',
		'contexts' => array( 'front' ),
		'fields'   => array(
			'about_eyebrow'   => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Who we are',
			),
			'about_title'     => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Enriching the quality of life of every partner, caregiver and patient',
			),
			'about_intro'     => array(
				'label'   => 'Intro',
				'type'    => 'text',
				'default' => 'Medtrade is a healthcare innovator and solutions provider, focused on health, comfort and happiness.',
			),
			'about_text'      => array(
				'label'   => 'Text',
				'type'    => 'textarea',
				'default' => 'We serve governmental, semi-governmental and private hospitals, and bring in-home patients the latest clinical and IT solutions. Strategic partnerships give our clients access to an international network of prestigious healthcare operators through a single touch-point.',
			),
			'motto_label'     => array(
				'label'   => 'Motto label',
				'type'    => 'text',
				'default' => 'Our motto',
			),
			'motto_text'      => array(
				'label'   => 'Motto',
				'type'    => 'text',
				'default' => 'Experience is better when shared',
			),
			'about_link_text' => array(
				'label'   => 'Link text',
				'type'    => 'text',
				'default' => 'More about Medtrade',
			),
			'about_link_url'  => array(
				'label'   => 'Link',
				'type'    => 'url',
				'default' => '/about/',
			),
			'about_image'     => array(
				'label'   => 'Image',
				'type'    => 'image',
				'default' => 'stock:clinician-tablet',
			),
			'about_image_alt' => array(
				'label'   => 'Image description (alt text)',
				'type'    => 'text',
				'default' => 'Clinician reviewing patient information on a tablet',
			),
			'about_note'      => array(
				'label'   => 'Floating note on the image',
				'type'    => 'text',
				'default' => 'Consultancy, project management & after-sales service',
			),
		),
	),

	'front_business'     => array(
		'title'    => 'Home: What we do',
		'contexts' => array( 'front' ),
		'fields'   => array(
			'wwd_eyebrow'  => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'What we do',
			),
			'wwd_title'    => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Pharmacies, clinics and distribution under one roof',
			),
			'wwd_intro'    => array(
				'label'   => 'Intro',
				'type'    => 'text',
				'default' => 'A growing portfolio of more than 20,000 products, delivered through our own operations across the Maldives.',
			),
			'wwd_btn_text' => array(
				'label'   => 'Button text',
				'type'    => 'text',
				'default' => 'Explore what we do',
			),
			'wwd_btn_url'  => array(
				'label'   => 'Button link',
				'type'    => 'url',
				'default' => '/what-we-do/',
			),
			'wwd_items'    => array(
				'label'     => 'Cards',
				'type'      => 'repeater',
				'add_label' => 'Add card',
				'help'      => $icon_help,
				'sub'       => $icon_title_text,
				'default'   => $business_items,
			),
		),
	),

	'front_solutions'    => array(
		'title'       => 'Home: Solutions carousel & ticker',
		'contexts'    => array( 'front' ),
		'description' => 'Slides come from <strong>Solutions</strong> in the admin menu (title, summary, icon, highlights and Featured image of each solution).',
		'fields'      => array(
			'sol_eyebrow'   => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Our solutions',
			),
			'sol_title'     => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'End-to-end solutions across the hospital',
			),
			'sol_intro'     => array(
				'label'   => 'Intro',
				'type'    => 'text',
				'default' => 'From critical care and surgery to imaging, oncology and infection control.',
			),
			'sol_btn_text'  => array(
				'label'   => 'Button text',
				'type'    => 'text',
				'default' => 'View all solutions',
			),
			'sol_btn_url'   => array(
				'label'   => 'Button link',
				'type'    => 'url',
				'default' => '/solutions/',
			),
			'sol_autoplay'  => array(
				'label'   => 'Autoplay delay (milliseconds)',
				'type'    => 'number',
				'default' => '6000',
			),
			'marquee_items' => array(
				'label'   => 'Scrolling ticker (below “Who we are”)',
				'type'    => 'lines',
				'default' => '',
				'help'    => 'One item per line. Leave empty to list every solution.',
			),
		),
	),

	'front_guarantee'    => array(
		'title'    => 'Home: Our guarantee',
		'contexts' => array( 'front' ),
		'fields'   => array(
			'g_eyebrow'   => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Our guarantee',
			),
			'g_title'     => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'We follow you every step of the way',
			),
			'g_intro'     => array(
				'label'   => 'Intro',
				'type'    => 'text',
				'default' => 'We take great pride in the quality of the products and services we offer.',
			),
			'g_image'     => array(
				'label'   => 'Image',
				'type'    => 'image',
				'default' => 'stock:pharmaceuticals',
			),
			'g_image_alt' => array(
				'label'   => 'Image description (alt text)',
				'type'    => 'text',
				'default' => 'Pharmaceutical products prepared for distribution',
			),
			'g_items'     => array(
				'label'     => 'Points',
				'type'      => 'repeater',
				'add_label' => 'Add point',
				'help'      => $icon_help,
				'sub'       => $icon_title_text,
				'default'   => $guarantee_items,
			),
		),
	),

	'front_partners'     => array(
		'title'    => 'Home: Partnerships',
		'contexts' => array( 'front' ),
		'fields'   => array(
			'p_eyebrow'  => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Partnerships',
			),
			'p_title'    => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Trusted partnerships with global healthcare leaders',
			),
			'p_intro'    => array(
				'label'   => 'Intro',
				'type'    => 'text',
				'default' => 'Strategic partnerships are a large part of our success.',
			),
			'p_btn_text' => array(
				'label'   => 'Button text',
				'type'    => 'text',
				'default' => 'Our partnerships',
			),
			'p_btn_url'  => array(
				'label'   => 'Button link',
				'type'    => 'url',
				'default' => '/partnerships/',
			),
			'p_items'    => array(
				'label'     => 'Partner cards',
				'type'      => 'repeater',
				'add_label' => 'Add partner',
				'help'      => 'The first card is shown as the large dark feature card.',
				'sub'       => array(
					'label' => array(
						'label' => 'Label',
						'type'  => 'text',
					),
					'name'  => array(
						'label' => 'Name',
						'type'  => 'text',
					),
					'text'  => array(
						'label' => 'Text',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
				'default'   => array(
					array(
						'label' => 'Joint venture',
						'name'  => 'Apollo Healthcare — India',
						'text'  => 'A landmark agreement with Asia’s largest healthcare group to develop and operate Apollo Health Center – Apollo Clinic multi-speciality health centres in Malé and the regions.',
					),
					array(
						'label' => 'Exclusive dealership',
						'name'  => 'Narang Medical',
						'text'  => 'Exclusive dealer for Narang Medical and its subsidiary brands in the Maldives and Sri Lanka.',
					),
					array(
						'label' => 'Ultrasound',
						'name'  => 'Samsung Medison',
						'text'  => 'Newly developed ultrasound systems with accurate imaging and ergonomic design.',
					),
					array(
						'label' => 'Exclusive dealership',
						'name'  => 'Laboratory chemicals',
						'text'  => 'Exclusive Maldives dealership for a world-famous laboratory chemical brand.',
					),
				),
			),
		),
	),

	'process'            => array(
		'title'    => 'How we work (process steps)',
		'contexts' => array( 'front', 'solutions' ),
		'fields'   => array(
			'process_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'How we work',
			),
			'process_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'From first consultation to after-sales service',
			),
			'process_steps'   => array(
				'label'     => 'Steps',
				'type'      => 'repeater',
				'add_label' => 'Add step',
				'help'      => 'Steps are numbered automatically. ' . $icon_help,
				'sub'       => $icon_title_text,
				'default'   => array(
					array(
						'icon'  => 'message-square',
						'title' => 'Consultation',
						'text'  => 'We understand your clinical, operational and budget needs and advise on the right solution.',
					),
					array(
						'icon'  => 'clipboard-list',
						'title' => 'Design & project management',
						'text'  => 'We plan and manage your project from specification to delivery timelines.',
					),
					array(
						'icon'  => 'truck',
						'title' => 'Supply & installation',
						'text'  => 'We supply from certified manufacturers, and installation follows FDA and CE regulations.',
					),
					array(
						'icon'  => 'wrench',
						'title' => 'After-sales service',
						'text'  => 'We stay with you after handover, with ongoing support and customer care.',
					),
				),
			),
		),
	),

	'front_quality'      => array(
		'title'    => 'Home: Quality standards',
		'contexts' => array( 'front' ),
		'fields'   => array(
			'q_eyebrow'   => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Quality standards',
			),
			'q_title'     => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'The same high quality of service, for every client',
			),
			'q_intro'     => array(
				'label'   => 'Intro',
				'type'    => 'textarea',
				'rows'    => 2,
				'default' => 'A continually updated quality management policy, tailor-made SOPs for every department, and protocols for integrity, ethics and confidentiality.',
			),
			'q_standards' => array(
				'label'   => 'Standards (one per line)',
				'type'    => 'lines',
				'default' => "FDA\nCE\nUL Listing\nGreenguard\nGood distribution practice",
			),
			'q_btn_text'  => array(
				'label'   => 'Button text',
				'type'    => 'text',
				'default' => 'Our quality standards',
			),
			'q_btn_url'   => array(
				'label'   => 'Button link',
				'type'    => 'url',
				'default' => '/quality/',
			),
		),
	),

	/* ------------------------------------------------------------------
	 * About
	 * --------------------------------------------------------------- */
	'about_story'        => array(
		'title'    => 'About: Who we are',
		'contexts' => array( 'about' ),
		'fields'   => array(
			'story_eyebrow'   => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Who we are',
			),
			'story_title'     => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'More than a supplier',
			),
			'story_text'      => array(
				'label'   => 'Text (one paragraph per line)',
				'type'    => 'textarea',
				'rows'    => 8,
				'default' => "We are dedicated to redefining the future of the healthcare industry and improving the quality of everyone’s life. Medtrade goes beyond supplying healthcare solutions: we also offer consultancy, project management and after-sales services.\n\nMedtrade leads the Maldives’ healthcare industry by providing the latest solutions and the most sophisticated technology, raising overall health performance and expectations.\n\nWith more than three years of experience in the industry, Medtrade has advised and enabled numerous caregivers in the Maldives to operate seamlessly through an array of healthcare management solutions. Our clients include governmental and semi-governmental hospitals, private hospitals and in-home patients.",
			),
			'story_image'     => array(
				'label'   => 'Image',
				'type'    => 'image',
				'default' => 'stock:hospital-ward',
			),
			'story_image_alt' => array(
				'label'   => 'Image description (alt text)',
				'type'    => 'text',
				'default' => 'Hospital ward with modern patient equipment',
			),
		),
	),

	'about_achievements' => array(
		'title'    => 'About: Achievements',
		'contexts' => array( 'about' ),
		'fields'   => array(
			'ach_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Achievements',
			),
			'ach_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Built on partnership, ready for new markets',
			),
			'ach_text'    => array(
				'label'   => 'Text (one paragraph per line)',
				'type'    => 'textarea',
				'rows'    => 8,
				'default' => "Part of our success comes from strategic partnerships that give us access to an international network of prestigious healthcare operators through a single touch-point.\n\nMedtrade entered the Maldives market as Medtrade Healthcare Solutions, and has since met the healthcare market’s demand while earning customers’ trust and loyalty.\n\nThere are plenty of opportunities in the domestic and global market, but few organisations can capture them. At Medtrade, we are proud to be the first to open new markets and accept new challenges, and we continue to grow into surrounding countries.",
			),
		),
	),

	'about_vm'           => array(
		'title'    => 'About: Vision & mission',
		'contexts' => array( 'about' ),
		'fields'   => array(
			'vision_eyebrow'  => array(
				'label'   => 'Vision eyebrow',
				'type'    => 'text',
				'default' => 'Our vision',
			),
			'vision_title'    => array(
				'label'   => 'Vision heading',
				'type'    => 'text',
				'default' => 'The partner of choice',
			),
			'vision_text'     => array(
				'label'   => 'Vision text',
				'type'    => 'textarea',
				'rows'    => 2,
				'default' => 'To be the partner of choice for best-in-class, innovative healthcare solution providers in the Maldives.',
			),
			'mission_eyebrow' => array(
				'label'   => 'Mission eyebrow',
				'type'    => 'text',
				'default' => 'Our mission',
			),
			'mission_title'   => array(
				'label'   => 'Mission heading',
				'type'    => 'text',
				'default' => 'Superior, cost-effective care',
			),
			'mission_text'    => array(
				'label'   => 'Mission text',
				'type'    => 'textarea',
				'rows'    => 5,
				'default' => 'To provide superior-quality, cost-effective services and solutions to the healthcare community, and to help transform care delivery and improve partners’ experience through innovative, digitalised concepts. These are delivered by passionate employees who strive to support customers and are proud to work for us. Medtrade will ensure the growth, profitability, continuity and satisfaction of all its stakeholders.',
			),
		),
	),

	'about_values'       => array(
		'title'    => 'About: Values',
		'contexts' => array( 'about' ),
		'fields'   => array(
			'values_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Our values',
			),
			'values_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'What guides our work',
			),
			'values_items'   => array(
				'label'     => 'Values',
				'type'      => 'repeater',
				'add_label' => 'Add value',
				'help'      => $icon_help,
				'sub'       => $icon_text,
				'default'   => array(
					array(
						'icon' => 'users',
						'text' => 'Customer centricity',
					),
					array(
						'icon' => 'gauge',
						'text' => 'Efficiency',
					),
					array(
						'icon' => 'flame',
						'text' => 'Engaged and motivated',
					),
					array(
						'icon' => 'scale',
						'text' => 'Accountability and transparency',
					),
					array(
						'icon' => 'lightbulb',
						'text' => 'Innovation',
					),
					array(
						'icon' => 'award',
						'text' => 'Excellence',
					),
				),
			),
		),
	),

	'about_org'          => array(
		'title'    => 'About: Organisation',
		'contexts' => array( 'about' ),
		'fields'   => array(
			'org_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'The organisation',
			),
			'org_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'It’s always the people who make the difference',
			),
			'org_intro'   => array(
				'label'   => 'Intro',
				'type'    => 'textarea',
				'rows'    => 3,
				'default' => 'Our team of experienced managers leads a group of young, passionate people with a strong work ethic. We put our clients first and work alongside them every step of the way.',
			),
			'org_levels'  => array(
				'label'     => 'Organisation chart (top to bottom)',
				'type'      => 'repeater',
				'add_label' => 'Add level',
				'sub'       => array(
					'style' => array(
						'label'   => 'Style',
						'type'    => 'select',
						'options' => array(
							'top'     => 'Dark (leadership)',
							'accent'  => 'Teal (directors)',
							'default' => 'Light (managers)',
						),
					),
					'nodes' => array(
						'label' => 'Positions (one per line)',
						'type'  => 'lines',
						'rows'  => 4,
					),
				),
				'default'   => array(
					array(
						'style' => 'top',
						'nodes' => 'Board of Directors',
					),
					array(
						'style' => 'top',
						'nodes' => 'Managing Director',
					),
					array(
						'style' => 'accent',
						'nodes' => "Director – Healthcare Products\nDirector – Healthcare Operations",
					),
					array(
						'style' => 'default',
						'nodes' => "Manager – Healthcare Division\nManager – Pharmacy Operations\nManager – Pharmaceutical\nManager – Clinic Operations",
					),
				),
			),
		),
	),

	/* ------------------------------------------------------------------
	 * What we do
	 * --------------------------------------------------------------- */
	'wwd_lines'          => array(
		'title'    => 'What we do: Our business',
		'contexts' => array( 'what-we-do' ),
		'fields'   => array(
			'lines_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Our business',
			),
			'lines_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Three ways we serve the Maldives',
			),
			'lines_items'   => array(
				'label'     => 'Cards',
				'type'      => 'repeater',
				'add_label' => 'Add card',
				'help'      => $icon_help,
				'sub'       => $icon_title_text,
				'default'   => $business_items,
			),
		),
	),

	'wwd_brands'         => array(
		'title'    => 'What we do: Brands',
		'contexts' => array( 'what-we-do' ),
		'fields'   => array(
			'brands_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Our brands',
			),
			'brands_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'The Medco family',
			),
			'brands_intro'   => array(
				'label'   => 'Intro',
				'type'    => 'text',
				'default' => 'Our pharmacy, health and healthcare operations trade under the Medco name.',
			),
			'brands_items'   => array(
				'label'     => 'Brands',
				'type'      => 'repeater',
				'add_label' => 'Add brand',
				'sub'       => array(
					'name' => array(
						'label' => 'Name',
						'type'  => 'text',
					),
					'sub'  => array(
						'label' => 'Sub-label',
						'type'  => 'text',
					),
				),
				'default'   => array(
					array(
						'name' => 'Medco',
						'sub'  => 'Pharmacy',
					),
					array(
						'name' => 'Medco',
						'sub'  => 'Health Guard',
					),
					array(
						'name' => 'Medco',
						'sub'  => 'Healthcare',
					),
				),
			),
		),
	),

	'wwd_portfolio'      => array(
		'title'    => 'What we do: Product portfolio',
		'contexts' => array( 'what-we-do' ),
		'fields'   => array(
			'portfolio_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Product portfolio',
			),
			'portfolio_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'What we supply',
			),
			'portfolio_intro'   => array(
				'label'   => 'Intro',
				'type'    => 'text',
				'default' => 'Sourced only from certified, reliable and efficient suppliers and manufacturers.',
			),
			'portfolio_items'   => array(
				'label'     => 'Categories',
				'type'      => 'repeater',
				'add_label' => 'Add category',
				'help'      => $icon_help,
				'sub'       => $icon_text,
				'default'   => array(
					array(
						'icon' => 'stethoscope',
						'text' => 'Branded medical equipment',
					),
					array(
						'icon' => 'pill',
						'text' => 'Generic medicines',
					),
					array(
						'icon' => 'lock-keyhole',
						'text' => 'Psychotropic & controlled drugs',
					),
					array(
						'icon' => 'building-2',
						'text' => 'Hospital lines',
					),
					array(
						'icon' => 'tablets',
						'text' => 'OTC products',
					),
					array(
						'icon' => 'flask-conical',
						'text' => 'Parapharmaceutical products',
					),
					array(
						'icon' => 'syringe',
						'text' => 'Medical devices',
					),
					array(
						'icon' => 'sparkles',
						'text' => 'Cosmetic & beauty products',
					),
					array(
						'icon' => 'leaf',
						'text' => 'Food supplements',
					),
					array(
						'icon' => 'paw-print',
						'text' => 'Veterinary medicines',
					),
				),
			),
		),
	),

	'wwd_highlight'      => array(
		'title'    => 'What we do: Highlight banner',
		'contexts' => array( 'what-we-do' ),
		'fields'   => array(
			'highlight_icon'  => array(
				'label'   => 'Icon',
				'type'    => 'icon',
				'default' => 'store',
			),
			'highlight_title' => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Europe’s finest incontinence products',
				'help'    => 'Leave empty to hide the banner.',
			),
			'highlight_text'  => array(
				'label'   => 'Text',
				'type'    => 'text',
				'default' => 'Now available in our stores.',
			),
		),
	),

	/* ------------------------------------------------------------------
	 * Solutions overview
	 * --------------------------------------------------------------- */
	'solutions_grid'     => array(
		'title'       => 'Solutions: Cards',
		'contexts'    => array( 'solutions' ),
		'description' => 'The cards list every published item under <strong>Solutions</strong> in the admin menu, in their “Order” (Page Attributes).',
		'fields'      => array(
			'grid_link_text' => array(
				'label'   => 'Card link text',
				'type'    => 'text',
				'default' => 'Learn more',
			),
			'show_process'   => array(
				'label'   => 'Process section',
				'type'    => 'checkbox',
				'text'    => 'Show the “How we work” steps below the cards',
				'default' => '1',
			),
		),
	),

	/* ------------------------------------------------------------------
	 * Partnerships
	 * --------------------------------------------------------------- */
	'partners_list'      => array(
		'title'    => 'Partnerships: Partners',
		'contexts' => array( 'partnerships' ),
		'fields'   => array(
			'partners_items' => array(
				'label'     => 'Partners',
				'type'      => 'repeater',
				'add_label' => 'Add partner',
				'help'      => 'The first partner is shown as the large dark feature card. Put each paragraph on its own line.',
				'sub'       => array(
					'label'     => array(
						'label' => 'Label',
						'type'  => 'text',
					),
					'name'      => array(
						'label' => 'Name',
						'type'  => 'text',
					),
					'text'      => array(
						'label' => 'Text',
						'type'  => 'textarea',
						'rows'  => 3,
					),
					'link_text' => array(
						'label' => 'Link text (optional)',
						'type'  => 'text',
					),
					'link_url'  => array(
						'label' => 'Link',
						'type'  => 'url',
					),
				),
				'default'   => array(
					array(
						'label'     => 'Joint venture partnership',
						'name'      => 'Apollo Healthcare — India',
						'text'      => "Medtrade Private Limited has signed a landmark agreement with Apollo Healthcare, India, Asia’s largest healthcare group, to develop and operate Apollo Health Center – Apollo Clinic multi-speciality health centres in the capital, Malé, and the regions.\nOur goal is to continuously transform healthcare delivery standards in the Maldives and make quality healthcare accessible to all Maldivians.",
						'link_text' => '',
						'link_url'  => '',
					),
					array(
						'label'     => 'Exclusive dealership · Maldives & Sri Lanka',
						'name'      => 'Narang Medical',
						'text'      => 'We hold the exclusive dealership for Narang Medical and its subsidiary brands in the Maldives and Sri Lanka.',
						'link_text' => '',
						'link_url'  => '',
					),
					array(
						'label'     => 'Exclusive dealership · Maldives',
						'name'      => 'Laboratory chemicals',
						'text'      => 'We partner with a world-famous laboratory chemical brand as its exclusive dealer for the Maldives.',
						'link_text' => '',
						'link_url'  => '',
					),
					array(
						'label'     => 'Ultrasound solutions',
						'name'      => 'Samsung Medison',
						'text'      => 'Comprehensive ultrasound solutions for OB/GYN, general imaging, point of care, cardiology and primary care, with accurate imaging and comfortable, ergonomic design.',
						'link_text' => 'Ultrasound solutions',
						'link_url'  => '/solutions/ultrasound-solutions/',
					),
					array(
						'label'     => 'Specialist partners',
						'name'      => 'Industry-leading suppliers',
						'text'      => 'Exclusive partnerships with market leaders across diagnostic imaging, hospital rooms, oncology and sterilisation, so we can offer complete, standards-compliant solutions.',
						'link_text' => 'Explore solutions',
						'link_url'  => '/solutions/',
					),
				),
			),
		),
	),

	/* ------------------------------------------------------------------
	 * Quality
	 * --------------------------------------------------------------- */
	'quality_policy'     => array(
		'title'    => 'Quality: Policy',
		'contexts' => array( 'quality' ),
		'fields'   => array(
			'policy_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Our policy',
			),
			'policy_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'A quality management policy that keeps improving',
			),
			'policy_text'    => array(
				'label'   => 'Text (one paragraph per line)',
				'type'    => 'textarea',
				'rows'    => 8,
				'default' => "We operate a quality management policy that is continually updated and reappraised, so that the highest level of service is delivered at all times.\n\nEvery department has tailor-made standard operating procedures that act as guides for efficient, effective service delivery. These procedures include instructions on service delivery methods and on the safety and security of clients, among other things.\n\nProtocols govern integrity, ethics, confidentiality of information and other aspects of service provision and staff wellbeing. We aim to agree a service standard with each client and monitor our performance against it.",
			),
		),
	),

	'quality_guarantee'  => array(
		'title'    => 'Quality: Our guarantee',
		'contexts' => array( 'quality' ),
		'fields'   => array(
			'qg_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Our guarantee',
			),
			'qg_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'What you can expect from us',
			),
			'qg_items'   => array(
				'label'     => 'Points',
				'type'      => 'repeater',
				'add_label' => 'Add point',
				'help'      => $icon_help,
				'sub'       => $icon_title_text,
				'default'   => $guarantee_items,
			),
		),
	),

	'quality_compliance' => array(
		'title'    => 'Quality: Compliance',
		'contexts' => array( 'quality' ),
		'fields'   => array(
			'comp_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Compliance',
			),
			'comp_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Standards referenced across our solutions',
			),
			'comp_items'   => array(
				'label'     => 'Items',
				'type'      => 'repeater',
				'add_label' => 'Add item',
				'help'      => $icon_help,
				'sub'       => $icon_text,
				'default'   => array(
					array(
						'icon' => 'bed-double',
						'text' => 'Hospital rooms: FDA, CE, UL Listing & Greenguard',
					),
					array(
						'icon' => 'scan-line',
						'text' => 'Diagnostic imaging: installation per FDA & CE regulations',
					),
					array(
						'icon' => 'shield-plus',
						'text' => 'PPE & infection control: FDA & CE certified',
					),
				),
			),
		),
	),

	/* ------------------------------------------------------------------
	 * Contact
	 * --------------------------------------------------------------- */
	'contact_details'    => array(
		'title'       => 'Contact: Details',
		'contexts'    => array( 'contact' ),
		'description' => 'The address, email, phone and website come from <strong>Appearance → Customize → Company details</strong>, so they stay the same in the footer and on this page.',
		'fields'      => array(
			'details_eyebrow' => array(
				'label'   => 'Eyebrow',
				'type'    => 'text',
				'default' => 'Get in touch',
			),
			'details_title'   => array(
				'label'   => 'Heading',
				'type'    => 'text',
				'default' => 'Medtrade Private Limited',
			),
		),
	),

	'contact_form'       => array(
		'title'       => 'Contact: Enquiry form',
		'contexts'    => array( 'contact' ),
		'description' => 'Enquiries are emailed to the address set in <strong>Appearance → Customize → Enquiry form</strong> and saved under <strong>Enquiries</strong> in the admin menu.',
		'fields'      => array(
			'form_solutions'     => array(
				'label'   => '“Enquiry about” list',
				'type'    => 'checkbox',
				'text'    => 'Include every solution in a “Solutions” group',
				'default' => '1',
			),
			'form_topics'        => array(
				'label'   => 'Other topics (one per line, shown in a “Business” group)',
				'type'    => 'lines',
				'default' => "Pharmacy products\nClinics\nDistribution / product portfolio\nPartnership opportunity\nSomething else",
			),
			'form_consent'       => array(
				'label'   => 'Consent text',
				'type'    => 'text',
				'default' => 'I agree to Medtrade contacting me about this enquiry. See our <a href="{privacy_url}">privacy policy</a>.',
				'help'    => '<code>{privacy_url}</code> is replaced with the link to your privacy policy page.',
			),
			'form_button'        => array(
				'label'   => 'Button text',
				'type'    => 'text',
				'default' => 'Send enquiry',
			),
			'form_success_title' => array(
				'label'   => 'Success heading',
				'type'    => 'text',
				'default' => 'Thank you — enquiry received',
			),
			'form_success_text'  => array(
				'label'   => 'Success message',
				'type'    => 'text',
				'default' => 'Our team will get back to you shortly.',
			),
		),
	),

	'contact_map'        => array(
		'title'    => 'Contact: Map',
		'contexts' => array( 'contact' ),
		'fields'   => array(
			'map_query' => array(
				'label'   => 'Map location',
				'type'    => 'text',
				'default' => 'Hirundhu Magu, Hulhumalé, Maldives',
				'help'    => 'An address or place name for Google Maps. Leave empty to hide the map.',
			),
		),
	),

	/* ------------------------------------------------------------------
	 * Solution (custom post type)
	 * --------------------------------------------------------------- */
	'solution_details'   => array(
		'title'       => 'Solution details',
		'contexts'    => array( 'solution' ),
		'description' => 'The text in the editor above is the main body of the solution page. The photo is the solution’s <strong>Featured image</strong> (sidebar); it is used in the page header, the article, the home-page carousel and for sharing. Add a list with the CSS class <code>spec-grid</code> for the two-column tick list.',
		'fields'      => array(
			'summary'       => array(
				'label'   => 'Summary',
				'type'    => 'textarea',
				'rows'    => 2,
				'default' => '',
				'help'    => 'One sentence. Shown under the page title, on the Solutions cards and in the home-page carousel.',
			),
			'icon'          => array(
				'label'   => 'Icon',
				'type'    => 'icon',
				'default' => 'circle-check',
			),
			'chips'         => array(
				'label'   => 'Highlights (one per line, carousel only)',
				'type'    => 'lines',
				'default' => '',
			),
			'tag'           => array(
				'label'   => 'Image tag (carousel caption)',
				'type'    => 'text',
				'default' => '',
			),
			'image'         => array(
				'label'   => 'Fallback image',
				'type'    => 'image',
				'default' => '',
				'help'    => 'Only used when no Featured image is set.',
			),
			'image_alt'     => array(
				'label'   => 'Image description (alt text)',
				'type'    => 'text',
				'default' => '',
				'help'    => 'Leave empty to use the alt text saved with the image in the Media Library.',
			),
			'hero_eyebrow'  => array(
				'label'   => 'Eyebrow above the title',
				'type'    => 'text',
				'default' => 'Solution',
			),
			'sidebar_title' => array(
				'label'   => 'Sidebar heading',
				'type'    => 'text',
				'default' => '',
				'help'    => 'Leave empty for “Talk to us about [solution]”.',
			),
			'sidebar_text'  => array(
				'label'   => 'Sidebar text',
				'type'    => 'text',
				'default' => 'Tell us about your facility and requirements, and our team will be in touch.',
			),
		),
	),
);
