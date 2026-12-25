<?php

use App\Http\Controllers\Gateway\Paypal\ProcessController as PaypalProcess;
use App\Http\Controllers\Gateway\PaypalSdk\ProcessController as PaypalSdkProcess;
use App\Http\Controllers\Gateway\Stripe\ProcessController as StripeProcess;
use App\Http\Controllers\Gateway\StripeJs\ProcessController as StripeJsProcess;
use App\Http\Controllers\Gateway\StripeV3\ProcessController as StripeV3Process;
use Illuminate\Support\Facades\Route;

Route::post('paypal', [PaypalProcess::class, 'ipn'])->name('Paypal');
Route::get('paypal-sdk', [PaypalSdkProcess::class, 'ipn'])->name('PaypalSdk');
Route::match(['get', 'post'], 'stripe', [StripeProcess::class, 'ipn'])->name('Stripe');
Route::match(['get', 'post'], 'stripe-js', [StripeJsProcess::class, 'ipn'])->name('StripeJs');
Route::match(['get', 'post'], 'stripe-v3', [StripeV3Process::class, 'ipn'])->name('StripeV3');
