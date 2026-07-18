<?php

declare(strict_types=1);

namespace NoviKey\BinarySearch;

use InvalidArgumentException;
use UnexpectedValueException;

final class BinarySearch
{
	private const MATCH_ANY = 0;
	private const MATCH_FIRST = -1;
	private const MATCH_LAST = 1;

	/**
	 * @param list<mixed> $values
	 * @param null|callable(mixed, mixed): int $comparator
	 */
	public static function find(array $values, mixed $needle, ?callable $comparator = null): ?int
	{
		return self::search($values, $needle, $comparator, self::MATCH_ANY);
	}

	/**
	 * @param list<mixed> $values
	 * @param null|callable(mixed, mixed): int $comparator
	 */
	public static function findFirst(array $values, mixed $needle, ?callable $comparator = null): ?int
	{
		return self::search($values, $needle, $comparator, self::MATCH_FIRST);
	}

	/**
	 * @param list<mixed> $values
	 * @param null|callable(mixed, mixed): int $comparator
	 */
	public static function findLast(array $values, mixed $needle, ?callable $comparator = null): ?int
	{
		return self::search($values, $needle, $comparator, self::MATCH_LAST);
	}

	/**
	 * @param list<mixed> $values
	 * @param null|callable(mixed, mixed): int $comparator
	 */
	public static function contains(array $values, mixed $needle, ?callable $comparator = null): bool
	{
		return self::find($values, $needle, $comparator) !== null;
	}

	/**
	 * @param list<mixed> $values
	 * @param null|callable(mixed, mixed): int $comparator
	 */
	private static function search(array $values, mixed $needle, ?callable $comparator, int $matchMode): ?int
	{
		if (!array_is_list($values)) {
			throw new InvalidArgumentException('Binary search expects a list with consecutive integer indexes starting at zero.');
		}

		$compare = $comparator ?? self::compareDefault(...);
		$lowIndex = 0;
		$highIndex = count($values) - 1;
		$matchIndex = null;

		while ($lowIndex <= $highIndex) {
			$middleIndex = $lowIndex + intdiv($highIndex - $lowIndex, 2);
			$comparison = $compare($values[$middleIndex], $needle);

			if (!is_int($comparison)) {
				throw new UnexpectedValueException('The comparator must return an integer less than, equal to, or greater than zero.');
			}

			if ($comparison === 0) {
				$matchIndex = $middleIndex;

				if ($matchMode === self::MATCH_ANY) {
					return $matchIndex;
				}

				if ($matchMode === self::MATCH_FIRST) {
					$highIndex = $middleIndex - 1;
				} else {
					$lowIndex = $middleIndex + 1;
				}

				continue;
			}

			if ($comparison < 0) {
				$lowIndex = $middleIndex + 1;
			} else {
				$highIndex = $middleIndex - 1;
			}
		}

		return $matchIndex;
	}

	private static function compareDefault(mixed $left, mixed $right): int
	{
		if ((is_int($left) || is_float($left)) && (is_int($right) || is_float($right))) {
			return $left <=> $right;
		}

		if (is_string($left) && is_string($right)) {
			return strcmp($left, $right);
		}

		if (is_bool($left) && is_bool($right)) {
			return $left <=> $right;
		}

		if ($left === null && $right === null) {
			return 0;
		}

		throw new InvalidArgumentException(
			'Default comparison supports numbers, strings, booleans, and null values of compatible types. '
			. 'Provide a comparator for other values or mixed types.'
		);
	}
}
