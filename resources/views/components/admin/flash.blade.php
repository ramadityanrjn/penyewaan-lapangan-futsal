<div>
    @if (session('success')) <p class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</p> @endif
    @if (session('error')) <p class="p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</p> @endif
</div>