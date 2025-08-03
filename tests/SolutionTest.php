<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/solution.php';

final class SolutionTest extends TestCase
{
    /**
     * @dataProvider cases
     * @param list<int|float> $input
     * @param list<int|float> $expected
     */
    public function testFindSingle(array $input, array $expected): void
    {
        self::assertSame($expected, findSingle($input));
    }

    public static function cases(): array
    {
        return [
            'demo ints' => [[1, 2, 3, 4, 1, 2, 3], [4]],
            'demo floats' => [[11, 21, 33.4, 18, 21, 33.39999, 33.4], [11, 18, 33.39999]],
            'empty' => [[], []],
            'all dupes' => [[5, 5, 6, 6], []],
            'all unique' => [[1, 2, 3], [1, 2, 3]],
        ];
    }
}
