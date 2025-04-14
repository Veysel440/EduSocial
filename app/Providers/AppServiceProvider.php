<?php

namespace App\Providers;

use App\Contracts\AdminCommentServiceInterface;
use App\Contracts\CommentServiceInterface;
use App\Contracts\ImageUploadServiceInterface;
use App\Contracts\LikeInterface;
use App\Contracts\LikeServiceInterface;
use App\Contracts\MessageServiceInterface;
use App\Contracts\NotificationInterface;
use App\Contracts\NotificationServiceInterface;
use App\Contracts\PostBookmarkServiceInterface;
use App\Contracts\PostDeleteServiceInterface;
use App\Contracts\PostLikeServiceInterface;
use App\Contracts\PostServiceInterface;
use App\Contracts\PostStoreServiceInterface;
use App\Contracts\PostUpdateServiceInterface;
use App\Contracts\ProfileServiceInterface;
use App\Contracts\UserServiceInterface;
use App\Services\AdminCommentService;
use App\Services\CommentService;
use App\Services\ImageUploadService;
use App\Services\LikeService;
use App\Services\LikService;
use App\Services\MessageService;
use App\Services\NoticeService;
use App\Services\NotificationService;
use App\Services\PostBookmarkService;
use App\Services\PostDeleteService;
use App\Services\PostLikeService;
use App\Services\PostService;
use App\Services\PostStoreService;
use App\Services\PostUpdateService;
use App\Services\ProfileService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(ImageUploadServiceInterface::class, ImageUploadService::class);
        $this->app->bind(ProfileServiceInterface::class, ProfileService::class);
        $this->app->bind(PostStoreServiceInterface::class, PostStoreService::class);
        $this->app->bind(PostUpdateServiceInterface::class, PostUpdateService::class);
        $this->app->bind(PostDeleteServiceInterface::class, PostDeleteService::class);
        $this->app->bind(PostLikeServiceInterface::class, PostLikeService::class);
        $this->app->bind(PostBookmarkServiceInterface::class, PostBookmarkService::class);
        $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
        $this->app->bind(CommentServiceInterface::class, CommentService::class);
        $this->app->bind(MessageServiceInterface::class, MessageService::class);
        $this->app->bind(AdminCommentServiceInterface::class, AdminCommentService::class);
        $this->app->bind(LikeServiceInterface::class, LikeService::class);
        $this->app->bind(PostServiceInterface::class, PostService::class);
        $this->app->bind(LikeInterface::class, LikService::class);
        $this->app->bind(NotificationInterface::class, NoticeService::class);
    }

    public function boot(): void
    {
        //
    }
}
