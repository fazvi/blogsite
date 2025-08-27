<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true; // sabhi authenticated users posts dekh sakte hain
    }

    public function view(User $user, Post $post)
    {
        return true; // sabhi posts dekh sakte hain
    }

    public function create(User $user)
    {
        return true; // authenticated users new post create kar sakte hain
    }

    public function update(User $user, Post $post)
    {
        return $user->id === $post->user_id; // sirf owner update kar sakta hai
    }

    public function delete(User $user, Post $post)
    {
        return $user->id === $post->user_id; // sirf owner delete kar sakta hai
    }

    public function restore(User $user, Post $post)
    {
        return $user->id === $post->user_id;
    }

    public function forceDelete(User $user, Post $post)
    {
        return $user->id === $post->user_id;
    }
}
