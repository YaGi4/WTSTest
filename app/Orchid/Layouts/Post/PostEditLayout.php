<?php

declare(strict_types=1);

namespace App\Orchid\Layouts\Post;

use App\Models\User;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

class PostEditLayout extends Rows
{
    public function fields(): iterable
    {
        return [
            Relation::make('post.user_id')
                ->fromModel(User::class, 'name')
                ->title('Author')
                ->required(),

            Input::make('post.title')
                ->title('Title')
                ->required()
                ->max(255),

            TextArea::make('post.text')
                ->title('Text')
                ->rows(12)
                ->required(),
        ];
    }
}
