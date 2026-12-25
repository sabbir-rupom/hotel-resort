<div class="back-top">
  <a href="#" class="back-to-top">
    <i class="fas fa-angle-up"></i>
  </a>
</div>

@if (isTrue($general->cookie_status ?? false) && empty(getCookie('gdpr_cookie')) && !isset($cookieView))
  <div id="cookiePolicy" class="cookies-card bg--default radius--10px text-center">
    <div class="cookies-card__icon">
      <i class="fas fa-cookie-bite"></i>
    </div>
    <p class="cookies-card__content mt-4">
      {!! sanitizeHtml($general->cookie_short_desc ?? 'Cookie') !!}
      <a class="text-primary ms-2" href="{{ route('cookie.policy') }}" target="_blank">@lang('learn more')</a>
    </p>
    <div class="cookies-card__btn mt-4">
      <button data-url="{{ route('cookie.accept') }}" type="button" class="cookies-btn btn btn-primary rounded-pill px-4 py-2 policy">@lang('Allow')</button>
    </div>
  </div>
@endif
