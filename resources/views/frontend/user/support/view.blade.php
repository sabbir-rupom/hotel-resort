@extends('frontend.layouts.user-panel')

@section('title')
  @lang($pageTitle)
@endsection

@section('panel')

  <div class="card custom--card">
    <div class="card-header">
      <div class="row">
        <div class="col-sm-10 d-flex align-items-center flex-wrap">
          @if (intval($myTicket->status) <= 0)
            <span class="badge bg-danger">@lang('Open')</span>
          @elseif(intval($myTicket->status) === 1)
            <span class="badge bg-primary">@lang('Answered')</span>
          @elseif(intval($myTicket->status) === 2)
            <span class="badge bg-warning">@lang('Replied')</span>
          @elseif($myTicket->status >= 3)
            <span class="badge bg-secondary">@lang('Closed')</span>
          @endif

          <h6 class="ms-2">[@lang('Ticket')#{{ $myTicket->ticket }}] {{ $myTicket->subject }}</h6>
        </div>
        <div class="col-sm-2 text-end">
          @if ($myTicket->status != 3)
            <button class="btn btn--danger text-white btn-sm confirmationBtn" type="button"
              data-question="@lang('Are you sure to close this ticket?')" data-action="{{ route('ticket.close', $myTicket->id) }}"
              @guest disabled @endguest><i class="la la-lg la-times-circle"></i>
            </button>
          @endif
        </div>
      </div>
    </div>
    @if ($myTicket->status < 3)
      <div class="card-body">
        <form method="post" action="{{ route('ticket.reply', $myTicket->id) }}" enctype="multipart/form-data">
          @csrf

          <div class="form-group">
            <textarea name="message" class="form--control" placeholder="@lang('Your reply...')">{{ old('message') }}</textarea>
          </div>

          <div class="text-end">
            <a href="javascript:void(0)" class="btn border-primary text-primary btn-sm addFile"><i class="la la-plus"></i>
              @lang('Add New')</a>
          </div>

          <div class="form-group">
            <label class="form-label">@lang('Attachments')</label> <small class="text-danger">@lang('Max 5 files can be uploaded').
              @lang('Maximum upload size is') {{ ini_get('upload_max_filesize') }}</small>
            <input type="file" name="attachments[]" class="form-control custom--file-upload" />
            <div id="fileUploadsContainer"></div>
            <small class="ticket-attachments-message text-muted my-2">
              @lang('Allowed File Extensions'): .@lang('jpg'), .@lang('jpeg'), .@lang('png'), .@lang('pdf'),
              .@lang('doc'), .@lang('docx')
            </small>
          </div>
          <div class="form-group text-end mt-3">
            <button type="submit" class="btn btn-md btn-primary w-100">@lang('Reply')</button>
          </div>
        </form>
      </div>
    @endif
  </div>


  <div class="card custom--card mt-4">
    @foreach ($messages as $message)
      @if ($message->admin_id <= 0)
        <div class="single-reply">
          <div class="left">
            <h6>{{ $message->ticket->name }}</h6>
          </div>
          <div class="right">
            <small class="fst-italic text-primary">@lang('Posted on')
              {{ $message->created_at->format('l, dS F Y @ H:i') }}</small>
            <p class="my-3">{{ $message->message }}</p>
            @if ($message->attachments->count() > 0)
              <div class="mt-2">
                @foreach ($message->attachments as $k => $image)
                  <a href="{{ route('ticket.download', encrypt($image->id)) }}"
                    class="btn btn-sm btn-outline-secondary mr-3"><i class="la la-file"></i>
                    @lang('Attachment') {{ ++$k }} </a>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      @else
        <div class="single-reply">
          <div class="left">
            <h6>{{ $message->admin->name }}</h6>
            <p class="lead text-muted">@lang('Staff')</p>
          </div>
          <div class="right">
            <small class="fst-italic text-primary">@lang('Posted on')
              {{ $message->created_at->format('l, dS F Y @ H:i') }}</small>
            <p class="mt-3">{{ $message->message }}</p>
            @if ($message->attachments->count() > 0)
              <div class="mt-2">
                @foreach ($message->attachments as $k => $image)
                  <a href="{{ route('ticket.download', encrypt($image->id)) }}" class="mr-3"><i class="la la-file"></i>
                    @lang('Attachment') {{ ++$k }} </a>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      @endif
    @endforeach
  </div>

  <x-confirmation-modal></x-confirmation-modal>
@endsection

@push('css')
  <style>
    .input-group-text:focus {
      box-shadow: none !important;
    }

    #confirmationModal .btn {
      padding: 0.375rem .75rem !important;
    }
  </style>
@endpush
@push('script')
  <script>
    (function($) {
      "use strict";
      var fileAdded = 0;
      $('.addFile').on('click', function() {
        if (fileAdded >= 4) {
          notify('error', 'You\'ve added maximum number of file');
          return false;
        }
        fileAdded++;
        $("#fileUploadsContainer").append(`
                    <div class="input-group my-3">
                        <input type="file" name="attachments[]" class="form-control custom--file-upload" required />
                        <button class="input-group-text btn-danger remove-btn"><i class="las la-times"></i></button>
                    </div>
                `)
      });
      $(document).on('click', '.remove-btn', function() {
        fileAdded--;
        $(this).closest('.input-group').remove();
      });
    })(jQuery);
  </script>
@endpush
