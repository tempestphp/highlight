<?php

declare(strict_types=1);

namespace Tempest\Highlight\Languages\Css\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '@layer components;', output: '@layer')]
#[PatternTest(input: '@charset "utf-8";', output: '@charset')]
#[PatternTest(input: '@namespace svg url(http://www.w3.org/2000/svg);', output: '@namespace')]
#[PatternTest(input: '@layer reset, base;
@layer components;', output: ['@layer', '@layer'])]
#[PatternTest(input: '.btn { @apply px-4 py-2; }', output: '@apply')]
#[PatternTest(input: '.card { @apply flex @md:grid; }', output: '@apply')]
#[PatternTest(input: '@md:grid;', output: null)]
#[PatternTest(input: '@custom-variant dark (&:where(.dark, .dark *));', output: '@custom-variant')]
#[PatternTest(input: '@layer components {', output: null)]
#[PatternTest(input: '@font-face {', output: null)]
#[PatternTest(input: '@import "foo.css";', output: null)]
#[PatternTest(input: 'background: url("mailto:a@b.c");', output: null)]
#[PatternTest(input: '@layer components', output: null)]
final readonly class CssAtRulePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string
    {
        return '(?<![^\s{};])(?<match>@(?!import\b)[\w-]+)(?=[\s;])(?=[^{};]{0,1000};)';
    }

    public function getTokenType(): TokenTypeEnum
    {
        return TokenTypeEnum::KEYWORD;
    }
}
