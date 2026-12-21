@php
    $noticeMessage = session('success') ?? session('error');
    $noticeType = session()->has('success') ? 'success' : (session()->has('error') ? 'error' : 'neutral');
@endphp
<div
    class="notice notice-{{ $noticeType }} {{ $noticeMessage ? 'show' : '' }}"
    id="notice"
    role="status"
    aria-live="polite"
>
    <i class="notice__icon bi {{ $noticeType === 'success' ? 'bi-check-circle-fill' : ($noticeType === 'error' ? 'bi-exclamation-circle-fill' : 'bi-bell-fill') }}"></i>
    <span class="notice__text">{{ $noticeMessage }}</span>
    <button class="notice__close" type="button" aria-label="Tutup notifikasi">
        <i class="bi bi-x-lg"></i>
    </button>
</div>
