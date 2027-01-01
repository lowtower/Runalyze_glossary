<?php

declare(strict_types=1);

namespace Runalyze\Bundle\GlossaryBundle\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Translation\Loader\XliffFileLoader;

final class TranslationsTest extends KernelTestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function catalogs(): iterable
    {
        foreach (glob(__DIR__ . '/../Resources/translations/*.xlf') ?: [] as $file) {
            yield basename($file) => [$file];
        }
    }

    #[DataProvider('catalogs')]
    public function testTranslationsKeepThePlaceholdersAndTagsOfTheSource(string $file): void
    {
        $messages = new XliffFileLoader()->load($file, 'en')->all('messages');

        $this->assertNotEmpty($messages);
        foreach ($messages as $source => $target) {
            $this->assertSame($this->placeholdersAndTags($source), $this->placeholdersAndTags($target), $source);
        }
    }

    #[Group('requiresKernel')]
    public function testEveryTextHasAGermanTranslation(): void
    {
        $command = new CommandTester(new Application(self::bootKernel())->find('debug:translation'));

        $command->execute([
            'locale' => 'de',
            '--domain' => 'messages',
            '--all' => true,
            '--only-missing' => true,
        ]);

        preg_match_all('/^\s+missing\s+.*$/m', $command->getDisplay(), $missingMessages);
        $this->assertSame([], $missingMessages[0]);
    }

    /**
     * @return list<string>
     */
    private function placeholdersAndTags(string $text): array
    {
        preg_match_all('/%\w+%|<[^>]+>/', $text, $matches);
        sort($matches[0]);

        return $matches[0];
    }
}
