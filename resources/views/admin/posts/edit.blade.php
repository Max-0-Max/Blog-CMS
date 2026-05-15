@extends('layouts.admin')
@section('title', isset($post) ? 'Edit Post' : 'New Post')
 
@section('content')
 
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.posts.index') }}" class="text-gray-400 hover:text-gray-600">←</a>
    <h1 class="text-2xl font-bold">
        {{ isset($post) ? 'Edit: '.$post->title : 'New Post' }}
    </h1>
</div>
 
{{-- Mount the Livewire editor, pass post if editing --}}
@if(isset($post))
    <livewire:admin.post-editor :post="$post" />
@else
    <livewire:admin.post-editor />
@endif
 
@endsection