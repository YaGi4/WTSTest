<?php

namespace App\Services\Api\Post;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CreatePostService
{
    
    public function handle(Request $request): array
    {
        
        $user = $request->user();

        if (! $user) {
            throw new AuthenticationException('Пользователь не авторизован.');
        }

        $payload = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'text' => ['required', 'string'],
        ])->validate();

        $post = Post::query()->create([
            'user_id' => $user->id,
            'title' => $payload['title'],
            'text' => $payload['text'],
        ]);

        return $this->serialize($post->load('user'));
    }

    
    private function serialize(Post $post): array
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
