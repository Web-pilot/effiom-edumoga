@extends('layouts.public')

@section('content')

<section class="contact-hero">
    <span class="section-subtitle">GET IN TOUCH</span>
    <h1>Contact Effiom Edumoga</h1>
    <p>
        Have a question, suggestion or important information to share?
        Send us a message.
    </p>
</section>

<section class="contact-section section-padding">

    <div class="contact-info">
        <span class="section-subtitle">WE WOULD LOVE TO HEAR FROM YOU</span>

        <h2>Let's Connect</h2>

        <p>
            Use the form to contact the administrators of the
            Effiom Edumoga community website.
        </p>

        <div class="contact-info-item">
            <i class="fas fa-users"></i>
            <div>
                <h3>Community</h3>
                <p>Effiom Edumoga</p>
            </div>
        </div>

        <div class="contact-info-item">
            <i class="fas fa-envelope"></i>
            <div>
                <h3>Enquiries</h3>
                <p>Send us a message using the contact form.</p>
            </div>
        </div>
    </div>

    <div class="contact-form-container">

        <h2>Send Us a Message</h2>

        @if (session('success'))
            <div class="contact-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="contact-error">
                Please correct the errors below.
            </div>
        @endif

        <form action="{{ route('public.contact.store') }}" method="POST">
            @csrf

            <div class="contact-form-group">
                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                >
                @error('name')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="contact-form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="contact-form-group">
                <label for="subject">Subject</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    value="{{ old('subject') }}"
                    required
                >
                @error('subject')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="contact-form-group">
                <label for="message">Your Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="6"
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="public-button">
                <i class="fas fa-paper-plane"></i>
                Send Message
            </button>
        </form>

    </div>

</section>

@endsection