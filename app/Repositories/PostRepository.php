<?php

namespace App\Repositories;

use App\Repositories\Interface\PostRepositoryInterface;
use App\Models\PostModel;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository implements PostRepositoryInterface
{
    // Используем Репозиторий для работы с данными

    public function getPublishedPaginated(?string $search, int $perPage): LengthAwarePaginator
    {
        //Отображение постов с функцией поиска
        $query = PostModel::where('is_published','!=',null);
        //$query = PostModel::where('is_published',true); //ЗАМЕНИТЬ ПОТОМ!!!!

        if ($search = trim((string)$search)){
            $query->where(function ($q) use ($search){
                $q->where('title','like',"%{$search}%")
                    ->orWhere('anons','like',"%{$search}%")
                    ->orWhere('body','like',"%{$search}%");
            });
        }

        $posts = $query->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return $posts;

    }

    public function getPublishedBySlugOrFail(string $slug): PostModel
    {
        //Отображение поста по слагу
        return PostModel::where('slug',$slug)
            ->where('is_published', true)
            ->firstOrFail();
    }
}
