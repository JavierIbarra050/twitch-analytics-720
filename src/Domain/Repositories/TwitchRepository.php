<?php

namespace Src\Domain\Repositories;

interface TwitchRepository
{
    public function searchCategories(string $query): array;
}
