<?php

namespace GeneroWP\GeneroCmp\Integrations;

use GeneroWP\GeneroCmp\Plugin;

/**
 * Google Analytics for WooCommerce (woocommerce-google-analytics-integration)
 * prints its own consent default, scoped to EU/EEA regions, followed by its
 * gtag config, ahead of our script. Outside those regions consent is unset
 * when the config runs, so tracking starts before the visitor answers.
 *
 * Drop its default and print its snippet after ours, so our default applies
 * to every visitor before any tag runs.
 */
class WooCommerceGoogleAnalytics
{
    protected const GTAG_HANDLE = 'woocommerce-google-analytics-integration-gtag';

    public function __construct(
        protected Plugin $plugin,
    ) {
        add_filter('woocommerce_ga_gtag_consent_modes', '__return_empty_array');
        // The plugin enqueues its snippet when it loads; ours is enqueued on
        // wp_enqueue_scripts. Moving it to the end of the queue puts it after.
        add_action('wp_enqueue_scripts', [$this, 'printGtagAfterConsentDefault'], 20);
    }

    public function printGtagAfterConsentDefault(): void
    {
        if (! wp_script_is(self::GTAG_HANDLE, 'enqueued')) {
            return;
        }
        wp_dequeue_script(self::GTAG_HANDLE);
        wp_enqueue_script(self::GTAG_HANDLE);
    }
}
