@extends('layouts.admin')

@section('content')
<div class="max-w-xl mx-auto py-8 px-4">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.categories.index') }}"
           class="text-gray-400 hover:text-gray-600 text-sm">← Back</a>
        <h1 class="text-2xl font-bold text-gray-800">Edit Category</h1>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST"
              class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name"
                       value="{{ old('name', $category->name) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                              focus:ring-2 focus:ring-purple-400">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                <input type="text" disabled
                       value="{{ $category->slug }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              bg-gray-50 text-gray-400 cursor-not-allowed">
                <p class="text-xs text-gray-400 mt-1">Auto-generated from name on save.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                 focus:ring-2 focus:ring-purple-400 resize-none"
                          placeholder="Optional description...">{{ old('description', $category->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Badge Color</label>
                <div class="flex items-center gap-3">
                    <input type="color" name="color"
                           value="{{ old('color', $category->color) }}"
                           class="w-10 h-10 rounded-lg border border-gray-300 cursor-pointer p-1">
                    <span class="text-xs text-gray-400">Shown on category badges</span>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-purple-700 text-white py-2.5 rounded-xl text-sm
                           font-medium hover:bg-purple-800">
                Save Changes
            </button>
        </form>
    </div>

    {{-- Danger zone --}}
    <div class="mt-6 bg-white rounded-2xl border border-red-100 p-6">
        <h3 class="text-sm font-semibold text-red-600 mb-3">Danger Zone</h3>
        <p class="text-xs text-gray-500 mb-4">
            Deleting this category will remove it from all posts (posts are kept, category is set to none).
        </p>
        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
              onsubmit="return confirm('Delete {{ $category->name }}? This cannot be undone.')">
            @csrf @method('DELETE')
            <button class="bg-red-500 text-white px-4 py-2 rounded-xl text-sm hover:bg-red-600">
                Delete Category
            </button>
        </form>
    </div>
</div>
@endsection