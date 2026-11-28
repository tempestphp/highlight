<?php

declare(strict_types=1);

namespace Tempest\Highlight\Languages\Yaml\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'name: Fix Styling', output: 'name')]
#[PatternTest(input: 'property-name: value', output: 'property-name')]
#[PatternTest(input: 'cache.app: ~', output: 'cache.app')]
#[PatternTest(input: 'when@test:', output: 'when@test')]
#[PatternTest(input: 'App\\Service\\Mailer: ~', output: 'App\\Service\\Mailer')]
#[PatternTest(input: 'plain value', output: null)]
final readonly class YamlPropertyPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<match>[\w.@\\\\-]+)\:';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
