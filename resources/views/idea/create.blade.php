<x-layout>
    <form method="POST" action="/ideas">
        @csrf

        <div>
            <label>Create New Idesa</label>
            <div>
                <textarea></textarea>
                @error('description')
                 <p>{{ $message }}</p>
                @enderror
            </div>
        </div>
    </form>
</x-layout>