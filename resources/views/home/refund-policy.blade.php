@extends('home.layouts.app')

@section('title', $businessProfile->name . ' - Refund Policy')

@section('content')
<div style="padding-top: 80px;">
    <div class="container py-5" style="max-width: 820px;">

        <h1 class="fw-bold mb-1">Refund Policy</h1>
        <p class="text-muted mb-5">Last updated: {{ now()->format('F j, Y') }}</p>

        {{-- 1 --}}
        <h5 class="fw-bold mt-5 mb-3">1. Overview</h5>
        <p>
            This policy covers memberships, walk-in passes, personal training (PT) and products bought on-site at
            <strong>{{ $businessProfile->name }}</strong>, whether paid online through PayMongo (e.g. QR Ph and
            e-wallets) or at the gym.
        </p>

        {{-- 2 --}}
        <h5 class="fw-bold mt-5 mb-3">2. Eligible for a Refund</h5>
        <ul class="mb-3">
            <li class="mb-2">A membership that was paid for but not yet activated or used.</li>
            <li class="mb-2">Duplicate payments, or charges where no service was delivered (e.g. you were charged but the membership was never activated).</li>
        </ul>

        {{-- 3 --}}
        <h5 class="fw-bold mt-5 mb-3">3. Not Eligible for a Refund</h5>
        <ul class="mb-3">
            <li class="mb-2">Memberships that have been activated or partially used.</li>
            <li class="mb-2">Walk-in or daily passes once entry was granted.</li>
            <li class="mb-2">PT packages and sessions.</li>
            <li class="mb-2">Products once opened or consumed.</li>
            <li class="mb-2">Fees charged by your bank or e-wallet provider.</li>
        </ul>

        {{-- 4 --}}
        <h5 class="fw-bold mt-5 mb-3">4. How to Request a Refund</h5>
        <p>
            Refund requests must be made within <strong>7 days</strong> of the payment date. You can send a message
            through the <a href="/#contact" class="text-danger fw-semibold">Contact section</a> on our home page,
            email us at <a href="mailto:hello@jprimefitness.ph" class="text-danger fw-semibold">hello@jprimefitness.ph</a>,
            or ask in person at the front desk. Please include:
        </p>
        <ul class="mb-3">
            <li class="mb-2">Your full name.</li>
            <li class="mb-2">Your registered email or mobile number.</li>
            <li class="mb-2">The official receipt number or PayMongo payment reference.</li>
            <li class="mb-2">The payment date and amount.</li>
            <li class="mb-2">The reason for the request.</li>
        </ul>

        {{-- 5 --}}
        <h5 class="fw-bold mt-5 mb-3">5. Processing</h5>
        <p>
            We review requests within 3 business days and reply by email. Approved refunds for online payments go
            back to the original payment method through PayMongo within 5-10 business days (bank or e-wallet posting
            times may vary). Approved cash payments are refunded in cash at the front desk. The related membership is
            cancelled once the refund is processed.
        </p>

        {{-- 6 --}}
        <h5 class="fw-bold mt-5 mb-3">6. Proof of Purchase and Service Delivery</h5>
        <p>
            After payment, you receive a receipt (printed or digital at the gym, or an on-screen payment
            confirmation for online and kiosk payments), a registration-received email, and a membership-activated
            email containing your personal membership QR code.
        </p>
        <p>
            Every visit is recorded in our attendance system when you check in with your QR code or at the front
            desk. These records confirm that the service was delivered and are used when we review refund requests.
        </p>

        {{-- Contact --}}
        <div class="card border-0 bg-light mt-5 p-4">
            <h6 class="fw-bold mb-2">Questions?</h6>
            <p class="mb-0 text-muted small">
                If you have any questions about this policy, please visit us at the front desk or send us a message
                through the <a href="/#contact" class="text-danger fw-semibold">Contact section</a> on our home page.
            </p>
        </div>

        <div class="mt-5 pt-3 border-top">
            <a href="/" class="btn btn-outline-secondary rounded-1 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Back to Home
            </a>
        </div>

    </div>
</div>
@endsection
