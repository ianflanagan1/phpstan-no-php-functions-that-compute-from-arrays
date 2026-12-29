<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpFunctionsThatComputeFromArrays\Tests;

use IanFlanagan\PhpstanNameBans\BannedFunctionCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedStaticMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedUsesRule;
use Override;
use PhpParser\Node;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The rules as rules.neon registers them
 *
 * @extends RuleTestCase<Rule<covariant Node>>
 */
final class ArrayFunctionsBanTest extends RuleTestCase
{
    /**
     * @var class-string<Rule<covariant Node>>
     */
    private string $rule = BannedUsesRule::class;

    public function test_each_banned_use_is_reported_with_what_to_write_instead(): void
    {
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`count()` counts what a PHP array or a Countable holds.', 7, 'Call `size()` or `isEmpty()` on the collection, or the Countable\'s own `count()`.'],
            ['`sizeof()` counts what a PHP array or a Countable holds.', 8, 'Call `size()` or `isEmpty()` on the collection, or the Countable\'s own `count()`.'],
            ['`iterator_count()` counts what a PHP array or a Countable holds.', 9, 'Call `size()` or `isEmpty()` on the collection, or the Countable\'s own `count()`.'],
            ['`in_array()` searches a PHP array.', 10, 'Call `has()` on an `ImmutableSet`, or `some()` on an `ImmutableList`.'],
            ['`implode()` joins a PHP array.', 11, 'Call `ImmutableList::join($strings, $separator)`.'],
            ['`join()` joins a PHP array.', 12, 'Call `ImmutableList::join($strings, $separator)`.'],
            ['`range()` makes a PHP array, and counts down when the end is below the start.', 13, 'Call `ImmutableList::generate($count, $make)`.'],
            ['`sort()` changes a PHP array in place.', 14, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`rsort()` changes a PHP array in place.', 15, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`usort()` changes a PHP array in place.', 16, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`asort()` changes a PHP array in place.', 17, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`arsort()` changes a PHP array in place.', 18, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`uasort()` changes a PHP array in place.', 19, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`ksort()` changes a PHP array in place.', 20, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`krsort()` changes a PHP array in place.', 21, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`uksort()` changes a PHP array in place.', 22, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`natsort()` changes a PHP array in place.', 23, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`natcasesort()` changes a PHP array in place.', 24, 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'],
            ['`current()` reads or moves a PHP array\'s internal pointer.', 25, 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'],
            ['`pos()` reads or moves a PHP array\'s internal pointer.', 26, 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'],
            ['`key()` reads or moves a PHP array\'s internal pointer.', 27, 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'],
            ['`next()` reads or moves a PHP array\'s internal pointer.', 28, 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'],
            ['`prev()` reads or moves a PHP array\'s internal pointer.', 29, 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'],
            ['`reset()` reads or moves a PHP array\'s internal pointer.', 30, 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'],
            ['`end()` reads or moves a PHP array\'s internal pointer.', 31, 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'],
            ['`key_exists()` is another name for `array_key_exists()`.', 32, 'Call `has()` on an `ImmutableMap`, or `array_key_exists()` to parse an array from outside.'],
            ['`preg_grep()` filters a PHP array.', 33, 'Call `filter()` on an `ImmutableList` with `preg_match()`.'],
            ['`shuffle()` picks at random, which a function that computes a value can\'t.', 34, 'Read the random number through a port and pass it in.'],
            ['`array_rand()` picks at random, which a function that computes a value can\'t.', 35, 'Read the random number through a port and pass it in.'],
            ['`compact()` names variables by strings.', 36, 'Read or write each one by name.'],
            ['`extract()` names variables by strings.', 37, 'Read or write each one by name.'],
            ['`max()` throws when the array it is given is empty.', 38, 'Call `maxBy()` on an `ImmutableList`, which gives null.'],
            ['`min()` throws when the array it is given is empty.', 39, 'Call `minBy()` on an `ImmutableList`, which gives null.'],
            ['`array_map()` computes from a PHP array.', 40, 'Make a list with `ImmutableList::fromArray($array)` and call its methods, such as `map()`, `filter()`, `find()` and `fold()`. php-value-collections\' README.md says what to write for each array function.'],
            ['`array_sum()` computes from a PHP array.', 41, 'Make a list with `ImmutableList::fromArray($array)` and call its methods, such as `map()`, `filter()`, `find()` and `fold()`. php-value-collections\' README.md says what to write for each array function.'],
        ]);
    }

    public function test_a_first_class_callable_is_reported_too(): void
    {
        $this->rule = BannedFunctionCallablesRule::class;
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`count()` counts what a PHP array or a Countable holds.', 60, 'Call `size()` or `isEmpty()` on the collection, or the Countable\'s own `count()`.'],
        ]);
    }

    /**
     * @param class-string<Rule<covariant Node>> $rule
     */
    #[DataProvider('rules')]
    public function test_the_ban_is_registered_with_each_rule_that_finds_uses(string $rule): void
    {
        $this->assertContains(self::getContainer()->getByType($rule), self::getContainer()->getServicesByTag('phpstan.rules.rule'));
    }

    /**
     * @return array<string, array{class-string<Rule<covariant Node>>}>
     */
    public static function rules(): array
    {
        return [
            'calls' => [BannedUsesRule::class],
            'callables of functions' => [BannedFunctionCallablesRule::class],
            'callables of methods' => [BannedMethodCallablesRule::class],
            'callables of static methods' => [BannedStaticMethodCallablesRule::class],
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    /**
     * @return Rule<covariant Node>
     */
    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType($this->rule);
    }
}
