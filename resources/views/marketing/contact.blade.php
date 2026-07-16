@extends('marketing.layout')

@section('title', 'Contact')
@section('description', 'Get in touch about a trial, a plan, or anything else.')

@section('content')

    <section style="padding-top: 64px;">
        <div class="container" style="max-width: 640px;">
            <p class="eyebrow">Contact</p>
            <h1 style="font-size: clamp(2rem, 4vw, 2.6rem);">Tell us what you're building.</h1>
            <p class="lede" style="max-width: none;">We usually reply within a business day.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('marketing.contact.submit') }}" class="card">
                @csrf
                <div class="form-grid">
                    <div>
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="full">
                        <label for="company">Company (optional)</label>
                        <input type="text" id="company" name="company" value="{{ old('company', request('plan')) }}">
                    </div>
                    <div class="full">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                    </div>
                    <div class="full">
                        <button type="submit" class="btn btn-primary btn-block">Send message</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection
