# Taxmod Conrad

Conrad connection for the [Taxonomy Modeller](https://github.com/sfambach/wp-taxonomy-modeler) (WordPress plugin).

**Status 0.0.2 (needs the modeller release with the Awin feed building block `AwinFeedTab`, see `Plugin::MIN_MODELLER`;
Taxmod Stock with `breaks` (Lager #347)):**

- **Prices from Conrad's product feed.** Conrad has no buyer API; it hands its range as a product feed to publishers of
  the affiliate network **Awin**. With the feed's download link — tab «Conrad», stored encrypted in the modeller's vault,
  or `TAXCONRAD_FEED_URL` in wp-config.php — the purchasing page «Einkauf» of
  [Taxmod Stock](https://github.com/sfambach/wp_tax_stock) shows Conrad's offers per position in the Conrad column
  (filter `taxmod_supplier_offers`, D-1027 E6).
- Search, loading, the kept list and the tab come from the modeller's building block (`Taxmod\WordPress\Import\AwinFeedTab`),
  shared with [Taxmod Reichelt](https://github.com/sfambach/wp_tax_api_reichelt): Conrad number, maker number or EAN first,
  then name words; the feed's one price as a break from 1 (VAT included); renewed every night at 04:00 (D-1780) and when
  asked while the list is older than a day (D-1713: at most 3 downloads a day), kept in `wp-content/taxmod-awin/conrad.tsv`.
- The tab «Conrad» joins the mail part of [Taxmod Mail Readers](https://github.com/sfambach/wp_tax_api_mailreaders), which
  reads Conrad's mails since D-1591.

Every shop connection is a module of its own (D-1006,
[concept](https://github.com/sfambach/wp-taxonomy-modeler/blob/main/docs/pakete/import/module-schnitt.md)).

## Setup

1. Sign up as a publisher at awin.com with the website and join Conrad's programme.
2. Once accepted: *Toolbox › Create-a-Feed*, pick Conrad, format CSV (gzip is fine), and copy the download link.
3. Activate this module. *Logistik → Einstellungen → Module → Conrad*: paste the link under «Feed», tick «Load the feed
   again when saving», save, and try the test search.

## Development

`composer install`, then `vendor/bin/phpunit` (core suite, no WordPress) and `php scripts/dev/load-order-check.php`.
The feed in `tests/Core/fixtures` is synthetic.

## License

Copyright (C) 2026 Stefan Fambach (SteFam), https://www.fambach.net — [PolyForm Noncommercial 1.0.0](LICENSE.md).
Commercial use needs the owner's prior consent.

## Authors

- **Stefan Fambach** (SteFam) – idea and concept, review and testing – https://www.fambach.net
- **Claude** (Anthropic AI) – implementation, via Claude Code

## AI disclosure

This project is built with AI assistance. Stefan Fambach had the idea, wrote the concept and reviews and tests every change; the implementation (code and documentation) is written largely by Claude (Anthropic) via Claude Code.
