{{--
    @var \App\Models\BlogCategory $model
--}}

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-1">{{ __('Created') }}</label>
    <p class="text-gray-900 dark:text-gray-100">{{ $model->created_at?->format('d.m.Y H:i') ?? __('N/A') }}</p>
</div>

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-1">{{ __('Updated') }}</label>
    <p class="text-gray-900 dark:text-gray-100">{{ $model->updated_at?->format('d.m.Y H:i') ?? __('N/A') }}</p>
</div>

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-1">{{ __('Deleted') }}</label>
    <p class="text-gray-900 dark:text-gray-100">{{ $model->deleted_at?->format('d.m.Y H:i') ?? __('N/A') }}</p>
</div>
