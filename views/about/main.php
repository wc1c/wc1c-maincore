<?php defined('ABSPATH') || exit;

use Wc1c\Main\Admin\About\Config;

/**
 * Overview sub-section
 *
 * @var array $args
 */

$services_url = $args['services_url'] ?? Config::getSectionUrl('services');
$license_url = $args['license_url'] ?? Config::getSectionUrl('license');
?>

<div class="wc1c-about mt-2">
	<div class="wc1c-hero wc1c-hero--overview">
		<div class="wc1c-hero-head">
			<div class="wc1c-hero-brand">
				<span class="wc1c-hero-logo dashicons dashicons-admin-plugins" aria-hidden="true"></span>
				<div class="wc1c-hero-titles">
					<h2><?php echo esc_html($args['plugin_name']); ?></h2>
				</div>
			</div>
			<div class="wc1c-hero-meta">
				<span class="wc1c-badge">v<?php echo esc_html($args['plugin_version']); ?></span>
				<a class="wc1c-badge wc1c-badge--license" href="<?php echo esc_url($license_url); ?>"><?php esc_html_e('GPLv3+', 'wc1c-maincore'); ?></a>
			</div>
		</div>

		<p class="wc1c-hero-description">
			<?php esc_html_e('The plugin connects WooCommerce with 1C: CommerceML, OData and other exchange protocols. Products, categories, prices, stock, images and attributes are loaded from 1C using conversion rules configured for a specific setup.', 'wc1c-maincore'); ?>
		</p>
	</div>

	<div class="wc1c-box wc1c-terms">
		<p>
			<?php
			printf(
				/* translators: %s: link to the license tab */
				esc_html__('Distributed under %1$s with no restrictions: install it on any number of sites, including commercial ones. You do not need to pay to use the plugin — not a single core feature is disabled until payment. No license hassle or registration — download it and start using it.', 'wc1c-maincore'),
				'<a href="' . esc_url($license_url) . '">' . esc_html__('GPLv3+', 'wc1c-maincore') . '</a>'
			);
			?>
		</p>
		<p>
			<?php
			printf(
				/* translators: %s: link to the license tab */
				esc_html__('Development and maintenance take time: compatibility checks with new WordPress and WooCommerce versions, bug triage, fixes and testing of exchange schemas. %1$s does not cover these costs — the project is sustained by service payments, hosting through partner links and contributor fixes.', 'wc1c-maincore'),
				'<a href="' . esc_url($license_url) . '">' . esc_html__('License', 'wc1c-maincore') . '</a>'
			);
			?>
		</p>
	</div>

	<div class="wc1c-cards">
		<div class="wc1c-card wc1c-card--services">
			<div class="wc1c-card-head">
				<div class="wc1c-card-icon"><span class="dashicons dashicons-awards" aria-hidden="true"></span></div>
				<span class="wc1c-primary-label"><?php esc_html_e('primary source', 'wc1c-maincore'); ?></span>
			</div>
			<h3><?php esc_html_e('Services', 'wc1c-maincore'); ?></h3>
			<p><?php esc_html_e('For those who take part in the life of the project, not just use the plugin: propose ideas, report problems and vote for changes. Need services and stability — install the official service plugin.', 'wc1c-maincore'); ?></p>
			<a class="button button-primary" href="<?php echo esc_url($services_url); ?>">
				<?php esc_html_e('What is included and how to install', 'wc1c-maincore'); ?>
			</a>
		</div>

		<div class="wc1c-card wc1c-card--hosting">
			<h3><?php esc_html_e('Recommended hosting', 'wc1c-maincore'); ?></h3>
			<p><?php esc_html_e('We do not run our own hosting: we looked at the market and picked verified options with promo codes. It is cheaper for you than choosing on your own, and the commission goes into plugin development.', 'wc1c-maincore'); ?></p>
			<a class="button" href="<?php echo esc_url(Config::getSectionUrl('hostings')); ?>">
				<?php esc_html_e('View hosting', 'wc1c-maincore'); ?>
			</a>
		</div>

		<div class="wc1c-card wc1c-card--code">
			<h3><?php esc_html_e('Become a contributor', 'wc1c-maincore'); ?></h3>
			<p><?php esc_html_e('No money is an option too.', 'wc1c-maincore'); ?><br />
                <?php esc_html_e('You are professionals — you will find the right places yourselves: programmers will find the repositories, translators — where to translate, the rest — where to fix the documentation or send a patch. There is no separate instruction here and there hardly will be.', 'wc1c-maincore'); ?></p>
        </div>
	</div>

</div>