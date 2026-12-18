<?php

declare(strict_types=1);

namespace LeonAero\TwigLambda\Tests;

use ArrayIterator;
use LeonAero\TwigLambda\Dictionary;
use LeonAero\TwigLambda\LambdaExtension;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Twig\Error\RuntimeError;

class LambdaExtensionTest extends TestCase
{
	public static function getFilterNames(): array
	{
		return [
			'unique_by' => ['unique_by'],
			'group_by' => ['group_by'],
			'count_by' => ['count_by'],
			'is_every' => ['is_every'],
			'is_any' => ['is_any'],
		];
	}

	public static function getFilterNamesWithoutStringOperators(): array
	{
		$filter_names = self::getFilterNames();
		unset($filter_names['unique_by']);

		return $filter_names;
	}

	#[DataProvider('getFilterNamesWithoutStringOperators')]
	public function testFilter_NotCallableArrow_ThrowException(string $filter_name): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			sprintf('Second argument of "%s" must be callable, but is "integer".', $filter_name)
		);

		(new LambdaExtension())->$filter_name([1, 2], 123);
	}

	public function testUniqueBy_NotCallableArrow_ThrowExceptionMentioningOperators(): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			'Second argument of "unique_by" must be callable, "==" or "===", but is "integer".'
		);

		(new LambdaExtension())->unique_by([1, 2], 123);
	}

	#[DataProvider('getFilterNames')]
	public function testFilter_StringCallableArrow_ThrowException(string $filter_name): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			sprintf('The callable passed to the "%s" filter must be a Closure.', $filter_name)
		);

		(new LambdaExtension())->$filter_name([1, 2], 'strlen');
	}

	#[DataProvider('getFilterNames')]
	public function testFilter_ArrayCallableArrow_ThrowException(string $filter_name): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			sprintf('The callable passed to the "%s" filter must be a Closure.', $filter_name)
		);

		(new LambdaExtension())->$filter_name([1, 2], [new Dictionary(), 'count']);
	}

	#[DataProvider('getFilterNames')]
	public function testFilter_NotIterableArray_ThrowException(string $filter_name): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			sprintf('First argument of "%s" must be array or Traversable, but is "integer".', $filter_name)
		);

		(new LambdaExtension())->$filter_name(123, static fn() => true);
	}

	public function testUniqueBy_LooseComparisonOperator_TreatsLooselyEqualValuesAsDuplicates(): void
	{
		$result = (new LambdaExtension())->unique_by([1, '1', 2], '==');

		self::assertSame([0 => 1, 2 => 2], $result);
	}

	public function testUniqueBy_StrictComparisonOperator_KeepsValuesOfDifferentTypes(): void
	{
		$result = (new LambdaExtension())->unique_by([1, '1', 1], '===');

		self::assertSame([0 => 1, 1 => '1'], $result);
	}

	public function testUniqueBy_NullDuplicatesInArray_KeepsFirstNull(): void
	{
		$result = (new LambdaExtension())->unique_by([null, null, 1, 1], '===');

		self::assertSame([0 => null, 2 => 1], $result);
	}

	public function testUniqueBy_NullDuplicatesInTraversable_KeepsFirstNull(): void
	{
		$result = (new LambdaExtension())->unique_by(new ArrayIterator([null, null, 1, 1]), '===');

		self::assertInstanceOf(Dictionary::class, $result);
		self::assertSame([0, 2], $result->keys());
		self::assertSame([null, 1], $result->values());
	}

	public function testCountBy_FloatKeys_TruncatesToIntWithoutDeprecation(): void
	{
		$result = (new LambdaExtension())->count_by([1.5, 1.7, 2.2], static fn($value) => $value);

		self::assertSame([1 => 2, 2 => 1], $result);
	}
}
