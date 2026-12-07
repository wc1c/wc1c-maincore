<?php namespace Wc1c\Main\Admin\About;

defined('ABSPATH') || exit;

/**
 * HostingsRegistry
 *
 * Single source of truth for recommended hostings.
 *
 * @package Wc1c\Main\Admin\About
 */
final class HostingsRegistry
{
	/**
	 * Get all hostings
	 *
	 * @return array
	 */
	public static function getAll(): array
	{
		$default =
		[
			'netangels' =>
			[
				'title' => esc_html__('NetAngels', 'wc1c-maincore'),
				'description' => esc_html__('Virtual hosting by the Russian provider NetAngels: Tier III data centers in Yekaterinburg, hourly billing, free website migration.', 'wc1c-maincore'),
				'facts' =>
				[
					[ 'value' => '2003', 'label' => esc_html__('founded', 'wc1c-maincore') ],
					[ 'value' => 'Tier III', 'label' => esc_html__('data centers, Yekaterinburg', 'wc1c-maincore') ],
					[ 'value' => '24/7', 'label' => esc_html__('technical support', 'wc1c-maincore') ],
					[ 'value' => 'RU', 'label' => esc_html__('data location', 'wc1c-maincore') ],
				],
				'intro' =>
				[
					esc_html__('Priced below the market, plans can be upgraded on the fly without moving, built-in DDoS protection, a convenient control panel and all the necessary software updated on time. Together this gives a calm and predictable website operation.', 'wc1c-maincore'),
					esc_html__('Legal entities get closing documents, and a website is migrated free of charge.', 'wc1c-maincore'),
				],
				'sections' =>
				[
					[
						'title' => esc_html__('About the provider', 'wc1c-maincore'),
						'items' =>
						[
							esc_html__('Internet-Pro LLC, operating since 2003.', 'wc1c-maincore'),
							esc_html__('Own Tier III data centers in Yekaterinburg.', 'wc1c-maincore'),
							esc_html__('Customer data is hosted in Russia.', 'wc1c-maincore'),
							esc_html__('More than 35,000 customers trust their websites to it.', 'wc1c-maincore'),
							esc_html__('A website can be moved to another account in two clicks.', 'wc1c-maincore'),
						],
					],
					[
						'title' => esc_html__('Technologies', 'wc1c-maincore'),
						'items' =>
						[
							esc_html__('PHP, MySQL, Nginx and Apache included by default.', 'wc1c-maincore'),
							esc_html__('Python, Node.js and Ruby for custom tasks.', 'wc1c-maincore'),
							esc_html__('One-click install of WordPress, Bitrix, Joomla and Drupal.', 'wc1c-maincore'),
							esc_html__('Unlimited MySQL databases.', 'wc1c-maincore'),
							esc_html__('Let’s Encrypt SSL with automatic renewal.', 'wc1c-maincore'),
						],
					],
					[
						'title' => esc_html__('Backups and support', 'wc1c-maincore'),
						'items' =>
						[
							esc_html__('Daily automatic website backups.', 'wc1c-maincore'),
							esc_html__('Backups are stored in a separate data center.', 'wc1c-maincore'),
							esc_html__('Websites are isolated from each other, antivirus enabled.', 'wc1c-maincore'),
							esc_html__('Specialists help with setup and optimization.', 'wc1c-maincore'),
							esc_html__('Support is available around the clock.', 'wc1c-maincore'),
						],
					],
				],
				'note' => esc_html__('Data verified against netangels.ru in December 2026. Current plans and terms are on the provider’s website.', 'wc1c-maincore'),
				'promo' => 'u131507',
				'cta' => esc_html__('View plans', 'wc1c-maincore'),
				'url' => Config::getHostingUrl('netangels', ['ref' => 1]),
				'class' => 'wc1c-hosting--netangels',
				'recommended' => true,
			],
		];

		/**
		 * Filter hostings list
		 *
		 * @param array $default
		 */
		$hostings = apply_filters('wc1c_about_hostings', $default);

		return is_array($hostings) ? $hostings : $default;
	}
}