<div>
    <form wire:submit.prevent="save" enctype="multipart/form-data" class="space-y-5">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
            <input type="text" wire:model="title"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
            <select wire:model="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                <option value="">— None —</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
            <textarea wire:model="excerpt" rows="2"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Body *</label>
            <textarea wire:model="body" rows="12"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 font-mono text-sm"></textarea>
            @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
            <input type="file" wire:model="featured_image" accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-purple-100 file:text-purple-700">
            <p class="text-xs text-gray-400 mt-1">JPG, PNG or WebP · max 3 MB</p>
            @if($currentThumb)
                <img src="{{ $currentThumb }}" class="mt-2 h-24 rounded-lg object-cover">
            @endif
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
            <select wire:model="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="bg-purple-700 text-white px-6 py-2 rounded-lg hover:bg-purple-800 font-medium">
                Save Post
            </button>
        </div>

    </form>
</div>