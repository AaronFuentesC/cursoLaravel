<div {{ $attributes->merge(['class' =>" p-4 text-sm text-fg-brand-strong rounded-base rounded-lg " .  $class ]) }}
    role="alert">
    <span class="font-medium">{{ $title ?? 'Info Alert!'}}</span> {{ $slot }}
</div>