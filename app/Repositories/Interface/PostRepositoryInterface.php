<?php

namespace App\Perositories\Interface;

use App\Models\PostModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostRepositoryInterface
{
    //В интерфейсе описываем свойства репозитория

    public function getPublishedPaginated(?string $search, int $perPage): LengthAwarePaginator
    {
        //Отображение постов с функцией поиска
    }

    public function getPublishedBySlugOrFail(string $slug): PostModel
    {
        //Отображение поста по слагу
    }
}
