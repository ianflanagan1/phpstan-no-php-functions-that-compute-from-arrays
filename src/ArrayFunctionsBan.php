<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoArrayFunctions;

use IanFlanagan\PhpstanNameBans\Report;
use IanFlanagan\PhpstanNameBans\UseBan;
use Override;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PHPStan\Analyser\Scope;

final readonly class ArrayFunctionsBan implements UseBan
{
    #[Override]
    public function names(): array
    {
        return [
            'count()',
            'sizeof()',
            'iterator_count()',
            'in_array()',
            'implode()',
            'join()',
            'range()',
            'sort()',
            'rsort()',
            'usort()',
            'asort()',
            'arsort()',
            'uasort()',
            'ksort()',
            'krsort()',
            'uksort()',
            'natsort()',
            'natcasesort()',
            'current()',
            'pos()',
            'key()',
            'next()',
            'prev()',
            'reset()',
            'end()',
            'key_exists()',
            'preg_grep()',
            'shuffle()',
            'array_rand()',
            'compact()',
            'extract()',
            'max()',
            'min()',
            'array_*()',
        ];
    }

    #[Override]
    public function allows(string $name, Expr $use, Scope $scope): bool
    {
        return match ($name) {
            // These ask what an array from outside holds, or give the list that fromArray() takes
            'array_is_list()', 'array_key_exists()', 'array_keys()', 'array_values()' => true,
            // phpstan-no-array-walks reports these in every project
            'array_walk()', 'array_walk_recursive()' => true,
            // Of separate values, neither can be empty
            'max()', 'min()' => !$use instanceof FuncCall || !self::takesAnArray($use, $scope),
            default => false,
        };
    }

    #[Override]
    public function report(string $name): Report
    {
        return match ($name) {
            'count()', 'sizeof()', 'iterator_count()' => new Report('noArrayFunctions.use', 'counts what a PHP array or a Countable holds', 'Call `size()` or `isEmpty()` on the collection, or the Countable\'s own `count()`.'),
            'in_array()' => new Report('noArrayFunctions.use', 'searches a PHP array', 'Call `has()` on an `ImmutableSet`, or `some()` on an `ImmutableList`.'),
            'implode()', 'join()' => new Report('noArrayFunctions.use', 'joins a PHP array', 'Call `ImmutableList::join($strings, $separator)`.'),
            'range()' => new Report('noArrayFunctions.use', 'makes a PHP array, and counts down when the end is below the start', 'Call `ImmutableList::generate($count, $make)`.'),
            'sort()', 'rsort()', 'usort()', 'asort()', 'arsort()', 'uasort()', 'ksort()', 'krsort()', 'uksort()', 'natsort()', 'natcasesort()' => new Report('noArrayFunctions.use', 'changes a PHP array in place', 'Call `sortBy()` or `sortByDescending()` on an `ImmutableList`.'),
            'current()', 'pos()', 'key()', 'next()', 'prev()', 'reset()', 'end()' => new Report('noArrayFunctions.use', 'reads or moves a PHP array\'s internal pointer', 'Call `first()`, `last()` or `at()` on an `ImmutableList`.'),
            'key_exists()' => new Report('noArrayFunctions.use', 'is another name for `array_key_exists()`', 'Call `has()` on an `ImmutableMap`, or `array_key_exists()` to parse an array from outside.'),
            'preg_grep()' => new Report('noArrayFunctions.use', 'filters a PHP array', 'Call `filter()` on an `ImmutableList` with `preg_match()`.'),
            'shuffle()', 'array_rand()' => new Report('noArrayFunctions.use', 'picks at random, which a function that computes a value can\'t', 'Read the random number through a port and pass it in.'),
            'compact()', 'extract()' => new Report('noArrayFunctions.use', 'names variables by strings', 'Read or write each one by name.'),
            'max()' => new Report('noArrayFunctions.use', 'throws when the array it is given is empty', 'Call `maxBy()` on an `ImmutableList`, which gives null.'),
            'min()' => new Report('noArrayFunctions.use', 'throws when the array it is given is empty', 'Call `minBy()` on an `ImmutableList`, which gives null.'),
            default => new Report('noArrayFunctions.use', 'computes from a PHP array', 'Make a list with `ImmutableList::fromArray($array)` and call its methods, such as `map()`, `filter()`, `find()` and `fold()`. php-value-collections\' README.md says what to write for each array function.'),
        };
    }

    private static function takesAnArray(FuncCall $call, Scope $scope): bool
    {
        $first = $call->getArgs()[0] ?? null;

        return $first !== null && $scope->getType($first->value)->isArray()->yes();
    }
}
