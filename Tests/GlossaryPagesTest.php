<?php

declare(strict_types=1);

namespace Runalyze\Bundle\GlossaryBundle\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use ReflectionClass;
use Runalyze\Bundle\GlossaryBundle\Controller\DefaultController;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Routing\Attribute\Route;

#[Group('requiresKernel')]
#[Group('requiresClient')]
final class GlossaryPagesTest extends WebTestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function topicPages(): iterable
    {
        foreach (new ReflectionClass(DefaultController::class)->getMethods() as $method) {
            foreach ($method->getAttributes(Route::class) as $attribute) {
                $path = $attribute->newInstance()->path;

                if (is_string($path) && $path !== '/') {
                    yield $path => ['/glossary' . $path];
                }
            }
        }
    }

    #[DataProvider('topicPages')]
    public function testTopicOpenedDirectlyShowsTheSiteLayout(string $url): void
    {
        $page = self::createClient()->request('GET', $url);

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('html head title');
        $this->assertNotSame('', $page->filter('.glossary h2')->first()->text());
    }

    #[DataProvider('topicPages')]
    public function testTopicInOverlayContainsOnlyTheContent(string $url): void
    {
        $client = self::createClient();
        $client->xmlHttpRequest('GET', $url);

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('.glossary h2');
        $this->assertStringNotContainsString('<html', (string) $client->getResponse()->getContent());
    }

    #[DataProvider('topicPages')]
    public function testOverviewLinksExactlyTheTopicsThatHaveAText(string $url): void
    {
        $client = self::createClient();
        $text = $client->request('GET', $url)->filter('.glossary p.text')->text('');
        $links = $client->request('GET', '/glossary/')->filter(sprintf('.glossary ul a[href="%s"]', $url));

        $this->assertCount($text === '' ? 0 : 1, $links);
    }

    #[DataProvider('topicPages')]
    public function testTopicHasNoGermanTextInEnglish(string $url): void
    {
        $page = self::createClient()->request('GET', $url);

        $this->assertDoesNotMatchRegularExpression('/[äöüß]|\b(und|der|die|das|ist|eine?)\b/iu', $page->filter('.glossary')->text());
    }

    public function testEveryTopicTemplateHasARoute(): void
    {
        $controller = (string) file_get_contents(__DIR__ . '/../Controller/DefaultController.php');

        foreach (glob(__DIR__ . '/../Resources/views/topics/*.html.twig') ?: [] as $template) {
            $this->assertStringContainsString("'@Glossary/topics/" . basename($template) . "'", $controller);
        }
    }
}
