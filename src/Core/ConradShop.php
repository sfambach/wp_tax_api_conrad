<?php declare(strict_types=1);

namespace TaxApiConrad\Core;

/**
 * Who Conrad is to the Awin feed building block of the modeller (`Taxmod\WordPress\Import\AwinFeedTab`): the tab key, the
 * name the register knows (the offers' column on the purchasing page) and the wp-config.php constant for the feed address.
 * Conrad has no buyer API; its product feed for Awin publishers is the official way (Stefan 16.12.2026).
 */
final class ConradShop
{
    public const SLUG     = 'conrad';
    public const MERCHANT = 'Conrad';
    public const CONSTANT = 'TAXCONRAD_FEED_URL';
}
