<?php

declare(strict_types=1);

namespace Tempest\Highlight\Tests\Languages\Css;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tempest\Highlight\Highlighter;
use Tempest\Highlight\Languages\Css\Patterns\CssAtRulePattern;

class CssLanguageTest extends TestCase
{
    #[DataProvider('provide_highlight_cases')]
    public function test_highlight(string $content, string $expected): void
    {
        $highlighter = new Highlighter();

        $this->assertSame(
            $expected,
            $highlighter->parse($content, 'css'),
        );
    }

    public static function provide_highlight_cases(): iterable
    {
        return [
            ['@media only screen and (max-width: 500px) {}', '<span class="hl-keyword">@media only screen and (max-width: 500px) </span>{}'],
            [
                <<<TXT
.foo {
    --var: bar;
    color: var(--var);
}
TXT,
                <<<TXT
<span class="hl-keyword">.foo </span>{
    <span class="hl-property">--var</span>: bar;
    <span class="hl-property">color</span>: <span class="hl-keyword">var</span>(<span class="hl-property">--var</span>);
}
TXT,
            ],
            ['linear-gradient(', '<span class="hl-keyword">linear-gradient</span>('],
            ['@import "foo.css"', '<span class="hl-keyword">@import</span> &quot;foo.css&quot;'],
            'statement at-rules' => [
                <<<'TXT'
@charset "utf-8";
@import "tailwindcss";
@plugin "@tailwindcss/typography";
@layer reset, base;
/* @apply hidden; */
.btn {
    @apply px-4 @md:px-6;
    background: url("a@b.c");
}
TXT,
                <<<'TXT'
<span class="hl-keyword">@charset</span> &quot;utf-8&quot;;
<span class="hl-keyword">@import</span> &quot;tailwindcss&quot;;
<span class="hl-keyword">@plugin</span> &quot;@tailwindcss/typography&quot;;
<span class="hl-keyword">@layer</span> reset, base;
<span class="hl-comment">/* @apply hidden; */</span><span class="hl-keyword">
.btn </span>{
    <span class="hl-keyword">@apply</span> px-4 @<span class="hl-property">md</span>:px-6;
    <span class="hl-property">background</span>: <span class="hl-keyword">url</span>(&quot;a@b.c&quot;);
}
TXT,
            ],
        ];
    }

    #[DataProvider('provide_at_rule_pattern_handles_long_unterminated_input_cases')]
    public function test_at_rule_pattern_handles_long_unterminated_input(string $content): void
    {
        $match = new CssAtRulePattern()->match($content);

        $this->assertSame(PREG_NO_ERROR, preg_last_error(), preg_last_error_msg());
        $this->assertSame([], $match['match']);
    }

    public static function provide_at_rule_pattern_handles_long_unterminated_input_cases(): iterable
    {
        return [
            'one at-rule' => ['@layer ' . str_repeat('a, ', 1_000)],
            'many at-rules' => [str_repeat('@a ', 50_000)],
        ];
    }
}
