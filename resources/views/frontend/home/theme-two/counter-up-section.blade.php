@if (count($counters) > 0)
  <section class="counter-up-section section-padding lazy has-dark-overlay bg-img-center"
    data-bg="{{ Vite::asset('resources/images/counter-bg.jpg') }}">
    <div class="container a-container counter">
      <div class="row g-4 justify-content-center">
        @foreach ($counters as $item)
          <div class="col-md-4 col-sm-6">
            <div class="counter-box-dark">
              <div class="icon">
                @if (!empty($item['image']))
                  <img src="{{ getImage($item['image']) }}" alt="{{ $item['title'] ?? 'Stat' }}" class="img-fluid">
                @elseif (!empty($item['icon']))
                  {!! sanitizeHtml($item['icon']) !!}
                @else
                  <i class="fas fa-award"></i>
                @endif
              </div>
              <span class="counter-number">{{ $item['amount'] ?? 0 }}</span>
              <p>{{ $item['title'] ?? '' }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif
