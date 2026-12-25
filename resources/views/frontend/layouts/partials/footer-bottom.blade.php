<div class="footer-bottom">
  <div class="footer-bottom-inner">
    <div class="copy-right">
      {!! sanitizeHtml($general->copyright_text ?? ('&copy; ' . date('Y') . ' ' . e($general->site_name ?? 'Hotel Booking Manager') . '. All rights reserved.')) !!}
    </div>

    <ul class="footer-bottom-links">
      <li><a href="{{ route('room.index') }}">@lang('Rooms')</a></li>
      <li><a href="{{ url('/contact') }}">@lang('Support')</a></li>
    </ul>
  </div>
</div>
