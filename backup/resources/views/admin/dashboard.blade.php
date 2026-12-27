
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VioraCare Admin Dashboard</title>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5faf7;
            color: #183b37;
            margin: 0;
            padding: 25px;
        }

        .wrap {
            max-width: 1200px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn, button {
            background: #08776b;
            color: white;
            border: 0;
            border-radius: 8px;
            padding: 11px 15px;
            cursor: pointer;
            text-decoration: none;
        }

        .card {
            background: white;
            border: 1px solid #e1ebe5;
            border-radius: 14px;
            padding: 20px;
            margin: 20px 0;
            overflow-x: auto;
        }

        .stats {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .stat {
            background: #e2f4e9;
            padding: 22px;
            border-radius: 12px;
            min-width: 190px;
            flex: 1;
        }

        .stat h2 {
            font-size: 30px;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e8eee9;
            font-size: 14px;
        }

        input, select {
            padding: 10px;
            border: 1px solid #dce8df;
            border-radius: 7px;
            margin: 5px;
        }

        .inline { display: inline-flex; gap: 5px; }

        .success { color: #087b56; }
        .error { color: #b42318; }

        @media(max-width:600px) {
            body { padding: 12px; }
            .top h1 { font-size: 23px; }
            .card { padding: 12px; }
        }
    </style>
</head>

<body>

<div class="wrap">

    <div class="top">
        <h1>VioraCare Admin Dashboard</h1>

        <div>
            <a class="btn" href="{{ route('home') }}">
                View Website
            </a>

            <form class="inline" method="POST"
                  action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    @if(session('admin_success'))
        <p class="success">{{ session('admin_success') }}</p>
    @endif

    @if($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <div class="stats">

        <div class="stat">
            <p>Total Appointments</p>
            <h2>{{ $appointmentCount }}</h2>
        </div>

        <div class="stat">
            <p>Open Helpdesk Requests</p>
            <h2>{{ $openRequests }}</h2>
        </div>

    </div>

    <!-- Appointments -->

    <div class="card">
        <h2>Recent Appointments</h2>

        <table>
            <thead>
                <tr>
                    <th>Name / Phone</th>
                    <th>Date</th>
                    <th>Visit</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>

            <tbody>
                @forelse($appointments as $a)
                    <tr>
                        <td>
                            {{ $a->name }}<br>
                            {{ $a->phone }}
                        </td>

                        <td>
                            {{ $a->preferred_date ? $a->preferred_date->format('d M Y') : 'Not specified' }}
                        </td>

                        <td>{{ $a->visit_type }}</td>
                        <td>{{ $a->status }}</td>

                        <td>
                            <form class="inline" method="POST"
                                  action="{{ route('admin.appointments.status', $a) }}">
                                @csrf
                                @method('PATCH')

                                <select name="status">
                                    <option value="pending" {{ $a->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $a->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ $a->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $a->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>

                                <button type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No appointments yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Helpdesk -->

    <div class="card">
        <h2>Patient Helpdesk</h2>

        <table>
            <thead>
                <tr>
                    <th>Name / Contact</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>

            <tbody>
                @forelse($requests as $q)
                    <tr>
                        <td>
                            {{ $q->name }}<br>
                            {{ $q->contact }}
                        </td>

                        <td>{{ $q->request_type }}</td>
                        <td>{{ $q->description }}</td>
                        <td>{{ $q->status }}</td>

                        <td>
                            <form class="inline" method="POST"
                                  action="{{ route('admin.helpdesk.status', $q) }}">
                                @csrf
                                @method('PATCH')

                                <select name="status">
                                    <option value="open" {{ $q->status == 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="in_progress" {{ $q->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="resolved" {{ $q->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                </select>

                                <button type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No helpdesk requests yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Clinic Fees -->

    <div class="card">
        <h2>Manage Clinic Fees</h2>

        <form method="POST" action="{{ route('admin.fees.store') }}">
            @csrf

            <input name="service_name"
                   placeholder="Service name" required>

            <select name="category">
                <option value="Consultation">Consultation</option>
                <option value="Procedure">Procedure</option>
                <option value="Diagnostic">Diagnostic</option>
                <option value="Imaging">Imaging</option>
            </select>

            <input type="number" step="0.01" min="0"
                   name="price" placeholder="Price ₹" required>

            <button type="submit">Add Fee</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($fees as $fee)
                    <tr>
                        <td>{{ $fee->service_name }}</td>
                        <td>{{ $fee->category }}</td>
                        <td>₹{{ number_format($fee->price, 2) }}</td>

                        <td>
                            <form method="POST"
                                  action="{{ route('admin.fees.delete', $fee) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No fees added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
