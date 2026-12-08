<?php

namespace QUI\Memberships;

use PHPUnit\Framework\TestCase;
use QUI\Utils\Text\XML;

class LocaleCatalogTest extends TestCase
{
    public function testDutchCatalogHasAllEnglishKeysAndPlaceholders(): void
    {
        $english = $this->readCatalog('en');
        $dutch = $this->readCatalog('nl');

        self::assertNotEmpty($english);
        self::assertSame($english, $dutch);
    }

    /**
     * @return array<string, list<string>>
     */
    private function readCatalog(string $language): array
    {
        $root = dirname(__DIR__, 4);
        $manifest = XML::getDomFromXml($root . '/locale.xml');
        $catalog = [];

        foreach ($manifest->getElementsByTagName('file') as $Reference) {
            $path = $Reference->getAttribute('file');

            if (!str_starts_with($path, '/locale/' . $language . '.')) {
                continue;
            }

            $catalogFile = XML::getDomFromXml($root . $path);

            foreach (XML::getLocaleGroupsFromDom($catalogFile) as $group) {
                foreach ($group['locales'] as $entry) {
                    $key = $group['group'] . '/' . $entry['name'];
                    self::assertArrayNotHasKey($key, $catalog);
                    self::assertArrayHasKey($language, $entry);

                    preg_match_all('/\[[A-Za-z][A-Za-z0-9_]*\]/', $entry[$language], $matches);
                    sort($matches[0]);
                    $catalog[$key] = $matches[0];
                }
            }
        }

        ksort($catalog);

        return $catalog;
    }
}
