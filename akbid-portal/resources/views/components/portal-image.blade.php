@props([
    'src' => null,
    'alt' => 'Dokumentasi Akbid Bhakti Husada',
    'fallback' => null,
    'disk' => null,
    'loading' => 'lazy',
])

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $fallbackUrl = asset('images/placeholder.svg');
    if (filled($fallback)) {
        $fallbackValue = trim((string) $fallback);
        $fallbackUrl = Str::startsWith($fallbackValue, ['http://', 'https://', '//', 'data:image/'])
            ? $fallbackValue
            : asset(ltrim($fallbackValue, '/'));
    }

    $resolvedUrl = $fallbackUrl;

    if (filled($src)) {
        $value = trim((string) $src);

        if (Str::startsWith($value, ['http://', 'https://', '//', 'data:image/'])) {
            $resolvedUrl = $value;
        } else {
            $relative = ltrim($value, '/');

            if (file_exists(public_path($relative))) {
                $resolvedUrl = asset($relative);
            } elseif (Str::startsWith($relative, ['images/', 'storage/', 'build/', 'assets/'])) {
                $resolvedUrl = asset($relative);
            } else {
                $targetDisk = $disk ?: (config('filesystems.default') === 'local' ? 'public' : config('filesystems.default'));

                try {
                    $diskUrl = Storage::disk($targetDisk)->url($relative);
                    $resolvedUrl = filled($diskUrl) ? $diskUrl : $fallbackUrl;
                } catch (\Throwable) {
                    $resolvedUrl = $fallbackUrl;
                }
            }
        }
    }
@endphp

<img
    src="{{ $resolvedUrl }}"
    alt="{{ $alt }}"
    loading="{{ $loading }}"
    data-fallback="{{ $fallbackUrl }}"
    onerror="this.onerror=null;this.src=this.dataset.fallback;"
    {{ $attributes->merge(['class' => 'block max-w-full']) }}
/>
