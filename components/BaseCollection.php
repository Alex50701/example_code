<?php

namespace app\components;

use Countable;
use Iterator;
use JsonSerializable;
use ReturnTypeWillChange;

/**
 * @template TKey of array-key
 * @template T
 * @template-implements Iterator<TKey, T>
 */
abstract class BaseCollection implements Iterator, Countable, JsonSerializable
{
    /**
     * @var array<TKey, T>
     */
    protected array $collection = [];

    final public function next(): void
    {
        next($this->collection);
    }

    #[ReturnTypeWillChange]
    final public function key()
    {
        return key($this->collection);
    }

    final public function valid(): bool
    {
        return null !== key($this->collection);
    }

    final public function rewind(): void
    {
        reset($this->collection);
    }

    final public function count(): int
    {
        return \count($this->collection);
    }

    final public function isEmpty(): bool
    {
        return empty($this->collection);
    }

    #[ReturnTypeWillChange]
    final public function current()
    {
        return current($this->collection);
    }

    /**
     * @return array<TKey, T>
     */
    final public function getCollection(): array
    {
        return $this->collection;
    }

    public function jsonSerialize(): array
    {
        return $this->collection;
    }
}
