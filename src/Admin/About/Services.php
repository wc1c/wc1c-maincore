<?php namespace Wc1c\Main\Admin\About;

defined('ABSPATH') || exit;

use Wc1c\Main\Abstracts\ScreenAbstract;
use Wc1c\Main\Traits\SingletonTrait;

/**
 * Services
 *
 * @package Wc1c\Main\Admin\About
 */
class Services extends ScreenAbstract
{
	use SingletonTrait;

	/**
	 * Build and output
	 */
	public function output()
	{
		if(!function_exists('get_plugins'))
		{
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugin_file = Config::getServicePluginFile();
		$plugins = get_plugins();
		$installed = isset($plugins[$plugin_file]);
		$active = $installed && is_plugin_active($plugin_file);
		$network_active = $installed && is_plugin_active_for_network($plugin_file);

		$status = 'missing';
		if($installed)
		{
			$status = $active || $network_active ? 'active' : 'installed';
		}

		$args =
		[
			'service_plugin_zip_url' => Config::getServicePluginZipUrl(),
			'upload_url' => self_admin_url('update.php?action=upload-plugin'),
			'plugins_url' => self_admin_url('plugins.php'),
			'status' => $status,
		];

		wc1c()->views()->getView('about/services.php', $args);
	}
}
