<?php declare(strict_types=1);

namespace TaxApiConrad\Tests\Core;

use PHPUnit\Framework\TestCase;
use TaxApiConrad\Core\ConradShop;
use Taxmod\Core\Import\AwinFeed;

/** The modeller's feed reader with a Conrad-shaped feed (synthetic): Conrad's plain numbers and the maker's are found. */
final class ConradShopTest extends TestCase
{
    public function testConradsNumberAndTheMakersFindTheArticleUnderConradsName(): void
    {
        $in  = fopen(__DIR__ . '/fixtures/feed.csv', 'rb');
        $out = fopen('php://memory', 'w+b');
        self::assertNotFalse($in);
        self::assertNotFalse($out);
        self::assertSame(1, AwinFeed::slim($in, $out));

        foreach (['1581858', 'BC547C'] as $query) {
            rewind($out);
            $offer = AwinFeed::search($out, $query, ConradShop::MERCHANT)[0];
            self::assertSame(['Conrad', '1581858', 'TRU COMPONENTS', [[1, 0.12]]], [$offer['merchant'], $offer['number'], $offer['maker'], $offer['breaks']], $query);
        }
    }

    public function testTheTabKeyIsTheOneMailReadersUsesForConrad(): void
    {
        self::assertSame('conrad', ConradShop::SLUG);
    }
}
