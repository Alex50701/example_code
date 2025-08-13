<?php

namespace app\Entities\User;

use app\components\Collection;

/**
 * @template-extends Collection<int, User>
 */
class UserCollection extends Collection
{
    public function add(User $user): void
    {
        $this->collection[] = $user;
    }
}