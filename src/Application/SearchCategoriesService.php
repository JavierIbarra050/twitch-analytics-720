<?php

namespace Src\Application;

use Src\Domain\Repositories\TwitchRepository;

class SearchCategoriesService
{
    public function __construct(private TwitchRepository $twitchRepo)
    {
    }

    public function search(string $query): array
    {
        $categories = $this->twitchRepo->searchCategories($query);

        $resultadoFinal = [];

        foreach ($categories as $category) {
            
            $urlOriginal = $category['box_art_url'];
            $urlFinal = str_replace(['{width}', '{height}'], ['285', '380'], $urlOriginal);

            $elementoFormateado = [
                "id"          => $category['id'],
                "name"        => $category['name'],
                "box_art_url" => $urlFinal
            ];

            $resultadoFinal[] = $elementoFormateado;
        }

        return $resultadoFinal;
    }
}