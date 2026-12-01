@if ($applications->hasPages())
    <nav class="actions" aria-label="Halaman permohonan">
        @if ($applications->previousPageUrl())<a href="{{ $applications->previousPageUrl() }}">Sebelumnya</a>@endif
        <span>Halaman {{ $applications->currentPage() }} dari {{ $applications->lastPage() }}</span>
        @if ($applications->nextPageUrl())<a href="{{ $applications->nextPageUrl() }}">Berikutnya</a>@endif
    </nav>
@endif
