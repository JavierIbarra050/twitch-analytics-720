<?php

namespace Src\Domain\Repositories;

interface TwitchRepository
{
    public function searchCategories(string $query): array;

    public function getTopGames(int $limit): array;

    public function getStreamsByGameIds(array $gameIds): array;
}
