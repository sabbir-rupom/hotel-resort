<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $pageTitle ?? '404 | page not found' }}</title>
  <link rel="shortcut icon" type="image/png" href="{{ getImage(getFilePath('logoIcon') . '/favicon.png') }}">
  <link rel="stylesheet" href="{{ asset('build/assets/css/bootstrap.min.css') }}">
</head>



<body>
  <div class="error w-100 vh-100 d-flex align-items-center">
    <div class="section flex-column align-items-center justify-content-center m-auto">
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-7 text-center">
            <div class="row justify-content-center">
              <div class="col-xl-10">
                <h4 class="text-danger">@lang('THE SITE IS UNDER MAINTENANCE')</h4>
              </div>
              <div class="col-sm-6 col-8 mt-3">
                <img src="{{ Vite::asset('resources/images/maintenance.png') }}" alt="@lang('image')"
                  class="img-fluid mx-auto mb-5">
              </div>
            </div>
            <span class="mx-auto mt-3 text-center">{!! sanitizeHtml($general->maintenance_description ?? '') !!}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
