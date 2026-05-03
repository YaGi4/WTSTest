<?php

declare(strict_types=1);

use App\Orchid\Screens\PlatformScreen;
use App\Orchid\Screens\Post\PostEditScreen;
use App\Orchid\Screens\Post\PostListScreen;
use App\Orchid\Screens\User\UserEditScreen;
use App\Orchid\Screens\User\UserListScreen;
use App\Orchid\Screens\User\UserProfileScreen;
use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;

Route::screen('/main', PlatformScreen::class)->name('platform.main');

Route::screen('profile', UserProfileScreen::class)
    ->name('platform.profile')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.index')->push(__('Profile')));

Route::screen('users', UserListScreen::class)
    ->name('platform.systems.users')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.index')->push(__('Users')));

Route::screen('users/create', UserEditScreen::class)
    ->name('platform.systems.users.create');

Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.systems.users.edit');

Route::screen('posts', PostListScreen::class)
    ->name('platform.posts')
    ->breadcrumbs(fn (Trail $trail) => $trail->parent('platform.index')->push(__('Posts')));

Route::screen('posts/create', PostEditScreen::class)->name('platform.posts.create');
Route::screen('posts/{post}/edit', PostEditScreen::class)->name('platform.posts.edit');
