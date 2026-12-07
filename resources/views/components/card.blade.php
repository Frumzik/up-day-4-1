@props(['title'])

<div {{ $attributes->class(['card shadow-sm']) }}>
    <div class="card-body p-4">
        <h1 class="h4 mb-4">{{ $title }}</h1>
        {{ $slot }}
    </div>
</div>
