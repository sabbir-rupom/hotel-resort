@once
  @push('script-vendor')
    <script src="{{ url('build/assets/js/iziToast.min.js') }}"></script>
  @endpush

  @push('script-lib')
    <script src="{{ url('build/assets/js/iziToast.min.js') }}"></script>
  @endpush
@endonce

@push('script')
  @php
    $position = auth('admin')->check() ? 'topRight' : 'bottomRight';
    $allowedTypes = ['success', 'error', 'warning', 'info'];
  @endphp

  @if (session()->has('notify'))
    @foreach (session('notify') as $msg)
      @if (is_array($msg) && isset($msg[0], $msg[1]) && in_array($msg[0], $allowedTypes, true))
        <script>
          "use strict";
          if (typeof iziToast !== 'undefined') {
            iziToast[{{ Js::from($msg[0]) }}]({
              message: @json(__($msg[1])),
              position: @json($position)
            });
          }
        </script>
      @endif
    @endforeach
  @endif

  @if (isset($errors) && $errors->any())
    @php
      $uniqueErrors = collect($errors->all())->unique();
    @endphp
    <script>
      "use strict";
      if (typeof iziToast !== 'undefined') {
        @foreach ($uniqueErrors as $error)
          iziToast.error({
            message: @json(__($error)),
            position: @json($position)
          });
        @endforeach
      }
    </script>
  @endif

  <script>
    "use strict";

    function notify(status, message) {
      if (typeof iziToast === 'undefined' || typeof iziToast[status] !== 'function') {
        return;
      }
      if (typeof message === 'string') {
        iziToast[status]({
          message: message,
          position: @json($position)
        });
      } else {
        $.each(message, function(i, val) {
          iziToast[status]({
            message: val,
            position: @json($position)
          });
        });
      }
    }

    $(function() {
      $('.confirm-dialogue').on('click', function(e) {
        e.preventDefault();
        let data = $(this).data();
        let form = data.form ? $(this).closest('form') : false;

        if (data.question && typeof iziToast !== 'undefined') {
          iziToast.question({
            timeout: 20000,
            close: false,
            overlay: true,
            displayMode: 'once',
            id: 'question',
            zindex: 999,
            title: 'Hey',
            message: data.question,
            position: 'center',
            buttons: [
              ['<button><b>Proceed</b></button>', function(instance, toast) {
                if (form) {
                  $(form).trigger('submit');
                }
                instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
              }, true],
              ['<button>Cancel</button>', function(instance, toast) {
                instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
              }],
            ],
          });
        } else {
          return false;
        }
      });
    });
  </script>
@endpush
