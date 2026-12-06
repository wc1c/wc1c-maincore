<?php defined('ABSPATH') || exit;

use Wc1c\Main\Admin\About\Config;

$license_file = plugin_dir_path(WC1C_PLUGIN_FILE) . 'license.txt';
$license_text = file_exists($license_file) ? file_get_contents($license_file) : '';
$license_found = $license_text !== '';
$services_url = Config::getSectionUrl('services');
?>

<div class="wc1c-about mt-2">
	<div class="wc1c-box wc1c-license-top">
		<div class="wc1c-license-terms">
			<p><?php esc_html_e('The WC1C core is distributed under GPLv3+: you may study, modify and install it on any number of sites, including commercial ones. You do not need to pay to use the plugin — not a single core feature is disabled until payment.', 'wc1c-maincore'); ?></p>
			<p><?php esc_html_e('Development and maintenance take time: compatibility checks with WordPress and WooCommerce, bug triage and testing of exchange schemas. The license does not cover these costs — they are carried by the people who run the project.', 'wc1c-maincore'); ?></p>
		</div>
		<a class="wc1c-license-side" href="<?php echo esc_url($services_url); ?>">
			<h3><?php esc_html_e('Reliability for money', 'wc1c-maincore'); ?></h3>
			<p><?php esc_html_e('Do not trust free software? Services provide updates, extensions and support — paid, but predictable. Need services — install the service plugin. The core license does not change because of this.', 'wc1c-maincore'); ?></p>
		</a>
	</div>

	<div class="wc1c-box wc1c-license-document">
		<?php if($license_found): ?>
			<div class="wc1c-license-layout">
				<div class="wc1c-license-tabs" role="tablist" aria-label="<?php esc_attr_e('License language', 'wc1c-maincore'); ?>">
					<button type="button" class="wc1c-license-tab wc1c-license-tab--active" role="tab" aria-selected="true" aria-controls="wc1c-license-en" id="wc1c-license-tab-en"><?php esc_html_e('English', 'wc1c-maincore'); ?></button>
				</div>
				<pre class="wc1c-license-text wc1c-license-panel" role="tabpanel" id="wc1c-license-en" aria-labelledby="wc1c-license-tab-en" tabindex="0"><?php echo esc_html($license_text); ?></pre>
			</div>
		<?php else: ?>
			<p class="wc1c-license-missing">
				<span class="dashicons dashicons-warning" aria-hidden="true"></span>
				<?php esc_html_e('The license.txt file was not found in the plugin directory.', 'wc1c-maincore'); ?>
			</p>
		<?php endif; ?>
	</div>
</div>
