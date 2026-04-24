<x-app-layout>
    <x-slot name="header">
        <h2>Detail Note</h2>
    </x-slot>

    <div style="padding:20px;">
        <h3>{{ $note->title }}</h3>
        <p>{{ $note->content }}</p>

        <br><br>
        <a href="/notes">Kembali</a>
    </div>
</x-app-layout>