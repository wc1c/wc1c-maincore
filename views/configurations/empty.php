<?php defined('ABSPATH') || exit; ?>

<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>

<?php

if(empty($_REQUEST['s'])) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
{
?>
    <div class="wc1c-empty-state">
        <span class="wc1c-empty-state-icon dashicons dashicons-networking" aria-hidden="true"></span>
        <h2><?php esc_html_e('Configurations not found', 'wc1c-maincore'); ?></h2>
        <div class="wc1c-empty-state-notice">
            <?php esc_html_e('To start exchanging, at least one configuration is needed: it defines the data set and connection settings. The 1C connection can be direct or indirect.', 'wc1c-maincore'); ?>
        </div>
        <ol class="wc1c-empty-state-steps">
            <li>
                <span class="wc1c-empty-state-step-num">1</span>
                <div class="wc1c-empty-state-step-body">
                    <b><?php esc_html_e('Go to configuration creation', 'wc1c-maincore'); ?></b>
                    <span><?php esc_html_e('The new configuration page opens from the button below.', 'wc1c-maincore'); ?></span>
                </div>
            </li>
            <li>
                <span class="wc1c-empty-state-step-num">2</span>
                <div class="wc1c-empty-state-step-body">
                    <b><?php esc_html_e('Enter a name and choose a scheme', 'wc1c-maincore'); ?></b>
                    <span><?php esc_html_e('The scheme defines the exchange scenario: which data is transferred and by which rules.', 'wc1c-maincore'); ?></span>
                </div>
            </li>
            <li>
                <span class="wc1c-empty-state-step-num">3</span>
                <div class="wc1c-empty-state-step-body">
                    <b><?php esc_html_e('Set up the configuration', 'wc1c-maincore'); ?></b>
                    <span><?php esc_html_e('Usually the scheme is configured on the site. On the 1C side, the setup can be done on your own, passed to the 1C developer with the instructions, or skipped if not required.', 'wc1c-maincore'); ?></span>
                </div>
            </li>
        </ol>
        <p class="wc1c-empty-state-cta">
            <a href="<?php echo esc_attr(esc_url($args['url_create'])); ?>" class="button button-primary button-hero">
                <?php esc_html_e('Create configuration', 'wc1c-maincore'); ?>
            </a>
        </p>
    </div>
<?php
}
else
{
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $search_text = sanitize_text_field(wp_unslash($_REQUEST['s']));
?>
    <h2 class="mt-0">
        <?php
        echo '<br/>';
        printf('%1$s %2$s', esc_html__( 'Configurations by query is not found, query:', 'wc1c-maincore' ), esc_html($search_text));
        ?>
    </h2>
<?php
}
?>

<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>