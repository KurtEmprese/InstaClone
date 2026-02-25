<x-layout>
    <x-slot:title>
        Edit Post
    </x-slot:title>

    <div class="max-w-xl mx-auto">
        <h1 class="font-semibold text-lg ml-1">Edit Post</h1>

        <div class="card mt-1">
            <div class="flex items-center gap-2">
                <img src="https://api.dicebear.com/7.x/initials/svg?seed={{ urlencode($post->user->name) }}"
                    alt="{{ $post->user->name }}'s avatar"
                    class="avatar" />
                <span class="username">{{ $post->user->name }}</span>
            </div>
            <form action="/posts/{{ $post->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="relative flex flex-col mt-2">
                    <textarea name="caption"
                    placeholder="What's on your mind?"
                    class="textarea"
                    x-data
                    x-init="$el.focus(); $el.setSelectionRange($el.value.length, $el.value.length)"
                    autofocus
                    >{{ old('caption', $post->caption) }}</textarea>
                    <div class="-mx-4 my-2">
                        <img src="/storage/{{ $post->image_path }}"
                        class="post-image">
                    </div>
                    <div class="-mb-1 flex justify-between">
                        <a href="/" class="btn btn-secondary px-4 border">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</x-layout>