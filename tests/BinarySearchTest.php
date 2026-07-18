<?php

declare(strict_types=1);

namespace NoviKey\BinarySearch\Tests;

use InvalidArgumentException;
use NoviKey\BinarySearch\BinarySearch;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use UnexpectedValueException;

final class BinarySearchTest extends TestCase
{
	/**
	 * @return iterable<string, array{list<int>, int, int|null}>
	 */
	public static function findProvider(): iterable
	{
		yield 'first value' => [[4, 8, 15, 16, 23, 42], 4, 0];
		yield 'middle value' => [[4, 8, 15, 16, 23, 42], 16, 3];
		yield 'last value' => [[4, 8, 15, 16, 23, 42], 42, 5];
		yield 'below range' => [[4, 8, 15, 16, 23, 42], -1, null];
		yield 'above range' => [[4, 8, 15, 16, 23, 42], 50, null];
		yield 'empty list' => [[], 10, null];
	}

	/**
	 * @param list<int> $values
	 */
	#[DataProvider('findProvider')]
	public function testFind(array $values, int $needle, ?int $expectedIndex): void
	{
		self::assertSame($expectedIndex, BinarySearch::find($values, $needle));
	}

	public function testFindFirstAndLastForDuplicateValues(): void
	{
		$values = [1, 2, 2, 2, 3];

		self::assertSame(1, BinarySearch::findFirst($values, 2));
		self::assertSame(3, BinarySearch::findLast($values, 2));
	}

	public function testContains(): void
	{
		self::assertTrue(BinarySearch::contains(['alpha', 'beta', 'gamma'], 'beta'));
		self::assertFalse(BinarySearch::contains(['alpha', 'beta', 'gamma'], 'delta'));
	}

	public function testCustomComparatorForStructuredValues(): void
	{
		$users = [
			['id' => 2, 'name' => 'Alice'],
			['id' => 7, 'name' => 'Bob'],
			['id' => 11, 'name' => 'Carol'],
		];

		$index = BinarySearch::find(
			$users,
			7,
			static fn(array $user, int $id): int => $user['id'] <=> $id
		);

		self::assertSame(1, $index);
	}

	public function testCustomComparatorForDescendingOrder(): void
	{
		$values = [42, 23, 16, 15, 8, 4];
		$descendingComparator = static fn(int $left, int $right): int => $right <=> $left;

		self::assertSame(4, BinarySearch::find($values, 8, $descendingComparator));
	}

	public function testRejectsAssociativeArrays(): void
	{
		$this->expectException(InvalidArgumentException::class);

		BinarySearch::find(['first' => 1, 'second' => 2], 2);
	}

	public function testRejectsImplicitStringToNumberComparison(): void
	{
		$this->expectException(InvalidArgumentException::class);

		BinarySearch::find([4, 8, 15], '15');
	}

	public function testRejectsInvalidComparatorResult(): void
	{
		$this->expectException(UnexpectedValueException::class);

		BinarySearch::find([1, 2, 3], 2, static fn(): float => 0.0);
	}
}
