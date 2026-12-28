<?php

namespace Fixture;

function reported(array $array, \Closure $callback): void
{
    count($array);
    sizeof($array);
    iterator_count($array);
    in_array(1, $array, true);
    implode(',', $array);
    join(',', $array);
    range(1, 2);
    sort($array);
    rsort($array);
    usort($array, $callback);
    asort($array);
    arsort($array);
    uasort($array, $callback);
    ksort($array);
    krsort($array);
    uksort($array, $callback);
    natsort($array);
    natcasesort($array);
    current($array);
    pos($array);
    key($array);
    next($array);
    prev($array);
    reset($array);
    end($array);
    key_exists('a', $array);
    preg_grep('/a/', $array);
    shuffle($array);
    array_rand($array);
    compact('array');
    extract($array);
    max([1, 2]);
    min([1, 2], [3]);
    array_map(null, []);
    array_sum([]);
}

function allowed(array $array, \Closure $callback): void
{
    array_is_list([]);
    array_key_exists('a', []);
    array_keys([]);
    array_values([]);
    array_walk($array, $callback);
    array_walk_recursive($array, $callback);
    max(1, 2);
    min(1, 2);
    explode(',', '');
    iterator_to_array($array);
}

function callables(): void
{
    count(...);
    max(...);
}
