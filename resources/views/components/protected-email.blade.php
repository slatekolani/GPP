@props(['email', 'text' => null, 'link' => false, 'subject' => null, 'body' => null, 'icon' => null])

@php
    $display = $text ?? $email;
    $payload = base64_encode(json_encode([
        'email' => $email,
        'text' => $display,
        'subject' => $subject,
        'body' => $body,
        'icon' => $icon,
    ]));
@endphp

@if($link)
    <a href="javascript:void(0)" {{ $attributes->merge(['class' => 'protected-email']) }} data-mail="{{ $payload }}">{{ $slot->isNotEmpty() ? $slot : '' }}</a>
@else
    <span {{ $attributes->merge(['class' => 'protected-email']) }} data-mail="{{ $payload }}">{{ $slot->isNotEmpty() ? $slot : '' }}</span>
@endif
