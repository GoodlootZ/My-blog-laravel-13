<?php

namespace App\Http\Controllers;

use App\Http\Requests\storePostRequest;
use App\Http\Requests\updatePostRequest;
use App\Models\PostModel;
use App\Repositories\Interface\PostRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Service\PostService;

class PostController extends Controller
{
    public function __construct(
        private PostService $service,
        private PostRepositoryInterface $posts
    ){}

    public function index(Request $request): View
    {
        $posts = $this->posts->getPublishedPaginated($request->q, 4);

        return view('post.index',  compact('posts'));
    }

    public function adminIndex(Request $request): View
    {
        $posts = $this->posts->getPaginated($request->q, 4);

        return view('post.adminindex',  compact('posts'));
    }

    public function create(): View
    {
        return view('post.create');
    }

    public function show(PostModel $post): View
    {
        return view('post.show', compact('post'));
    }

    public function edit(PostModel $post): View
    {
        return view('post.edit', compact('post'));
    }

    public function store(storePostRequest $request)
    {
        $data = $request->validated();

        $post = $this->service->storePost($data);

        return redirect()->route('posts.show', $post)->with('messages','Пост успешно создан');
    }

    public function update(updatePostRequest $request, PostModel $post)
    {
        $data = $request->validated();

        $updatedPost = $this->service->updatePost($post, $data);

        return redirect()->route('posts.show', $updatedPost)->with('messages','Пост успешно изменён');
    }

    public function destroy(PostModel $post)
    {
        $this->service->deletePost($post);

        return redirect()->back()->with('messages','Пост успешно удалён');
    }
}
