<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Post;

class PostCacheListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        // info('fire event');
        cache()->forget('posts');
        $posts = Post::with('user', 'category')->orderBy('created_at')->paginate(20);
        // info(cache('posts', $posts));
        cache()->forever('posts', $posts);
        // info(cache()->get('posts'));



    }
}
