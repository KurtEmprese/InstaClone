@props(['post'])

<div class="card space-y-2">
    <div class="flex items-center gap-2">
        @if($post->user)
            <div class="size-10 rounded-full avatar">
                <img src="https://api.dicebear.com/7.x/initials/svg?seed={{ urlencode($post->user->name) }}"
                        alt="{{ $post->user->name }}'s avatar"
                        class="rounded-full" />
            </div>
        @endif 
        <span class="username">{{ $post->user->name }}</span>
        <div class="flex items-center gap-1">
            <span class="text-gray-500">·</span>
            <span class="text-gray-500 text-xs">{{ $post->created_at->diffForHumans() }}</span>
            @if ($post->updated_at->gt($post->created_at->addSeconds(5)))
                <span class="text-gray-500">·</span>
                <span class="text-gray-500 text-xs italic">edited</span>
            @endif
        </div>

        <div class="flex ml-auto items-center gap-1">
            @can('update', $post)
                <a href="/posts/{{ $post->id }}/edit" class="action-btn w-8 h-8 p-2">
                    <img src="/icons/edit.png" alt="edit">
                </a>
                <form action="/posts/{{ $post->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this post?')"
                            class="action-btn w-8 h-8 p-2.5">
                        <img src="/icons/delete.png" alt="delete">
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <p>{{ $post->caption }}</p>

    @if($post->image_path)
    <div class="-mx-4">
        <img src="/storage/{{ $post->image_path }}" class="post-image">
    </div>
    @endif

    <div class="flex items-center gap-1">
        <div class="icon">
            <button onclick="toggleLike(this, {{ $post->id }})" class="flex items-center">
                <img src="{{ $post->isLikedBy(auth()->user()) ? '/icons/hearted.png' : '/icons/heart.png' }}"
                     alt="like" class="heart-icon">
            </button>
        </div>
        <span class="like-count font-medium">{{ $post->likes_count }}</span>
    </div>
</div>