<?php

namespace App\Services\Api\Post;

use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ListPostsService
{
    
    public function handle(Request $request): array
    {
        $params = $this->validatedParams($request);

        $query = Post::query()->with('user');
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

    
    protected function validatedParams(Request $request): array
    {
        
        $validated = Validator::make($request->query(), [
            'sort_by' => ['nullable', Rule::in(['created_at', 'title'])],
            'sort_direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ])->validate();

        return [
            'sort_by' => $validated['sort_by'] ?? 'created_at',
            'sort_direction' => $validated['sort_direction'] ?? 'desc',
            'limit' => $validated['limit'] ?? 20,
            'offset' => $validated['offset'] ?? 0,
            'date_from' => $validated['date_from'] ?? null,
            'date_to' => $validated['date_to'] ?? null,
        ];
    }

    
    protected function applyFiltersAndSorting(Builder $query, array $params): void
    {
        if ($params['date_from']) {
            $query->whereDate('created_at', '>=', $params['date_from']);
        }

        if ($params['date_to']) {
            $query->whereDate('created_at', '<=', $params['date_to']);
        }

        $query->orderBy($params['sort_by'], $params['sort_direction']);
    }

    
    protected function serialize(Post $post): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'text' => $post->text,
            'created_at' => $post->created_at?->toISOString() ?? '',
            'author' => [
                'id' => $post->user->id,
                'name' => $post->user->name,
                'email' => $post->user->email,
            ],
        ];
    }
}
