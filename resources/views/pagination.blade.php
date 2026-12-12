@if($paginator->total())
<nav class="pager" aria-label="Halaman">
<span>Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</span>
@if($paginator->hasPages())<div class="pages">
@if($paginator->onFirstPage())<span class="off">Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>@endif
@foreach($elements as $el)
  @if(is_string($el))<span class="off">{{ $el }}</span>
  @else @foreach($el as $n => $url)<a href="{{ $url }}" @if($n == $paginator->currentPage()) aria-current="page" @endif>{{ $n }}</a>@endforeach @endif
@endforeach
@if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>@else<span class="off">Berikutnya</span>@endif
</div>@endif
</nav>
@endif
