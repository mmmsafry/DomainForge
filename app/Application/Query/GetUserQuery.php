<?php

namespace App\Application\Query;

final class GetUserQuery
{
    public int $userId;

    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }
}
