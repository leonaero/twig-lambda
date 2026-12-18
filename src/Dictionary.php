<?php

declare(strict_types=1);

namespace LeonAero\TwigLambda;

use ArrayAccess;
use Closure;
use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use Override;
use function array_key_exists;
use function array_values;
use function count;
use function is_bool;
use function is_float;
use function is_int;
use function is_null;
use function is_object;
use function is_string;
use function spl_object_hash;

class Dictionary implements Countable, ArrayAccess, IteratorAggregate
{
	/** @var array<string, mixed> */
	private array $data = [];
	/** @var array<string, mixed> */
	private array $keys = [];

	/**
	 * Create hash for each element.
	 */
	protected function generateHash(mixed $value): string
	{
		if (is_object($value)) {
			if ($value instanceof Closure) {
				throw new InvalidArgumentException("Closure cannot be Dictionary key.");
			}
			return 'object:' . spl_object_hash($value);
		}
		if (is_string($value)) {
			return 'string:' . $value;
		}
		if (is_int($value)) {
			return 'int:' . $value;
		}
		if (is_float($value)) {
			return 'float:' . $value;
		}
		if (is_bool($value)) {
			return 'bool:' . ((int)$value);
		}
		if (is_null($value)) {
			return 'null:null';
		}
		throw new InvalidArgumentException("Invalid Dictionary key.");
	}

	#[Override]
	public function getIterator(): DictionaryIterator
	{
		return new DictionaryIterator($this);
	}

	#[Override]
	public function offsetExists($offset): bool
	{
		$hash = $this->generateHash($offset);
		return array_key_exists($hash, $this->data);
	}

	#[Override]
	public function &offsetGet($offset): mixed
	{
		$hash = $this->generateHash($offset);
		return $this->data[$hash];
	}

	#[Override]
	public function offsetSet($offset, $value): void
	{
		$hash = $this->generateHash($offset);
		if (!isset($this->keys[$hash])) {
			$this->keys[$hash] = $offset;
		}
		$this->data[$hash] = $value;
	}

	#[Override]
	public function offsetUnset($offset): void
	{
		$hash = $this->generateHash($offset);
		unset($this->data[$hash], $this->keys[$hash]);
	}

	#[Override]
	public function count(): int
	{
		return count($this->data);
	}

	public function __serialize(): array
	{
		$pairs = [];
		foreach ($this as $key => $value) {
			$pairs[] = [$key, $value];
		}
		return $pairs;
	}

	public function __unserialize(array $data): void
	{
		foreach ($data as $pair) {
			$this[$pair[0]] = $pair[1];
		}
	}

	public static function fromArray(iterable $array): self
	{
		$result = new self();
		foreach ($array as $key => $value) {
			$result[$key] = $value;
		}
		return $result;
	}

	/**
	 * Return array with all keys stored in dictionary.
	 */
	public function keys(): array
	{
		return array_values($this->keys);
	}

	/**
	 * Return array with all values stored in dictionary.
	 */
	public function values(): array
	{
		return array_values($this->data);
	}
}
