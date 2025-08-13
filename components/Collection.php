<?php

namespace app\components;

use RuntimeException;

/**
 * @template TKey of array-key
 * @template T
 * @template-extends BaseCollection<TKey, T>
 */
abstract class Collection extends BaseCollection
{
    final public function __construct()
    {
    }

    /**
     * @return static
     */
    final public static function createFromArray(iterable $data): self
    {
        /** @var iterable<T> $data */
        $collection = new static();
        if (!method_exists($collection, 'add')) {
            throw new RuntimeException('Cannot create collection without method add');
        }

        foreach ($data as $item) {
            $collection->add($item);
        }

        return $collection;
    }

}
