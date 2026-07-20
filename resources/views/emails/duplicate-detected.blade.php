@extends('emails.layout')

@section('content')

<span class="badge badge-warning">⚠ Duplicate Detected</span>

<h2>AI Duplicate Alert</h2>

<p>
    The Rice Program MIS AI system has flagged a possible
    duplicate farmer record. Please review and take action.
</p>

<div class="info-box">
    <table>
        <tr>
            <td>Farmer Name</td>
            <td><strong>{{ $farmer->full_name }}</strong></td>
        </tr>
        <tr>
            <td>RSBSA Number</td>
            <td>{{ $farmer->rsbsa_number ?? 'Not provided' }}</td>
        </tr>
        <tr>
            <td>Barangay</td>
            <td>{{ $farmer->barangay->name ?? '—' }}</td>
        </tr>
        <tr>
            <td>AI Confidence</td>
            <td>
                <strong style="text-transform: uppercase">
                    {{ $confidence }}
                </strong>
            </td>
        </tr>
        <tr>
            <td>AI Reason</td>
            <td>{{ $reason }}</td>
        </tr>
        <tr>
            <td>Detected At</td>
            <td>{{ now()->format('M d, Y h:i A') }}</td>
        </tr>
    </table>
</div>

<p>
    Please log in to the system to review and resolve
    this flagged record.
</p>

<a href="{{ route('ai-duplicates.index') }}" class="btn">
    View AI Duplicates →
</a>

@endsection