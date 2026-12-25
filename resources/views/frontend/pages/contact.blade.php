@extends('frontend.layouts.master')

@section('title')
  @lang('Contact Us')
@endsection

@section('breadcrumb')
  <x-frontend.breadcrumb breadTitle="{{ __('Contact Us') }}" item1="{{ __('Contact') }}" />
@endsection

@section('content')
  <section class="contact-info-section section-padding">
    <div class="container a-container">
      <div class="row justify-content-center mb-5">
        <div class="col-lg-7 text-center" data-reveal="up">
          <x-frontend.section-header
            :eyebrow="__('Get In Touch')"
            :title="__('We Are Here to Help Plan Your Stay')"
            :subtitle="__('Reach out to our concierge team for reservations, private villa inquiries, or bespoke resort experiences.')"
            class="mb-0"
          />
        </div>
      </div>

      <div class="row g-4 justify-content-center">
        <div class="col-lg-4 col-md-6" data-reveal="up" data-reveal-delay="80">
          <div class="contact-card h-100">
            <div class="contact-card-icon" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                <circle cx="12" cy="10" r="3" />
              </svg>
            </div>
            <h4>@lang('Resort Address')</h4>
            <p>{{ __($general->company_address ?? 'Dhaka, Bangladesh') }}</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-reveal="up" data-reveal-delay="160">
          <div class="contact-card h-100">
            <div class="contact-card-icon" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="20" height="16" x="2" y="4" rx="2" />
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
              </svg>
            </div>
            <h4>@lang('Email Concierge')</h4>
            <p>
              @if (!empty($general->support_email))
                <a href="mailto:{{ $general->support_email }}">{{ $general->support_email }}</a>
              @else
                support@example.com
              @endif
            </p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-reveal="up" data-reveal-delay="240">
          <div class="contact-card h-100">
            <div class="contact-card-icon" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
              </svg>
            </div>
            <h4>@lang('Direct Phone')</h4>
            <p>
              @if (!empty($general->support_contact))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $general->support_contact) }}">{{ $general->support_contact }}</a>
              @else
                +0123456789
              @endif
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-form-section section-bg section-padding">
    <div class="container a-container">
      <div class="row justify-content-center">
        <div class="col-lg-10" data-reveal="up">
          <div class="contact-form-card">
            <x-frontend.section-header
              :eyebrow="__('Direct Inquiry')"
              :title="__('Send Us a Message')"
              :subtitle="__('Fill out the form below and our hospitality team will reply promptly.')"
              headingTag="h2"
              class="mb-4"
            />

            <form action="{{ route('contact.email') }}" method="POST">
              @csrf
              <div class="row g-3 g-md-4">
                <div class="col-md-4">
                  <div class="input-wrap">
                    <label for="contactName">@lang('Full Name')</label>
                    <div class="input-field-icon">
                      <input type="text" id="contactName" name="name" value="{{ old('name') }}"
                        placeholder="{{ __('Enter your full name') }}" required>
                      <i class="fas fa-user"></i>
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="input-wrap">
                    <label for="contactEmail">@lang('Email Address')</label>
                    <div class="input-field-icon">
                      <input type="email" id="contactEmail" name="email" value="{{ old('email') }}"
                        placeholder="{{ __('you@example.com') }}" required>
                      <i class="fas fa-envelope"></i>
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="input-wrap">
                    <label for="contactSubject">@lang('Subject')</label>
                    <div class="input-field-icon">
                      <input type="text" id="contactSubject" name="subject" value="{{ old('subject') }}"
                        placeholder="{{ __('Reservation or inquiry topic') }}" required>
                      <i class="fas fa-tag"></i>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="input-wrap">
                    <label for="contactMessage">@lang('Message')</label>
                    <textarea id="contactMessage" name="message" rows="5"
                      placeholder="{{ __('Tell us about your preferred dates, room type, or special requests...') }}" required>{{ old('message') }}</textarea>
                  </div>
                </div>

                <div class="col-12">
                  <x-captcha :placeholder="true" />
                </div>

                <div class="col-12 text-center pt-2">
                  <button type="submit" class="btn btn-primary btn-filled px-5">
                    <span>@lang('Send Message')</span>
                    <i class="fas fa-paper-plane"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if (!empty($general->company_gmap))
    <section class="contact-map-section">
      <div class="container a-container">
        <div class="contact-map-frame" data-reveal="zoom">
          {!! $general->company_gmap !!}
        </div>
      </div>
    </section>
  @endif
@endsection
