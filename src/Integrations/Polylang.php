<?php

namespace GeneroWP\GeneroCmp\Integrations;

use GeneroWP\GeneroCmp\Models\Consent;
use GeneroWP\GeneroCmp\Plugin;

class Polylang
{
    public function __construct(
        protected Plugin $plugin,
    ) {
        // The site has disabled the cookie, so there is nothing to gate.
        if (defined('PLL_COOKIE') && ! PLL_COOKIE) {
            return;
        }

        // Cache-compatibility mode makes Polylang set the cookie from an
        // inline script instead of PHP. Needs to run before plugins_loaded 0.
        add_filter('pll_is_cache_active', '__return_true');
        add_filter('wp_inline_script_attributes', [$this, 'addScriptAttribute']);
    }

    public function addScriptAttribute(array $attributes): array
    {
        $scriptId = $attributes['id'] ?? null;
        if ($scriptId === 'pll_cookie_script-js-after') {
            $attributes['type'] = 'text/plain';
            $attributes['data-gds-cmp-consent'] = Consent::PREFERENCES;
        }
        return $attributes;
    }
}
