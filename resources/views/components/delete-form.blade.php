@props([
    'action',
    'label' => 'Delete',
    'confirm' => 'Are you sure you want to delete this item?',
])

<form action="{{ $action }}" method="POST" onsubmit="return confirm(@js($confirm));" {{ $attributes->merge(['class' => 'inline']) }}>
    @csrf
    @method('DELETE')
    <button type="submit"
            class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 cursor-pointer transition whitespace-nowrap">
        {{ $label }}
    </button>
</form>