@if($photo)
  <div class="section-photo" data-parallax-frame="backdrop" style="--photo-dim: {{ $photo['dim'] / 100 }}; --photo-position: {{ $photo['position'] }};" aria-hidden="true">
    <img
      src="{{ $photo['media']->url }}"
      @if($photo['media']->srcset) srcset="{{ $photo['media']->srcset }}" sizes="(max-width: 760px) 800px, max(100vw, 140vh)" @endif
      alt=""
      @if($eager ?? false) fetchpriority="high" @else loading="lazy" @endif
    />
  </div>
@endif
