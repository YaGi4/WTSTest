<?php

declare(strict_types=1);

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use App\Orchid\Layouts\Post\PostListLayout;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

class PostListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'posts' => Post::query()
                ->with('user')
                ->orderByDesc('id')
                ->paginate(),
        ];
    }

    public function name(): ?string
    {
        return 'Post Management';
    }

    public function permission(): ?iterable
    {
        return ['platform.systems.posts'];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.posts.create'),
        ];
    }

    public function layout(): iterable
    {
        return [PostListLayout::class];
    }

    public function remove(Request $request): void
    {
        Post::findOrFail($request->integer('id'))->delete();

        Toast::info(__('Post was removed'));
    }
}
