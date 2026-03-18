<x-layout>
    <form method="POST" action="/ideas/{{ $idea->id }}">
        @csrf
        @method('PUT')
        <textarea>{{ $idea->description }}</textarea>
    </form>
</x-layout>