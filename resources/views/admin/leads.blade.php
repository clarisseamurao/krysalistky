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

        h1 { color: #f8d878; }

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

        .tabs, .search-form, .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .tabs { margin: 25px 0; }
        .search-form { margin: 25px 0; }

        .tabs a {
            padding: 10px 16px;
            border: 1px solid #c9a449;
            color: #f8d878;
            text-decoration: none;
            border-radius: 999px;
        }

        .tabs a.active {
            background: #c9a449;
            color: #111;
            font-weight: bold;
        }

        .search-form input {
            width: 320px;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #333;
            background: #111;
            color: white;
        }

        .search-form button,
        .search-form a {
            padding: 12px 16px;
            background: #c9a449;
            color: #111;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .search-form a {
            background: #222;
            color: #f8d878;
            border: 1px solid #c9a449;
        }

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        table {
            min-width: 1400px;
            width: 100%;
            border-collapse: collapse;
            background: #111;
        }

        th, td {
            border-bottom: 1px solid #333;
            padding: 14px;
            white-space: nowrap;
        }

        th {
            color: #f8d878;
            background: #0d0d0d;
        }

        td:nth-child(4) {
            max-width: 250px;
            white-space: normal;
        }

        textarea {
            width: 200px;
            max-width: 200px;
            background: #111;
            color: white;
            border: 1px solid #333;
            border-radius: 6px;
        }

        button {
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .done { background: #4ade80; }
        .pending { background: #facc15; }
        .delete { background: #ef4444; color: white; }
        .contacted { background: #3b82f6; color: white; }
        .booked { background: #facc15; }
        .closed { background: #22c55e; color: white; }
        .contact-now { background: #8b5cf6; color: white; }

        .empty { margin-top: 30px; color: #aaa; }
    </style>
</head>

<body>

<h1>Krysalis Admin Dashboard</h1>

<div class="kpi-grid">
    <div class="kpi-card"><span>New</span><strong>{{ $stats['new'] }}</strong></div>
    <div class="kpi-card"><span>Contacted</span><strong>{{ $stats['contacted'] }}</strong></div>
    <div class="kpi-card"><span>Booked</span><strong>{{ $stats['booked'] }}</strong></div>
    <div class="kpi-card"><span>Closed</span><strong>{{ $stats['closed'] }}</strong></div>
</div>

<div class="tabs">
    <a href="/admin/leads" class="{{ $status==='pending'?'active':'' }}">Pending</a>
    <a href="/admin/leads/done" class="{{ $status==='done'?'active':'' }}">Done</a>
    <a href="/admin/leads/deleted" class="{{ $status==='deleted'?'active':'' }}">Deleted</a>
</div>

<form method="GET" class="search-form">
    <input name="search" value="{{ request('search') }}" placeholder="Search...">
    <button>Search</button>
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
    <th>Status</th>
    <th>Stage</th>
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
    <td><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></td>
    <td>{{ $lead->business }}</td>
    <td>{{ $lead->message }}</td>
    <td>{{ $lead->status }}</td>
    <td>{{ $lead->stage }}</td>

    <td>
        <form method="POST" action="/admin/leads/{{ $lead->id }}/notes">
            @csrf
            <textarea name="notes">{{ $lead->notes }}</textarea>
            <br>
            <button>Save</button>
        </form>
    </td>

    <td>{{ $lead->created_at }}</td>
    <td>{{ $lead->last_contacted_at ?? 'Never' }}</td>

    <td class="actions">

        <form method="POST" action="/admin/leads/{{ $lead->id }}/contacted-now">@csrf
            <button class="contact-now">Contact Now</button>
        </form>

        <form method="POST" action="/admin/leads/{{ $lead->id }}/stage/contacted">@csrf
            <button class="contacted">Contacted</button>
        </form>

        <form method="POST" action="/admin/leads/{{ $lead->id }}/stage/booked">@csrf
            <button class="booked">Booked</button>
        </form>

        <form method="POST" action="/admin/leads/{{ $lead->id }}/stage/closed">@csrf
            <button class="closed">Closed</button>
        </form>

        <form method="POST" action="/admin/leads/{{ $lead->id }}/done">@csrf
            <button class="done">Done</button>
        </form>

        <form method="POST" action="/admin/leads/{{ $lead->id }}/delete">@csrf
            <button class="delete">Delete</button>
        </form>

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