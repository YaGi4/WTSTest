<?php

declare(strict_types=1);

namespace App\Orchid\Layouts\Post;

use App\Models\Post;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

class PostListLayout extends Table
{
    public $target = 'posts';

    public function columns(): array
    {
        return [
            TD::make('id', 'ID')->sort(),
            TD::make('title', 'Title')->sort(),
            TD::make('user.name', 'Author'),
            TD::make('created_at', 'Created')->sort(),
            TD::make('Actions')
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Post $post) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        Link::make(__('Edit'))
                            ->route('platform.posts.edit', $post->id)
                            ->icon('bs.pencil'),
                        Button::make(__('Delete'))
                            ->icon('bs.trash3')
                            ->method('remove', ['id' => $post->id]),
                    ])),
        ];
    }
}
