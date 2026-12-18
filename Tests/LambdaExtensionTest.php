<?php

declare(strict_types=1);

namespace LeonAero\TwigLambda\Tests;

use ArrayIterator;
use LeonAero\TwigLambda\Dictionary;
use LeonAero\TwigLambda\LambdaExtension;
use LogicException;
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

	public static function getNonClosureArrows(): array
	{
		return [
			'integer' => [123, 'int'],
			'string callable' => ['strlen', 'string'],
			'array callable' => [[new Dictionary(), 'count'], 'array'],
			'object' => [new Dictionary(), Dictionary::class],
		];
	}

	public static function getFilterNamesWithNonClosureArrows(): array
	{
		$cases = [];
		foreach (array_keys(self::getFilterNamesWithoutStringOperators()) as $filter_name) {
			foreach (self::getNonClosureArrows() as $arrow_name => [$arrow, $type]) {
				$cases[$filter_name . ' ' . $arrow_name] = [$filter_name, $arrow, $type];
			}
		}

		return $cases;
	}

	#[DataProvider('getFilterNamesWithNonClosureArrows')]
	public function testFilter_NonClosureArrow_ThrowException(string $filter_name, mixed $arrow, string $type): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			sprintf('Second argument of "%s" must be an arrow function, but is "%s".', $filter_name, $type)
		);

		(new LambdaExtension())->$filter_name([1, 2], $arrow);
	}

	#[DataProvider('getNonClosureArrows')]
	public function testUniqueBy_NonClosureArrow_ThrowExceptionMentioningOperators(mixed $arrow, string $type): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			sprintf('Second argument of "unique_by" must be an arrow function, "==" or "===", but is "%s".', $type)
		);

		(new LambdaExtension())->unique_by([1, 2], $arrow);
	}

	public static function getFilterNamesWithStaticMethodCallables(): array
	{
		$cases = [];
		foreach (array_keys(self::getFilterNames()) as $filter_name) {
			$cases[$filter_name . ' string'] = [$filter_name, 'NotLoaded\\Payload::run'];
			$cases[$filter_name . ' array'] = [$filter_name, ['NotLoaded\\Payload', 'run']];
		}

		return $cases;
	}

	#[DataProvider('getFilterNamesWithStaticMethodCallables')]
	public function testFilter_StaticMethodCallableArrow_DoesNotTriggerAutoload(string $filter_name, string|array $arrow): void
	{
		$autoloader = static fn(string $class) => throw new LogicException('Autoload triggered for ' . $class);
		spl_autoload_register($autoloader);
		$this->expectException(RuntimeError::class);

		try {
			(new LambdaExtension())->$filter_name([1, 2], $arrow);
		} finally {
			spl_autoload_unregister($autoloader);
		}
	}

	#[DataProvider('getFilterNames')]
	public function testFilter_NotIterableArray_ThrowException(string $filter_name): void
	{
		$this->expectException(RuntimeError::class);
		$this->expectExceptionMessage(
			sprintf('First argument of "%s" must be array or Traversable, but is "int".', $filter_name)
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
