<?php

declare(strict_types=1);

namespace LeonAero\TwigLambda;

use Iterator;
use Override;
use function current;
use function key;
use function next;
use function reset;

class DictionaryIterator implements Iterator
{
	private array $data;
	private array $keys;

	public function __construct(Dictionary $dictionary)
	{
		$this->data = $dictionary->values();
		$this->keys = $dictionary->keys();
	}

	#[Override]
	public function current(): mixed
	{
		return current($this->data);
	}

	#[Override]
	public function next(): void
	{
		next($this->data);
		next($this->keys);
	}

	#[Override]
	public function key(): mixed
	{
		return current($this->keys);
	}

	#[Override]
	public function valid(): bool
	{
		return key($this->data) !== null;
	}

	#[Override]
	public function rewind(): void
	{
		reset($this->data);
		reset($this->keys);
	}
}
