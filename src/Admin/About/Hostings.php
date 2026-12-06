<?php namespace Wc1c\Main\Admin\About;

defined('ABSPATH') || exit;

use Wc1c\Main\Abstracts\ScreenAbstract;
use Wc1c\Main\Traits\SingletonTrait;

/**
 * Hostings
 *
 * @package Wc1c\Main\Admin\About
 */
class Hostings extends ScreenAbstract
{
	use SingletonTrait;

	/**
	 * Hostings constructor.
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Build and output
	 */
	public function output()
	{
		$hostings = HostingsRegistry::getAll();

		// Nonce не требуется, это только навигационный параметр.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$hosting_id = isset($_GET['hosting_id']) ? sanitize_key(wp_unslash($_GET['hosting_id'])) : '';

		$nav = [];
		foreach($hostings as $key => $hosting)
		{
			$nav[$key] =
			[
				'title' => $hosting['title'],
				'url' => Config::getHostingUrl($key),
			];
		}

		$args =
		[
			'hostings' => $hostings,
			'hostings_nav' => $nav,
			'current_hosting_id' => $hosting_id,
		];

		wc1c()->views()->getView('about/hostings.php', $args);
	}
}
