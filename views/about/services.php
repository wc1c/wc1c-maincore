<?php defined('ABSPATH') || exit;

use Wc1c\Main\Admin\About\Config;

/**
 * Services sub-section
 *
 * @var array $args
 */

$service_plugin_zip_url = $args['service_plugin_zip_url'] ?? Config::getServicePluginZipUrl();
$upload_url = $args['upload_url'] ?? self_admin_url('update.php?action=upload-plugin');
$plugins_url = $args['plugins_url'] ?? self_admin_url('plugins.php');
$status = $args['status'] ?? 'missing';
?>
<div class="wc1c-about mt-2">
	<div class="wc1c-box wc1c-services-top">
		<div class="wc1c-services-terms">
			<p><?php esc_html_e('WC1C services are for those who take part in the life of the project, not just drain every last drop out of the plugin. Without active users of the service plugin the fate of the project will be bleak and it will simply die off. More users: more capabilities, more updates.', 'wc1c-maincore'); ?></p>
			<p><?php esc_html_e('The project is complex and aimed at commercial use. It grows thanks to active users of the service plugin: their votes and requests determine what comes next, and they themselves get more useful capabilities and more frequent updates. The services are constantly improved and refined.', 'wc1c-maincore'); ?></p>
		</div>
	</div>

	<div class="wc1c-services-layout">
		<div class="wc1c-block wc1c-services-heading">
			<div class="wc1c-block-head">
				<h2>
					<?php esc_html_e('What the services give you', 'wc1c-maincore'); ?>
				</h2>
			</div>
		</div>

		<div class="wc1c-services-main">
			<div class="wc1c-services-grid">
                <div class="wc1c-box wc1c-box--accent">
                    <h3><span class="dashicons dashicons-shield-alt" aria-hidden="true"></span><?php esc_html_e('Code support', 'wc1c-maincore'); ?></h3>
                    <p><?php esc_html_e('The code needs support and updates several times a month. Within the services a monthly audit and compatibility update takes place.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('The more users, the better quality and the more updates.', 'wc1c-maincore'); ?></p>
                </div>
				<div class="wc1c-box wc1c-box--accent">
					<h3><span class="dashicons dashicons-update-alt" aria-hidden="true"></span><?php esc_html_e('Frequent updates outside WP.org', 'wc1c-maincore'); ?></h3>
					<p><?php esc_html_e('In the official repository updates are released when WordPress versions are updated.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('For service users updates are released as they become ready and do not depend on the official WordPress servers.', 'wc1c-maincore'); ?></p>
				</div>
				<div class="wc1c-box wc1c-box--accent">
					<h3><span class="dashicons dashicons-admin-plugins" aria-hidden="true"></span><?php esc_html_e('Extensions in one click', 'wc1c-maincore'); ?></h3>
					<p><?php esc_html_e('Install and update official extensions in one click. No archive juggling.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('Free extensions install right away. Paid extensions require activation.', 'wc1c-maincore'); ?></p>
				</div>
                <div class="wc1c-box wc1c-box--accent">
                    <h3><span class="dashicons dashicons-clock" aria-hidden="true"></span><?php esc_html_e('Change service', 'wc1c-maincore'); ?></h3>
                    <p><?php esc_html_e('A comparison between the installed and the new version before updating. You decide whether to update now or wait.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('Each change also comes with an extended description and additional related information, which is available too.', 'wc1c-maincore'); ?></p>
                </div>
                <div class="wc1c-box wc1c-box--accent">
                    <h3><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span><?php esc_html_e('Voting for changes', 'wc1c-maincore'); ?></h3>
                    <p><?php esc_html_e('The ability to vote for other people ideas in the change service.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('The more license codes, the higher the weight of your vote and the faster fixes land in new releases.', 'wc1c-maincore'); ?></p>
                </div>
                <div class="wc1c-box wc1c-box--accent">
                    <h3><span class="dashicons dashicons-lightbulb" aria-hidden="true"></span><?php esc_html_e('Proposing changes', 'wc1c-maincore'); ?></h3>
                    <p><?php esc_html_e('The ability to propose changes that are published in the change service and then implemented by voting.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('Before publication a specialist processes it, adds details and issues a verdict.', 'wc1c-maincore'); ?></p>
                </div>
                <div class="wc1c-box wc1c-box--accent">
                    <h3><span class="dashicons dashicons-shield" aria-hidden="true"></span><?php esc_html_e('Compatibility guarantee', 'wc1c-maincore'); ?></h3>
                    <p><?php esc_html_e('New WordPress and WooCommerce — compatibility patches are released with priority.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('Everything is fixed and tested in advance before the versions are released.', 'wc1c-maincore'); ?></p>
                </div>
                <div class="wc1c-box wc1c-box--accent">
                    <h3><span class="dashicons dashicons-sos" aria-hidden="true"></span><?php esc_html_e('Support availability', 'wc1c-maincore'); ?></h3>
                    <p><?php esc_html_e('There is no free full personal support. Within the services technical capabilities for support are provided.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('The response and its quality are not guaranteed. For a quality answer additional hourly paid services are used.', 'wc1c-maincore'); ?></p>
                </div>
                <div class="wc1c-box wc1c-box--accent">
                    <h3><span class="dashicons dashicons-email-alt" aria-hidden="true"></span><?php esc_html_e('Convenience when contacting support', 'wc1c-maincore'); ?></h3>
                    <p><?php esc_html_e('When contacting official support you do not have to provide any data for analysis.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('An active license code is enough. The required data will be collected automatically.', 'wc1c-maincore'); ?></p>
                </div>
				<div class="wc1c-box wc1c-box--accent">
					<h3><span class="dashicons dashicons-text-page" aria-hidden="true"></span><?php esc_html_e('Sending event logs', 'wc1c-maincore'); ?></h3>
					<p><?php esc_html_e('If necessary you can send event logs directly to the team to improve the plugin and find errors.', 'wc1c-maincore'); ?></p>
                    <p><?php esc_html_e('The logs contain no confidential information and sending them is optional.', 'wc1c-maincore'); ?></p>
                </div>
			</div>
		</div>

		<div class="wc1c-services-install">
			<div class="wc1c-box wc1c-box--accent">
				<h2>
					<span class="dashicons dashicons-download" aria-hidden="true"></span>
					<?php esc_html_e('Service plugin installation', 'wc1c-maincore'); ?>
				</h2>

				<?php if('missing' === $status) : ?>
					<ol class="wc1c-install-steps">
						<li><?php esc_html_e('Download the service plugin archive using the button below.', 'wc1c-maincore'); ?></li>
						<li><?php esc_html_e('Select this file in the upload form and press Install Now.', 'wc1c-maincore'); ?></li>
						<li><?php esc_html_e('After installation activate the plugin on the standard WordPress screen.', 'wc1c-maincore'); ?></li>
					</ol>
					<p class="wc1c-actions">
						<a class="button button-primary" href="<?php echo esc_url($service_plugin_zip_url); ?>" download>
							<?php esc_html_e('Download plugin archive', 'wc1c-maincore'); ?>
						</a>
					</p>
					<form class="wc1c-upload-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url($upload_url); ?>" data-wc1c-upload>
						<?php wp_nonce_field('plugin-upload'); ?>
						<label class="wc1c-dropzone" for="wc1c-service-pluginzip">
							<span class="dashicons dashicons-upload" aria-hidden="true"></span>
							<span class="wc1c-dropzone-title"><?php esc_html_e('Drop the ZIP here', 'wc1c-maincore'); ?></span>
							<span class="wc1c-dropzone-hint"><?php esc_html_e('or click to choose a file', 'wc1c-maincore'); ?></span>
							<span class="wc1c-dropzone-file"></span>
							<input type="file" id="wc1c-service-pluginzip" name="pluginzip" accept=".zip" required />
						</label>
						<button type="submit" class="button button-primary wc1c-upload-submit" name="install-plugin-submit" id="install-plugin-submit"><?php esc_html_e('Install Now', 'wc1c-maincore'); ?></button>
					</form>
				<?php elseif('installed' === $status) : ?>
					<p><?php esc_html_e('The service plugin is already installed but not active. Activate it on the WordPress plugins page to get the services.', 'wc1c-maincore'); ?></p>
					<p class="wc1c-actions">
						<a class="button button-primary" href="<?php echo esc_url($plugins_url); ?>">
							<?php esc_html_e('Go to plugins', 'wc1c-maincore'); ?>
						</a>
					</p>
				<?php else : ?>
					<p><?php esc_html_e('The service plugin is installed and active — the services are available from its interface.', 'wc1c-maincore'); ?></p>
					<p class="wc1c-actions">
						<a class="button" href="<?php echo esc_url($plugins_url); ?>">
							<?php esc_html_e('Go to plugins', 'wc1c-maincore'); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
