{{--
    @var \App\Models\BlogPost $model
--}}

<div class="mb-4">
    <form method="POST" action="{{ route('admin.blog.posts.destroy', $model->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit"
                onclick="return confirm('{{ __('Are you sure you want to delete this post?') }}')"
                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
            {{ __('Delete') }}
        </button>
    </form>
</div>

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-1">{{ __('Created') }}</label>
    <p class="text-gray-900 dark:text-gray-100">{{ $model->created_at?->format('d.m.Y H:i') ?? __('N/A') }}</p>
</div>

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-1">{{ __('Updated') }}</label>
    <p class="text-gray-900 dark:text-gray-100">{{ $model->updated_at?->format('d.m.Y H:i') ?? __('N/A') }}</p>
</div>

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-1">{{ __('Published') }}</label>
    <p class="text-gray-900 dark:text-gray-100">{{ $model->published_at?->format('d.m.Y H:i') ?? __('N/A') }}</p>
</div>
