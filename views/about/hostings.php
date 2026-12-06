<?php defined('ABSPATH') || exit;

use Wc1c\Main\Admin\About\Config;

/**
 * Hostings sub-section
 *
 * One view for all three states of the section:
 *   - a single hosting page (hosting_id is set) — tabs plus the hosting detail;
 *   - the overview with exactly one hosting — the detail without tabs;
 *   - the overview with several hostings — tabs plus the card grid.
 *
 * @var array $args
 */

$hostings = $args['hostings'] ?? \Wc1c\Main\Admin\About\HostingsRegistry::getAll();
$hostings_nav = $args['hostings_nav'] ?? [];
$current_hosting_id = $args['current_hosting_id'] ?? '';
$overview_url = Config::getSectionUrl('hostings');

$is_single = $current_hosting_id !== '' && isset($hostings[$current_hosting_id]);
$single_only = !$is_single && count($hostings) === 1;

if($is_single)
{
	$hosting = $hostings[$current_hosting_id];
}
elseif($single_only)
{
	$current_hosting_id = (string) array_key_first($hostings);
	$hosting = reset($hostings);
}
else
{
	$hosting = [];
}

// Tabs are hidden only for the overview of a single hosting: there is nothing
// to switch between, so the rail would be noise.
$show_tabs = !$single_only;
?>

<div class="wc1c-about mt-2">
	<?php wc1c()->views()->getView('about/hostings-intro.php'); ?>

	<div class="wc1c-box wc1c-hostings-document wc1c-hostings-document--flush">
		<?php if($show_tabs) : ?>
			<div class="wc1c-license-layout wc1c-hosting-layout">
				<?php wc1c()->views()->getView('about/hostings-tabs.php',
				[
					'hostings_nav' => $hostings_nav,
					'current_hosting_id' => $current_hosting_id,
					'overview_url' => $overview_url,
				]); ?>
		<?php endif; ?>

				<?php if($hosting !== []) : ?>
					<div class="wc1c-hosting-single">
						<div class="wc1c-hosting-hero">
							<div class="wc1c-hosting-hero-main">
								<h2><?php echo esc_html($hosting['title']); ?></h2>
								<p><?php echo esc_html($hosting['description']); ?></p>
							</div>

							<?php if(!empty($hosting['promo'])) : ?>
								<div class="wc1c-hosting-coupon">
									<div class="wc1c-hosting-coupon-text">
										<span class="wc1c-hosting-coupon-label"><?php esc_html_e('Promo code', 'wc1c-maincore'); ?></span>
										<code class="wc1c-hosting-coupon-code"><?php echo esc_html($hosting['promo']); ?></code>
									</div>
									<button type="button" class="wc1c-hosting-coupon-copy" data-wc1c-copy-target=".wc1c-hosting-coupon-code" aria-label="<?php esc_attr_e('Copy promo code', 'wc1c-maincore'); ?>" title="<?php esc_attr_e('Copy promo code', 'wc1c-maincore'); ?>"><span class="dashicons dashicons-clipboard" aria-hidden="true"></span><span class="wc1c-hosting-coupon-copy-text"><?php esc_html_e('Copy', 'wc1c-maincore'); ?></span></button>
								</div>
							<?php endif; ?>
						</div>

						<?php if(!empty($hosting['facts']) && is_array($hosting['facts'])) : ?>
							<div class="wc1c-hosting-facts">
								<?php foreach($hosting['facts'] as $fact) : ?>
									<div class="wc1c-hosting-fact">
										<strong><?php echo esc_html($fact['value']); ?></strong>
										<span><?php echo esc_html($fact['label']); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if(!empty($hosting['intro']) && is_array($hosting['intro'])) : ?>
							<div class="wc1c-hosting-intro">
								<?php foreach($hosting['intro'] as $paragraph) : ?>
									<p><?php echo esc_html($paragraph); ?></p>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if(!empty($hosting['sections']) && is_array($hosting['sections'])) : ?>
							<div class="wc1c-hosting-panels">
								<?php foreach($hosting['sections'] as $section) : ?>
									<div class="wc1c-hosting-panel">
										<h3><?php echo esc_html($section['title']); ?></h3>
										<?php if(!empty($section['text'])) : ?>
											<p><?php echo esc_html($section['text']); ?></p>
										<?php endif; ?>
										<?php if(!empty($section['items']) && is_array($section['items'])) : ?>
											<ul>
												<?php foreach($section['items'] as $item) : ?>
													<li><?php echo esc_html($item); ?></li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if(!empty($hosting['note'])) : ?>
							<p class="wc1c-hosting-note"><?php echo esc_html($hosting['note']); ?></p>
						<?php endif; ?>

						<p class="wc1c-actions">
							<a class="button button-primary" href="<?php echo esc_url($hosting['url']); ?>" target="_blank" rel="noopener">
								<?php echo esc_html($hosting['cta'] ?? __('Go and apply', 'wc1c-maincore')); ?>
							</a>
						</p>
					</div>
				<?php else : ?>
					<div class="wc1c-hostings-overview">
						<?php foreach($hostings as $key => $hosting_card) : ?>
							<div class="wc1c-hosting-card">
								<div class="wc1c-hosting-card-head">
									<div class="wc1c-hosting-card-icon"><span class="dashicons dashicons-cloud" aria-hidden="true"></span></div>
								</div>
								<h3><?php echo esc_html($hosting_card['title']); ?></h3>
								<p><?php echo esc_html($hosting_card['description']); ?></p>
								<a class="button" href="<?php echo esc_url(Config::getHostingUrl($key)); ?>"><?php esc_html_e('Learn more', 'wc1c-maincore'); ?></a>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

		<?php if($show_tabs) : ?>
			</div>
		<?php endif; ?>
	</div>
</div>