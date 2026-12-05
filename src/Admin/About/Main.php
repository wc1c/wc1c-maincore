<?php namespace Wc1c\Main\Admin\About;

defined('ABSPATH') || exit;

use Wc1c\Main\Abstracts\ScreenAbstract;
use Wc1c\Main\Traits\SingletonTrait;

/**
 * Main
 *
 * @package Wc1c\Main\Admin\About
 */
class Main extends ScreenAbstract
{
	use SingletonTrait;

	/**
	 * Build and output
	 */
	public function output()
	{
		$plugin_main_file = defined('WC1C_PLUGIN_FILE') ? WC1C_PLUGIN_FILE : '';

		if(!function_exists('get_plugin_data'))
		{
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugin_data = $plugin_main_file && file_exists($plugin_main_file) ? get_plugin_data($plugin_main_file, false, false) : [];

		$args =
		[
			'plugin_name' => 'WC1C',
			'plugin_version' => !empty($plugin_data['Version']) ? $plugin_data['Version'] : wc1c()->environment()->get('wc1c_version', '1.0.0'),
			'hostings' => HostingsRegistry::getAll(),
			'hostings_url' => Config::getSectionUrl('hostings'),
			'services_url' => Config::getSectionUrl('services'),
			'license_url' => Config::getSectionUrl('license'),
			'docs_url' => Config::getDocsUrl(),
		];

		wc1c()->views()->getView('about/main.php', $args);
	}
}