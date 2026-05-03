<?php

declare(strict_types=1);

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use App\Orchid\Layouts\Post\PostEditLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

class PostEditScreen extends Screen
{
    public Post $post;

    public function query(Post $post): iterable
    {
        return [
            'post' => $post,
        ];
    }

    public function name(): ?string
    {
        return $this->post->exists ? 'Edit Post' : 'Create Post';
    }

    public function permission(): ?iterable
    {
        return ['platform.systems.posts'];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make(__('Remove'))
                ->icon('bs.trash3')
                ->method('remove')
                ->canSee($this->post->exists),
            Button::make(__('Save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): iterable
    {
        return [PostEditLayout::class];
    }

    public function save(Post $post, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'post.user_id' => ['required', 'integer', 'exists:users,id'],
            'post.title' => ['required', 'string', 'max:255'],
            'post.text' => ['required', 'string'],
        ]);

        $post->fill($validated['post'])->save();

        Toast::info(__('Post was saved.'));

        return redirect()->route('platform.posts');
    }

    public function remove(Post $post): RedirectResponse
    {
        $post->delete();

        Toast::info(__('Post was removed.'));

        return redirect()->route('platform.posts');
    }
}
