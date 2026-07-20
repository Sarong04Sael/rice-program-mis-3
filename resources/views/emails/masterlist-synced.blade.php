@extends('emails.layout')

@section('content')

<span class="badge badge-success">✓ Sync Complete</span>

<h2>Master List Synced Successfully</h2>

<p>
    A master list CSV file has been uploaded and synced
    into the Rice Program MIS database.
</p>

<div class="info-box">
    <table>
        <tr>
            <td>File Name</td>
            <td><strong>{{ $masterList->file_name }}</strong></td>
        </tr>
        <tr>
            <td>Agency</td>
            <td>
                {{ $masterList->agency->abbreviation ?? '—' }}
                — {{ $masterList->agency->name ?? '' }}
            </td>
        </tr>
        <tr>
            <td>Total Records</td>
            <td>{{ number_format($synced + $duplicates) }}</td>
        </tr>
        <tr>
            <td>Synced (Clean)</td>
            <td>
                <span style="color: #15803d; font-weight: bold">
                    {{ number_format($synced) }}
                </span>
            </td>
        </tr>
        <tr>
            <td>Duplicates Flagged</td>
            <td>
                <span style="color: #a16207; font-weight: bold">
                    {{ number_format($duplicates) }}
                </span>
            </td>
        </tr>
        <tr>
            <td>Uploaded By</td>
            <td>{{ $masterList->uploader->name ?? '—' }}</td>
        </tr>
        <tr>
            <td>Synced At</td>
            <td>{{ now()->format('M d, Y h:i A') }}</td>
        </tr>
    </table>
</div>

@if($duplicates > 0)
<p style="color: #a16207">
    ⚠ <strong>{{ number_format($duplicates) }}</strong>
    duplicate records were detected and flagged.
    Please review them in the AI Duplicates module.
</p>
@endif

<a href="{{ route('master-lists.show', $masterList) }}"
   class="btn">
    View Master List Details →
</a>

@endsection