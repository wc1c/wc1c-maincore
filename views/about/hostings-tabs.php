<?php defined('ABSPATH') || exit;

/**
 * Hosting navigation tabs, shared by overview and single hosting pages
 *
 * @var array $args
 */

$hostings_nav = $args['hostings_nav'];
$current_hosting_id = $args['current_hosting_id'] ?? '';
$overview_url = $args['overview_url'];
?>

<div class="wc1c-license-tabs" role="tablist" aria-label="<?php esc_attr_e('Hosting', 'wc1c-maincore'); ?>">
	<a class="wc1c-license-tab <?php echo $current_hosting_id === '' ? 'wc1c-license-tab--active' : ''; ?>" role="tab" aria-selected="<?php echo $current_hosting_id === '' ? 'true' : 'false'; ?>" href="<?php echo esc_url($overview_url); ?>"><?php esc_html_e('Overview', 'wc1c-maincore'); ?></a>
	<?php foreach($hostings_nav as $key => $nav) : ?>
		<a class="wc1c-license-tab <?php echo $current_hosting_id === $key ? 'wc1c-license-tab--active' : ''; ?>" role="tab" aria-selected="<?php echo $current_hosting_id === $key ? 'true' : 'false'; ?>" href="<?php echo esc_url($nav['url']); ?>"><?php echo esc_html($nav['title']); ?></a>
	<?php endforeach; ?>
</div>
