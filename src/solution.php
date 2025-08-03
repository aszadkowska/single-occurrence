<?php

/**
 * @param list<int|float> $input
 * @return list<int|float>
 */
function findSingle(array $input): array
{
    $counts = [];
    foreach ($input as $v) {
        $key = is_float($v) ? "f:$v" : "i:$v";
        $counts[$key] = ($counts[$key] ?? 0) + 1;
    }

    $out = [];
    foreach ($input as $v) {
        $key = is_float($v) ? "f:$v" : "i:$v";
        if ($counts[$key] === 1) {
            $out[] = $v;
        }
    }

    return $out;
}

/**
 *   php src/solution.php 1 2 3 4 1 2 3
 *   php src/solution.php 11 21 33.4 18 21 33.39999 33.4
 */
function cliEntry(array $argv): void
{
    $args = array_slice($argv, 1);
    if ($args === []) {
        fwrite(STDERR, "Użycie: php src/solution.php <num> [<num>...]\n");
        exit(1);
    }

    $numbers = array_map('floatval', $args);
    print_r(findSingle($numbers));
}

if (PHP_SAPI === 'cli'
    && !empty($GLOBALS['argv'])
    && realpath($GLOBALS['argv'][0]) === __FILE__
) {
    cliEntry($GLOBALS['argv']);
}
