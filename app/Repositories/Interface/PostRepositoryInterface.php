<?php

namespace App\Repositories\Interface;

use App\Models\PostModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostRepositoryInterface
{
    //В интерфейсе описываем свойства репозитория
    public function getPublishedPaginated(?string $search, int $perPage): LengthAwarePaginator;

    public function getPaginated(?string $search, int $perPage): LengthAwarePaginator;

    public function getPublishedBySlugOrFail(string $slug): PostModel;
}
