# phpstan-no-php-functions-that-compute-from-arrays

A PHPStan rule that reports PHP functions that compute from an array, for a project that uses [php-value-collections](https://github.com/ianflanagan1/php-value-collections), whose types have an operation for each.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-php-functions-that-compute-from-arrays
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-php-functions-that-compute-from-arrays/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

| Identifier | Reports |
|---|---|
| `noPhpFunctionsThatComputeFromArrays.use` | `count()`, `sizeof()`, `iterator_count()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `in_array()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `implode()`, `join()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `range()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `sort()`, `rsort()`, `usort()`, `asort()`, `arsort()`, `uasort()`, `ksort()`, `krsort()`, `uksort()`, `natsort()`, `natcasesort()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `current()`, `pos()`, `key()`, `next()`, `prev()`, `reset()`, `end()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `key_exists()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `preg_grep()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `shuffle()`, `array_rand()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `compact()`, `extract()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `max()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `min()` |
| `noPhpFunctionsThatComputeFromArrays.use` | `array_*()` |

A use is found however it is written: a call, a first-class callable such as `count(...)`, or a callable named in a string or an array. A method is found on any class below the one listed.

These stay allowed, since they are how an array from outside becomes a collection:

- `array_is_list()` and `array_key_exists()`, which ask what an array decoded from JSON holds
- `array_values()`, `array_keys()` and `iterator_to_array()`, which give the list that `ImmutableList::fromArray()` takes
- `max()` and `min()` of separate values, which can't be empty

`array_walk()` and `array_walk_recursive()` are left to phpstan-no-array-walk-or-iterator-apply, which suits any project.

## What it doesn't find

- `max(...)` and `min(...)`, first-class callables that something may call with one array.
- A value computed from an array in a `foreach` loop.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
