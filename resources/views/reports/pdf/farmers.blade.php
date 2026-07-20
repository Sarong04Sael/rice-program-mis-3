<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1f2937;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #15803d;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 16px;
            color: #14532d;
            margin: 0;
        }
        .header p {
            font-size: 10px;
            color: #6b7280;
            margin: 2px 0;
        }
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .summary-box {
            display: table-cell;
            text-align: center;
            padding: 8px;
            border: 1px solid #e5e7eb;
        }
        .summary-box .num {
            font-size: 16px;
            font-weight: bold;
            color: #15803d;
        }
        .summary-box .label {
            font-size: 9px;
            color: #6b7280;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data th {
            background-color: #14532d;
            color: white;
            padding: 6px 8px;
            text-align: left;
            font-size: 10px;
        }
        table.data td {
            padding: 6px 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
        }
        table.data tr:nth-child(even) {
            background-color: #f0fdf4;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 9px;
        }
        .badge-dup { background-color: #fef9c3; color: #a16207; }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <h1>🌾 RICE PROGRAM FARMER RECORDS REPORT</h1>
        <p>Department of Agriculture — Carmen, Bohol</p>
        <p>Generated on {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    {{-- Summary --}}
    <div class="summary">
        <div class="summary-box">
            <div class="num">{{ $summary['total'] }}</div>
            <div class="label">TOTAL FARMERS</div>
        </div>
        <div class="summary-box">
            <div class="num">{{ $summary['male'] }}</div>
            <div class="label">MALE</div>
        </div>
        <div class="summary-box">
            <div class="num">{{ $summary['female'] }}</div>
            <div class="label">FEMALE</div>
        </div>
        <div class="summary-box">
            <div class="num">{{ $summary['duplicates'] }}</div>
            <div class="label">DUPLICATES</div>
        </div>
        <div class="summary-box">
            <div class="num">
                {{ number_format($summary['total_farm_area'], 2) }}
            </div>
            <div class="label">TOTAL HECTARES</div>
        </div>
    </div>

    {{-- Data Table --}}
    <table class="data">
        <thead>
            <tr>
                <th>#</th>
                <th>RSBSA No.</th>
                <th>Full Name</th>
                <th>Sex</th>
                <th>Barangay</th>
                <th>Contact</th>
                <th>Farm Area (ha)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($farmers as $farmer)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $farmer->rsbsa_number ?? '—' }}</td>
                <td>{{ $farmer->full_name }}</td>
                <td>{{ $farmer->sex }}</td>
                <td>{{ $farmer->barangay->name ?? '—' }}</td>
                <td>{{ $farmer->contact_number ?? '—' }}</td>
                <td>
                    {{ $farmer->farm_area
                        ? number_format($farmer->farm_area, 2)
                        : '—' }}
                </td>
                <td>
                    @if($farmer->is_duplicate)
                        <span class="badge badge-dup">Duplicate</span>
                    @else
                        Clean
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Rice Program Management Information System — DA Carmen, Bohol<br>
        This is a system-generated report.
    </div>

</body>
</html>