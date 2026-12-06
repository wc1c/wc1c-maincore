<?php defined('ABSPATH') || exit;?>

<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>

<form method="post" action="">
    <div class="row g-0">
        <div class="col-24 col-lg-17 p-0">
            <div class="pe-0 pe-lg-2">
                <?php wp_nonce_field('wc1c-admin-configurations-create-save', '_wc1c-admin-nonce'); ?>
                <div class="bg-white p-3 mb-2 rounded-3">
                    <table class="form-table wc1c-admin-form-table bg-white">
                        <?php
                        if(isset($args) && is_array($args))
                        {
                            $args['object']->generateHtml($args['object']->getFields(), true);
                        }
                        ?>
                    </table>
                </div>

                <div class="wc1c-schemes-hint">
                    <div class="wc1c-schemes-hint-head">
                        <p class="wc1c-schemes-hint-title"><?php esc_html_e('Can’t find the right scheme?', 'wc1c-maincore'); ?></p>
                        <p class="wc1c-schemes-hint-link"><a target="_blank" href="//wc1c.info/extensions">wc1c.info/extensions</a></p>
                    </div>
                    <p class="wc1c-schemes-hint-text"><?php esc_html_e('The list above shows the installed exchange schemes. If none of them fits, additional schemes are available in extensions on the official site: each has its own algorithm and purpose.', 'wc1c-maincore'); ?></p>
                </div>
            </div>
        </div>
        <div class="col-24 col-lg-7 p-0">
            <?php do_action('wc1c_admin_configurations_create_sidebar_before_show'); ?>

            <div class="card border-0 mt-0 p-0 mb-2 w-100" style="max-width: 100%;">
                <div class="card-body p-3">
                    <ol class="wc1c-create-steps">
                        <li class="wc1c-create-step">
                            <span class="wc1c-create-step-text"><?php esc_html_e('Enter a name for the configuration', 'wc1c-maincore'); ?></span>
                            <span class="wc1c-create-step-num">1</span>
                        </li>
                        <li class="wc1c-create-step">
                            <span class="wc1c-create-step-text"><?php esc_html_e('Choose a configuration scheme', 'wc1c-maincore'); ?></span>
                            <span class="wc1c-create-step-num">2</span>
                        </li>
                        <li>
                            <button type="submit" name="submit" id="submit" class="button button-primary wc1c-create-submit">
                                <span class="wc1c-create-submit-text"><?php esc_html_e('Create configuration', 'wc1c-maincore'); ?></span>
                                <span class="wc1c-create-step-num wc1c-create-step-num-in-button" aria-hidden="true">3</span>
                            </button>
                        </li>
                    </ol>
                </div>
            </div>

            <?php do_action('wc1c_admin_configurations_create_sidebar_after_show'); ?>
        </div>
    </div>
</form>

<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>