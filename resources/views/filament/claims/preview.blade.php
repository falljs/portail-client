@php
    use Illuminate\Support\Facades\Storage;

    $ext = pathinfo($record->file_path, PATHINFO_EXTENSION);
    $url = Storage::disk('public')->url($record->file_path);
@endphp

@if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
    <img src="{{ $url }}" class="w-full rounded-xl shadow">
@elseif($ext === 'pdf')
    <iframe src="{{ $url }}" class="w-full h-[70vh] rounded-xl"></iframe>
@else
    <a href="{{ $url }}" target="_blank" class="text-primary-600 underline">
        Télécharger le fichier
    </a>
@endif
