<?php

namespace App\Service;

use App\Http\Requests\storePostRequest;
use App\Http\Requests\updatePostRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\PostModel;
use Illuminate\Support\Facades\Storage;

class PostService
{
    //В сервисах проводим бизнеcc-операции: сохранение, удаление, обновление записей

    public static function createSlug(string $title): string
    {
        $slugBase = Str::slug($title);

        do {
            $slugNumber = random_int(0,99999);

            $slug = $slugBase . '-' . $slugNumber;
        } while (PostModel::where('slug', $slug)->exists());

        return $slug;
    }

    public static function storePost(array $data): PostModel
    {

        return DB::transaction(function() use ($data){
            $image = $data['image']?? null;
            unset($data['image'], $data['remove_image']);

            $data['is_published'] = (bool)($data['is_published']??false);

            if($data['is_published'])
            {
                $data['published_at'] = now()->format('Y-m-d\TH:i');
            }

            $data['slug'] = PostService::createSlug($data['title']);

            $post=PostModel::create($data);

            if($image) {
                $path=$image->store('posts','public');// Сохраняем в публичном диске
                $post->image = $path;
                $post->save();
            }

            return $post;
        });

    }


    public static function updatePost(PostModel $post, array $data): PostModel
    {
        return DB::transaction(function() use ($post, $data){
            $newImage = $data['image']?? null;//Если меняем изображение
            $removeImage = (bool)($data['remove_image']??false);//Или удаляем
            unset($data['image'], $data['remove_image']);

            $data['is_published'] = (bool)($data['is_published']??false);// Пользователь может опубликовать или скрыть пост

            if($data['is_published'])
            {
                $data['published_at'] = now()->format('Y-m-d\TH:i');
            }
            else{
                $data['published_at']=null;
            }

            $post->update($data);

            if($removeImage && ($post->image)) {
                Storage::disk('public')->delete($post->image);
                $post->image=null;
            }

            if($newImage){
                if($post->image){
                    Storage::disk('public')->delete($post->image);
                }
                $path = $newImage->store('posts','public');// Сохраняем новое изображение в публичном диске
                $post->image = $path;
            }

            $post->save();

            return $post;
        });
    }

    public static function deletePost(PostModel $post): void
    {
        DB::transaction(function() use ($post){
            if($post->image){
                Storage::disk('public')->delete($post->image);
            }
            $post->delete();

        });
    }
}
