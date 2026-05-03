<?php

namespace App\Services\Api\Post;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

class ListMyPostsService extends ListPostsService
{
    
    public function handle(Request $request): array
    {
        
        $user = $request->user();

        if (! $user) {
            throw new AuthenticationException('Пользователь не авторизован.');
        }

        $params = $this->validatedParams($request);

        $query = Post::query()
            ->where('user_id', $user->id)
            ->with('user');

        $this->applyFiltersAndSorting($query, $params);

        $page = (int) floor(($params['offset'] / $params['limit']) + 1);
        $paginator = $query->paginate(
            perPage: $params['limit'],
            page: $page
        );

        return [
            'data' => collect($paginator->items())->map(fn (Post $post): array => $this->serialize($post))->all(),
            'pagination' => [
                'total' => $paginator->total(),
                'limit' => $params['limit'],
                'offset' => $params['offset'],
            ],
        ];
    }
}
