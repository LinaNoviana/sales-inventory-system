<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Log Report</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 13px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #000;
        }
        .filter-info {
            text-align: center;
            margin-bottom: 20px;
            font-size: 12px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #444;
        }
        .text-start {
            text-align: left;
        }
        .action-created { color: #198754; font-weight: bold; }
        .action-updated { color: #0d6efd; font-weight: bold; }
        .action-deleted { color: #dc3545; font-weight: bold; }
        .action-default { color: #6c757d; font-weight: bold; }
        
        @page {
            margin: 40px 25px 50px 25px;
        }
        footer {
            position: fixed; 
            bottom: -30px; 
            left: 0px; 
            right: 0px;
            height: 20px; 
            text-align: right;
            font-size: 9px;
            color: #555;
        }
        .pagenum:before {
            content: "Page " counter(page) " / " counter(pages);
        }
    </style>
</head>
<body>

    <footer>
        <span class="pagenum"></span>
    </footer>

    <h2>Activity Log Report</h2>
    
    @php
        $monthName = request('month') && request('month') !== 'all' ? date('F', mktime(0, 0, 0, request('month'), 1)) : 'All Months';
        $yearName = request('year') && request('year') !== 'all' ? request('year') : 'All Years';
        $typeName = request('type') && request('type') !== 'all' ? request('type') : 'All Activities';
    @endphp

    <div class="filter-info">
        Period: {{ $monthName }} {{ $yearName }} | Filter: {{ $typeName }}<br>
        Generated on: {{ now()->format('d M Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">ID</th>
                <th width="18%">Date & Time</th>
                <th width="17%">ID Target</th>
                <th width="10%">Module</th>
                <th width="15%">Action</th>
                <th width="30%">Description</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->record_id }}</td>
                    <td>
                        {{ $log->logs_created_at->format('d M Y') }}<br>
                        <span style="color: #888; font-size: 11px;">{{ $log->logs_created_at->format('H:i:s') }}</span>
                    </td>

                    <td>{{ $log->custom_id }}</td>
                    <td>
                        @if($log->logs_model_type === 'Employee' && str_contains(strtolower($log->logs_description), 'business user'))
                            CUSTOMER
                        @else
                            {{ $log->logs_model_type }}
                        @endif
                    </td>
                    <td>
                        @php
                            $class = 'action-default';
                            if ($log->logs_action_type === 'created') $class = 'action-created';
                            elseif ($log->logs_action_type === 'updated') $class = 'action-updated';
                            elseif ($log->logs_action_type === 'deleted') $class = 'action-deleted';
                        @endphp
                        <span class="{{ $class }}">{{ ucfirst($log->logs_action_type) }}</span>
                    </td>
                    <td class="text-start" style="font-size: 11px;">
                        {{ $log->logs_description }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">No activity logs found for the selected period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
