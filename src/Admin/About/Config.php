<?php namespace Wc1c\Main\Admin\About;

defined('ABSPATH') || exit;

/**
 * Config
 *
 * Central config for About section external links.
 * Services URL will be changed once service plugin is released.
 *
 * @package Wc1c\Main\Admin\About
 */
final class Config
{
	/**
	 * Services URL
	 *
	 * @return string
	 */
	public static function getServicesUrl(): string
	{
		/**
		 * Filter services URL
		 *
		 * @param string $url
		 */
		return (string) apply_filters('wc1c_about_services_url', 'https://wc1c.info');
	}

	/**
	 * Service plugin ZIP URL
	 *
	 * @return string
	 */
	public static function getServicePluginZipUrl(): string
	{
		/**
		 * Filter service plugin ZIP URL
		 *
		 * @param string $url
		 */
		return (string) apply_filters('wc1c_about_service_plugin_zip_url', self::getServicesUrl() . '/wopository/wc1c-services.zip');
	}

	/**
	 * Service plugin main file, relative to the plugins directory
	 *
	 * @return string
	 */
	public static function getServicePluginFile(): string
	{
		/**
		 * Filter service plugin main file
		 *
		 * @param string $file
		 */
		return (string) apply_filters('wc1c_about_services_plugin_file', 'wc1c-services/wc1c-services.php');
	}

	/**
	 * Documentation URL
	 *
	 * @return string
	 */
	public static function getDocsUrl(): string
	{
		return (string) apply_filters('wc1c_about_docs_url', 'https://wc1c.info/docs');
	}

	/**
	 * Is services tab enabled
	 *
	 * The service plugin exists and is distributed separately, so the tab is shown
	 * by default. Return false to hide it.
	 *
	 * @return bool
	 */
	public static function isServicesEnabled(): bool
	{
		/**
		 * Filter services tab state
		 *
		 * @param bool $enabled
		 */
		return (bool) apply_filters('wc1c_about_services_enabled', true);
	}

	/**
	 * Get single hosting page URL
	 *
	 * @param string $hosting_id
	 * @param array $args Extra query arguments
	 * @return string
	 */
	public static function getHostingUrl(string $hosting_id, array $args = []): string
	{
		$query =
		[
			'page' => 'wc1c',
			'section' => 'about',
			'do_about' => 'hostings',
			'hosting_id' => sanitize_key($hosting_id),
		];

		if(!empty($args))
		{
			$query = array_merge($query, $args);
		}

		$url = add_query_arg($query, admin_url('admin.php'));

		/**
		 * Filter single hosting URL
		 *
		 * @param string $url
		 * @param string $hosting_id
		 */
		return (string) apply_filters('wc1c_about_hosting_url', $url, $hosting_id);
	}

	/**
	 * NetAngels referral URL
	 *
	 * Kept in code so it does not appear in the page markup.
	 *
	 * @return string
	 */
	public static function getNetangelsReferralUrl(): string
	{
		/**
		 * Filter NetAngels referral URL
		 *
		 * @param string $url
		 */
		return (string) apply_filters('wc1c_about_netangels_referral_url', 'https://netangels.ru/?p_ref=u131507');
	}

	/**
	 * Get About sub-section URL
	 *
	 * @param string $sub
	 * @return string
	 */
	public static function getSectionUrl(string $sub = 'main'): string
	{
		$url = add_query_arg
		(
			[
				'page' => 'wc1c',
				'section' => 'about',
				'do_about' => sanitize_key($sub),
			],
			admin_url('admin.php')
		);

		return (string) apply_filters('wc1c_about_section_url', $url, $sub);
	}
}
