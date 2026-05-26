<!DOCTYPE html>
<html>
<head>
    <title>Krysalis Admin Leads</title>

    <style>
        body {
            background: #080808;
            color: white;
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        h1 {
            color: #f8d878;
            margin-bottom: 25px;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin: 25px 0;
        }

        .kpi-card {
            background: #111;
            border: 1px solid #c9a449;
            border-radius: 18px;
            padding: 22px;
        }

        .kpi-card span {
            color: #aaa;
            display: block;
            margin-bottom: 10px;
        }

        .kpi-card strong {
            color: #f8d878;
            font-size: 32px;
        }

        .stage-tabs {
            display: flex;
            gap: 12px;
            margin: 25px 0;
            flex-wrap: wrap;
        }

        .stage-tabs a {
            padding: 12px 18px;
            border-radius: 999px;
            border: 1px solid #c9a449;
            color: #f8d878;
            text-decoration: none;
            font-weight: bold;
        }

        .stage-tabs a.active {
            background: #c9a449;
            color: #111;
        }

        .search-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 30px 0;
        }

        .search-form input {
            width: 360px;
            padding: 13px;
            border-radius: 12px;
            border: 1px solid #333;
            background: #111;
            color: white;
        }

        .search-form button,
        .search-form a {
            padding: 13px 18px;
            background: #c9a449;
            color: #111;
            border: none;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .search-form a {
            background: #222;
            color: #f8d878;
            border: 1px solid #c9a449;
        }

        .table-wrapper {
    width: 100%;
    max-height: 65vh;
    overflow: auto;
    border-radius: 18px;
    border: 1px solid #222;
}

        table {
            min-width: 1500px;
            width: 100%;
            border-collapse: collapse;
            background: #111;
        }

        th, td {
            border-bottom: 1px solid #333;
            padding: 16px;
            vertical-align: middle;
            text-align: left;
            white-space: nowrap;
        }

        th {
            color: #f8d878;
            background: #0d0d0d;
            font-size: 14px;
        }

        td {
            color: #eee;
            font-size: 14px;
        }

        .message-cell {
            max-width: 260px;
            white-space: normal;
            line-height: 1.5;
        }

        .stage-pill {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 999px;
            font-weight: bold;
            border: 1px solid #c9a449;
            color: #f8d878;
            background: #181818;
        }

        .notes-form textarea {
            width: 220px;
            height: 65px;
            background: #0c0c0c;
            color: white;
            border: 1px solid #333;
            border-radius: 10px;
            padding: 8px;
            resize: vertical;
        }

        .notes-form button {
            margin-top: 6px;
            background: #f8d878;
            color: #111;
            border: none;
            padding: 7px 12px;
            border-radius: 999px;
            font-weight: bold;
            cursor: pointer;
        }

        .actions-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: nowrap;
        }

        .action-btn {
            border: none;
            padding: 9px 13px;
            border-radius: 999px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .primary {
            background: #8b5cf6;
            color: white;
        }

        .archive {
            background: #ef4444;
            color: white;
        }

        .stage-select {
            background: #0c0c0c;
            color: white;
            border: 1px solid #c9a449;
            border-radius: 999px;
            padding: 9px 12px;
            font-weight: bold;
        }

        .stage-submit {
            background: #c9a449;
            color: #111;
            border: none;
            padding: 9px 13px;
            border-radius: 999px;
            font-weight: bold;
            cursor: pointer;
        }

        .empty {
            margin-top: 30px;
            color: #aaa;
        }

        a {
            color: #f8d878;
        }

        @media(max-width: 900px) {
            body {
                padding: 24px;
            }

            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

<h1>Krysalis Admin Dashboard</h1>

<div class="kpi-grid">
    <div class="kpi-card">
        <span>New</span>
        <strong>{{ $stats['new'] }}</strong>
    </div>

    <div class="kpi-card">
        <span>Contacted</span>
        <strong>{{ $stats['contacted'] }}</strong>
    </div>

    <div class="kpi-card">
        <span>Booked</span>
        <strong>{{ $stats['booked'] }}</strong>
    </div>

    <div class="kpi-card">
        <span>Closed</span>
        <strong>{{ $stats['closed'] }}</strong>
    </div>
</div>

<div class="stage-tabs">
    <a href="/admin/leads/new" class="{{ $currentStage === 'new' ? 'active' : '' }}">New</a>
    <a href="/admin/leads/contacted" class="{{ $currentStage === 'contacted' ? 'active' : '' }}">Contacted</a>
    <a href="/admin/leads/booked" class="{{ $currentStage === 'booked' ? 'active' : '' }}">Booked</a>
    <a href="/admin/leads/closed" class="{{ $currentStage === 'closed' ? 'active' : '' }}">Closed</a>
    <a href="/admin/leads/archived" class="{{ $currentStage === 'archived' ? 'active' : '' }}">Archived</a>
</div>

<form method="GET" action="{{ url()->current() }}" class="search-form">
    <input name="search" value="{{ request('search') }}" placeholder="Search name, email, business, message, or stage...">
    <button type="submit">Search</button>
    <a href="{{ url()->current() }}">Clear</a>
</form>

@if($leads->count())


<div class="table-wrapper">
    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Business</th>
            <th>Message</th>
            <th>Stage</th>
            <th>Stage Time</th>
            <th>Time in Stage</th>
            <th>Notes</th>
            <th>Date</th>
            <th>Last Contacted</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        @foreach($leads as $lead)
            <tr>
                <td>{{ $lead->name }}</td>

                <td>
                    <a href="mailto:{{ $lead->email }}">
                        {{ $lead->email }}
                    </a>
                </td>

                <td>{{ $lead->business ?? 'N/A' }}</td>

                <td class="message-cell">
                    {{ $lead->message ?? 'N/A' }}
                </td>

                <td>
                    <span class="stage-pill">
                        {{ ucfirst($lead->stage ?? 'new') }}
                    </span>
                </td>

                <td>
                    @if($lead->stage === 'new')
                        {{ \Carbon\Carbon::parse($lead->created_at)->format('F j, Y • g:i A') }}

                    @elseif($lead->stage === 'contacted')
                        {{ $lead->contacted_at
                            ? \Carbon\Carbon::parse($lead->contacted_at)->format('F j, Y • g:i A')
                            : 'Not marked yet' }}

                    @elseif($lead->stage === 'booked')
                        {{ $lead->booked_at
                            ? \Carbon\Carbon::parse($lead->booked_at)->format('F j, Y • g:i A')
                            : 'Not marked yet' }}

                    @elseif($lead->stage === 'closed')
                        {{ $lead->closed_at
                            ? \Carbon\Carbon::parse($lead->closed_at)->format('F j, Y • g:i A')
                            : 'Not marked yet' }}
                    @else
                        N/A
                    @endif
                </td>

                <td>
                    @php
                        $now = now();

                        if ($lead->stage === 'new') {
                            $start = $lead->created_at;
                        } elseif ($lead->stage === 'contacted') {
                            $start = $lead->contacted_at ?? $lead->created_at;
                        } elseif ($lead->stage === 'booked') {
                            $start = $lead->booked_at ?? $lead->updated_at;
                        } elseif ($lead->stage === 'closed') {
                            $start = $lead->closed_at ?? $lead->updated_at;
                        } else {
                            $start = $lead->created_at;
                        }

                        $minutes = \Carbon\Carbon::parse($start)->diffInMinutes($now);
                        $hours = floor($minutes / 60);
                        $remainingMinutes = $minutes % 60;
                    @endphp

                    <span style="
                        color: {{ $hours > 24 ? '#ef4444' : ($hours > 6 ? '#facc15' : '#4ade80') }};
                        font-weight: bold;
                    ">
                        {{ $hours }}h {{ $remainingMinutes }}m
                    </span>
                </td>

                <td>
                    <form method="POST" action="/admin/leads/{{ $lead->id }}/notes" class="notes-form">
                        @csrf
                        <textarea name="notes">{{ $lead->notes ?? '' }}</textarea>
                        <br>
                        <button type="submit">Save</button>
                    </form>
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($lead->created_at)->format('F j, Y • g:i A') }}
                </td>

                <td>
                    @if($lead->last_contacted_at)
                        {{ \Carbon\Carbon::parse($lead->last_contacted_at)->format('F j, Y • g:i A') }}
                    @else
                        Never
                    @endif
                </td>

                <td>
                    <div class="actions-box">

                        @if(($lead->stage ?? 'new') === 'new')
                            <form method="POST" action="/admin/leads/{{ $lead->id }}/contacted-now">
                                @csrf
                                <button class="action-btn primary" type="submit">Contact Now</button>
                            </form>
                        @endif

                        @if($currentStage !== 'archived')
                            <form method="POST" action="/admin/leads/{{ $lead->id }}/stage/{{ $lead->stage ?? 'new' }}" class="stage-change-form">
                                @csrf

                                <select class="stage-select" onchange="this.form.action='/admin/leads/{{ $lead->id }}/stage/' + this.value">
                                    <option value="new" {{ ($lead->stage ?? 'new') === 'new' ? 'selected' : '' }}>New</option>
                                    <option value="contacted" {{ ($lead->stage ?? 'new') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="booked" {{ ($lead->stage ?? 'new') === 'booked' ? 'selected' : '' }}>Booked</option>
                                    <option value="closed" {{ ($lead->stage ?? 'new') === 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>

                                <button class="stage-submit" type="submit">Update</button>
                            </form>

                            <form method="POST" action="/admin/leads/{{ $lead->id }}/archive">
                                @csrf
                                <button class="action-btn archive" type="submit">Archive</button>
                            </form>
                        @endif

                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

@else
    <p class="empty">No leads found.</p>
@endif

</body>
</html>