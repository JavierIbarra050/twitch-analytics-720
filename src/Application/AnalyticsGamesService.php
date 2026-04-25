<?php

namespace Src\Application;

use App\Exceptions\BadRequestException;
use Src\Domain\Repositories\TwitchRepository;

class AnalyticsGamesService
{
    public function __construct(private TwitchRepository $twitchRepo)
    {
    }

    public function getGames(int $limit = 3): array
    {
        if ($limit < 1 || $limit > 3) {
            throw new BadRequestException("El límite debe estar estrictamente entre 1 y 3.");
        }

        $games = $this->twitchRepo->getTopGames($limit);

        if (empty($games)) {
            return [];
        }

        $gameIds = array_map(static fn (array $game): string => $game['id'], $games);
        $streams = $this->twitchRepo->getStreamsByGameIds($gameIds);
        $streamsByGameId = $this->groupStreamsByGameId($streams);

        $result = [];
        foreach ($games as $game) {
            $gameStreams = $streamsByGameId[$game['id']] ?? [];
            $result[] = $this->calculateGameStats($game, $gameStreams);
        }

        return $result;
    }

    private function groupStreamsByGameId(array $streams): array
    {
        $groupedStreams = [];

        foreach ($streams as $stream) {
            $groupedStreams[$stream['game_id']][] = $stream;
        }

        return $groupedStreams;
    }
    private function calculateGameStats(array $game, array $streams): array
    {
        $totalStreams = count($streams);
        $boxArt = str_replace(['{width}', '{height}'], ['285', '380'], $game['box_art_url']);

        if ($totalStreams === 0) {
            return [
                "id" => $game['id'],
                "name" => $game['name'],
                "box_art_url" => $boxArt,
                "total_streams" => 0,
                "total_viewers" => 0,
                "average_viewers" => 0,
                "top_streamer" => null,
            ];
        }

        $totalViewers = 0;
        $topStream = null;

        foreach ($streams as $stream) {
            $totalViewers += $stream['viewer_count'];

            if ($topStream === null || $stream['viewer_count'] > $topStream['viewer_count']) {
                $topStream = $stream;
            }
        }

        return [
            "id" => $game['id'],
            "name" => $game['name'],
            "box_art_url" => $boxArt,
            "total_streams" => $totalStreams,
            "total_viewers" => $totalViewers,
            "average_viewers" => (int) round($totalViewers / $totalStreams),
            "top_streamer" => [
                "user_id" => $topStream['user_id'],
                "user_name" => $topStream['user_name'],
                "viewer_count" => $topStream['viewer_count'],
            ],
        ];
    }
}
