@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Message Details</h1>
        <p>View the message submitted by {{ $contactMessage->name }}.</p>
    </div>

    <a href="{{ route('admin.contact-messages.index') }}"
       class="btn btn-info">
        Back to Messages
    </a>
</div>

<div class="content-card">

    <div class="profile-grid">

        <div>
            <strong>Sender Name</strong>
            <p>{{ $contactMessage->name }}</p>
        </div>

        <div>
            <strong>Email Address</strong>
            <p>
                <a href="mailto:{{ $contactMessage->email }}">
                    {{ $contactMessage->email }}
                </a>
            </p>
        </div>

        <div>
            <strong>Subject</strong>
            <p>{{ $contactMessage->subject }}</p>
        </div>

        <div>
            <strong>Date Received</strong>
            <p>{{ $contactMessage->created_at->format('d M Y, h:i A') }}</p>
        </div>

    </div>

    <hr>

    <h3>Message</h3>

    <p class="contact-message-content">
        {{ $contactMessage->message }}
    </p>

    <div class="form-actions">
        <a href="mailto:{{ $contactMessage->email }}?subject={{ urlencode('Re: ' . $contactMessage->subject) }}"
           class="btn btn-info">
            Reply by Email
        </a>

        <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this message?')">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                Delete Message
            </button>
        </form>
    </div>

</div>

@endsection