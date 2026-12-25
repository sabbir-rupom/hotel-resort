@extends('admin.layouts.app')
@section('panel')
  <div class="popup-form-container">
    <div class="row justify-content-center">
      @for ($i = 1; $i <= 7; $i++)
        <div class="col-lg-3 col-md-6">
          <a href="{{ route('admin.popups.create', ['type' => $i]) }}" class="d-block mb-4">
            <div class="card">
              <div class="card-body">
                <img src="{{ Vite::asset('resources/images/popups/popup-' . $i . '.jpg') }}"
                  alt="Popup Image {{ $i }}" class="img-fluid popup-image-type">
                <h5 class="text-center mt-3 mb-1">Type - {{ $i }}</h5>
              </div>
            </div>
          </a>
        </div>
      @endfor
    </div>
  </div>
@endsection
