<?php

declare(strict_types=1);

use NoviKey\BinarySearch\BinarySearch;

require_once __DIR__ . '/src/BinarySearch.php';

if (!function_exists('binSearch')) {
	/**
	 * Legacy compatibility wrapper.
	 *
	 * @param list<mixed> $list
	 *
	 * @return int|string Index of the value or the historical "не найдено" marker.
	 *
	 * @deprecated Use BinarySearch::find(), which returns null when the value is absent.
	 */
	function binSearch(array $list, mixed $value): int|string
	{
		return BinarySearch::find($list, $value) ?? 'не найдено';
	}
}
