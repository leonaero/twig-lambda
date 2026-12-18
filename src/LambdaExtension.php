<?php

declare(strict_types=1);

namespace LeonAero\TwigLambda;

use Closure;
use Iterator;
use Override;
use Traversable;
use Twig\Error\RuntimeError;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use function array_key_exists;
use function gettype;
use function is_array;
use function is_bool;
use function is_callable;
use function is_float;
use function sprintf;

class LambdaExtension extends AbstractExtension
{

	/**
	 * @return TwigFilter[]
	 */
	#[Override]
    public function getFilters(): array
	{
        return [
            new TwigFilter('unique_by', [$this, 'unique_by']),
            new TwigFilter('group_by', [$this, 'group_by']),
            new TwigFilter('count_by', [$this, 'count_by']),

			new TwigFilter('is_every', [$this, 'is_every']),
			new TwigFilter('is_any', [$this, 'is_any']),
        ];
    }

	/** @return Dictionary|array<array-key, mixed> */
    public function unique_by(mixed $array, mixed $arrow): Dictionary|array
	{
		$this->validateIterable($array, __FUNCTION__);

        if ('==' === $arrow) {
            $arrow = static function($item1, $item2) { return $item1 == $item2; };
        } else if ('===' === $arrow) {
            $arrow = static function($item1, $item2) { return $item1 === $item2; };
        }
		$this->validateArrowFunction($arrow, __FUNCTION__, ', "==" or "==="');

        if ($array instanceof Traversable) {
            if ($array instanceof Iterator) {
                // convert Iterator to IteratorAggregate for nested foreach
                $array = Dictionary::fromArray($array);
            }
            $result = new Dictionary();
        } else {
            $result = [];
        }

        foreach ($array as $i => $item) {
            foreach ($array as $j => $previous) {
                if ($i === $j) {
                    // add to results if already checked every previous element
                    $result[$i] = $item;
                } elseif ($this->hasKey($result, $j) && $arrow($item, $previous, $i, $j)) {
                    // skip if is identical with value which is already in results array
                    continue 2;
                }
            }
        }
        return $result;
    }

	private function hasKey(Dictionary|array $collection, mixed $key): bool
	{
		return $collection instanceof Dictionary
			? $collection->offsetExists($key)
			: array_key_exists($key, $collection);
	}

    public function group_by(mixed $array, mixed $arrow): Dictionary
	{
		$this->validateArrowFunction($arrow, __FUNCTION__);
		$this->validateIterable($array, __FUNCTION__);

        $results = new Dictionary();

        foreach ($array as $i => $item) {
            $key = $arrow($item, $i);

            if (!isset($results[$key])) {
                $results[$key] = [$i => $item];
            } else {
                $results[$key][$i] = $item;
            }

        }

        return $results;
    }

	/**
	 * @return array<string|int, int>
	 */
	public function count_by(mixed $array, mixed $arrow): array
	{
		$this->validateArrowFunction($arrow, __FUNCTION__);
		$this->validateIterable($array, __FUNCTION__);

		$result = [];
		foreach ($array as $i => $element) {
			$key = $arrow($element, $i);
			if (is_bool($key)) {
				$key = $key ? 'true' : 'false';
			} elseif ($key === null) {
				$key = 'null';
			} elseif (is_float($key)) {
				$key = (int)$key;
			}
			if (!isset($result[$key])) {
				$result[$key] = 1;
			} else {
				++$result[$key];
			}
		}
		return $result;
	}

    public function is_every(mixed $array, mixed $arrow): bool
	{
		$this->validateArrowFunction($arrow, __FUNCTION__);
		$this->validateIterable($array, __FUNCTION__);

        foreach ($array as $i => $item) {
            if (!$arrow($item, $i)) {
                return false;
            }
        }

        return true;
    }

    public function is_any(mixed $array, mixed $arrow): bool
	{
		$this->validateArrowFunction($arrow, __FUNCTION__);
		$this->validateIterable($array, __FUNCTION__);

        foreach ($array as $i => $item) {
            if ($arrow($item, $i)) {
                return true;
            }
        }

        return false;
    }

	protected function validateIterable(mixed $array, string $filter_name): void
	{
		if (!is_array($array) && !($array instanceof Traversable)) {
			throw new RuntimeError(sprintf(
				'First argument of "%s" must be array or Traversable, but is "%s".', $filter_name, gettype($array)));
		}
	}

	protected function validateArrowFunction(mixed $arrow, string $filter_name, string $allow_other_help = ''): void
	{
		if (!is_callable($arrow)) {
			throw new RuntimeError(sprintf(
				'Second argument of "%s" must be callable%s, but is "%s".', $filter_name, $allow_other_help, gettype($arrow)));
		}
		if (!$arrow instanceof Closure) {
			throw new RuntimeError(sprintf('The callable passed to the "%s" filter must be a Closure.', $filter_name));
		}
	}
}
