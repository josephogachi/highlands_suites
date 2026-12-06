@extends('layouts.app')

@section('title', 'Gallery | '.$hotel['name'])
@section('description', 'Photos of the apartments, rooftop pool, gym and restaurant at '.$hotel['name'].'.')

@section('content')
<section class="sec">
  <div class="wrap">
    <h1 class="page-title">Gallery</h1>
    @if ($images->isEmpty())
      <p class="sub">Photos are on their way.</p>
    @else
      <div class="gallery">
        @foreach ($images as $g)
          <button type="button" class="g-item" data-lightbox data-full="{{ Storage::url($g->image) }}" data-caption="{{ $g->caption }}">
            <img src="{{ Storage::url($g->image) }}" alt="{{ $g->caption ?: $hotel['name'] }}" loading="lazy">
          </button>
        @endforeach
      </div>
    @endif
  </div>
</section>

<dialog class="lightbox" id="lightbox">
  <button type="button" class="lb-close" aria-label="Close">&times;</button>
  <button type="button" class="lb-nav lb-prev" aria-label="Previous">&lsaquo;</button>
  <figure><img alt=""><figcaption></figcaption></figure>
  <button type="button" class="lb-nav lb-next" aria-label="Next">&rsaquo;</button>
</dialog>
@endsection