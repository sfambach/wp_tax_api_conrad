<?php declare(strict_types=1);

/**
 * Plugin Name:       Taxmod Conrad
 * Description:       Conrad for the Taxonomy Modeller: prices from Conrad's product feed (Awin) for the purchasing page.
 * Version:           0.0.2
 * Requires at least: 6.9
 * Requires PHP:      8.2
 * Author:            Stefan Fambach (SteFam), Claude (Anthropic AI)
 * Author URI:        https://www.fambach.net
 * License:           PolyForm Noncommercial 1.0.0
 * License URI:       https://polyformproject.org/licenses/noncommercial/1.0.0/
 * Text Domain:       taxapiconrad
 * GitHub Plugin URI: sfambach/wp_tax_api_conrad
 * Primary Branch:    main
 *
 * @see https://github.com/sfambach/wp-taxonomy-modeler/blob/main/docs/pakete/import/module-schnitt.md
 */

if (! defined('ABSPATH')) {
    exit;
}

// The nightly renewal of the feed stops with the module (hook name written out: nothing of the module or the modeller is
// loaded here; it is the modeller's AwinFeedTab::nightlyHook('conrad')).
register_deactivation_hook(__FILE__, static fn () => wp_clear_scheduled_hook('taxmod_awin_nightly_conrad'));

$taxapiconradAutoloader = __DIR__ . '/vendor/autoload.php';

if (! is_readable($taxapiconradAutoloader)) {
    add_action('admin_notices', static function (): void {
        echo '<div class="notice notice-error"><p><strong>Taxmod Conrad:</strong> '
            . esc_html__('run "composer install" in the plugin folder — the autoloader is missing.', 'taxapiconrad')
            . '</p></div>';
    });

    return;
}

require_once $taxapiconradAutoloader;

TaxApiConrad\WordPress\Plugin::boot();
