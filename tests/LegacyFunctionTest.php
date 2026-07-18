<?php

declare(strict_types=1);

namespace NoviKey\BinarySearch\Tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/bin_search.php';

final class LegacyFunctionTest extends TestCase
{
	public function testLegacyFunctionKeepsHistoricalReturnValues(): void
	{
		self::assertSame(4, binSearch([4, 8, 15, 16, 23, 42], 23));
		self::assertSame('не найдено', binSearch([4, 8, 15, 16, 23, 42], 50));
	}
}
