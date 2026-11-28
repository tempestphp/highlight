<?php

declare(strict_types=1);

namespace Tempest\Highlight\Languages\Twig\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '<twig:Alert>', output: 'twig:Alert')]
#[PatternTest(input: '<twig:Alert />', output: 'twig:Alert')]
#[PatternTest(input: '<twig:UI:Button variant="outline">', output: 'twig:UI:Button')]
#[PatternTest(input: '</twig:UI:Button>', output: 'twig:UI:Button')]
#[PatternTest(input: '<twig:block name="footer">', output: 'twig:block')]
#[PatternTest(input: '<twig:Card.Header>', output: 'twig:Card.Header')]
#[PatternTest(input: '<twig:@Acme:Alert>', output: 'twig:@Acme:Alert')]
#[PatternTest(input: '<twig:Alert>Hi</twig:Alert>', output: ['twig:Alert', 'twig:Alert'])]
#[PatternTest(input: '<twig:Alert
    type="info"
>', output: 'twig:Alert')]
#[PatternTest(input: '<twigx:Alert>', output: null)]
#[PatternTest(input: 'twig:Alert', output: null)]
#[PatternTest(input: '<twig:>', output: null)]
final readonly class TwigComponentTagPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '<\/?(?<match>twig:[\w:@\-.]+)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
