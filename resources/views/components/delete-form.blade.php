@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="cursor-pointer font-medium text-red-700 hover:text-red-900">Delete</button>
</form>
