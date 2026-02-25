<x-layout>
 <x-slot:title>
  Home
 </x-slot:title>

 <div class="max-w-2xl mx-auto">
  <div class="card">
      <form action="/posts" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="relative flex flex-col">
          <textarea
            name="caption"
            placeholder="What's on your mind?"
            class="textarea"
            rows="3"
          >{{ old('caption') }}</textarea>

          <label class="absolute bottom-2 right-2 cursor-pointer">
          <input type="file" name="image" id="imageInput" class="hidden" accept="image/*">
          <img
          src="icons/plus.png"
          alt="upload image"
          class="upload-icon filter grayscale">
          </label>
        </div>
        <div id="fileIndicator" class="file-indicator hidden absolute">
            ✓ Image selected
        </div>
        @error('image')
              <div class="fixed">
                  <span class="error">{{ $message }}</span>
              </div>
        @enderror

        <div class="mt-2 flex items-center justify-end">
          @auth
            <button type="submit" class="btn btn-primary px-4 py-2">
            Post
            </button>
          @else
            <a href="{{ route('posts.create') }}" class="btn btn-primary px-4 py-2">
              Post
            </a>
          @endauth
        </div>
      </form>
    </div>

    <div class="space-y-4 mt-6">
        @forelse ($posts as $post)
            <x-post :post="$post" />
        @empty
            <p>No posts yet</p>
        @endforelse
    </div>
  </div>
</x-layout>