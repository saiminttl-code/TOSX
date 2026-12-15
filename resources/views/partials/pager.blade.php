@if ($paginator->hasPages())
<nav aria-label="Halaman">
  @if ($paginator->onFirstPage())<span class="btn sm" aria-disabled="true">‹ Sebelumnya</span>@else<a class="btn sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>@endif
  <span class="hint" style="align-self:center">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
  @if ($paginator->hasMorePages())<a class="btn sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>@else<span class="btn sm" aria-disabled="true">Berikutnya ›</span>@endif
</nav>
@endif
