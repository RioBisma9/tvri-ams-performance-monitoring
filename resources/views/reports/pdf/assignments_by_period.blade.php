<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            color: #0054A6;
            font-size: 20px;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 14px;
        }
        
        .info-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            width: 150px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background-color: #0054A6;
            color: white;
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .badge-created { background: #e3f2fd; color: #1976d2; }
        .badge-assigned { background: #e8f5e9; color: #388e3c; }
        .badge-shooting { background: #fff3e0; color: #f57c00; }
        .badge-editing { background: #f3e5f5; color: #7b1fa2; }
        .badge-revision { background: #ffebee; color: #d32f2f; }
        .badge-ready_to_air { background: #e8f5e9; color: #388e3c; }
        .badge-on_air { background: #e3f2fd; color: #1976d2; }
        .badge-completed { background: #f5f5f5; color: #616161; }
        
        .summary {
            margin-top: 30px;
            padding: 15px;
            background: #e8f4fd;
            border-radius: 5px;
            border: 1px solid #b3d7ff;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #666;
            font-size: 11px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>TVRI KALIMANTAN SELATAN</h1>
        <div class="subtitle">{{ $title }}</div>
        <div>Periode: {{ $period }}</div>
    </div>
    
    <div class="info-box">
        <div class="info-row">
            <div class="info-label">Divisi:</div>
            <div>{{ $division }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div>{{ $status }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Total Penugasan:</div>
            <div>{{ $totalAssignments }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Di-generate pada:</div>
            <div>{{ $generated_at }}</div>
        </div>
    </div>
    
    @if($assignments->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Divisi</th>
                <th>Status</th>
                <th>Prioritas</th>
                <th>Tanggal Buat</th>
                <th>Deadline</th>
                <th>Dibuat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $assignment)
            <tr>
                <td>#{{ $assignment->id }}</td>
                <td>{{ $assignment->title }}</td>
                <td>{{ $assignment->division->name }}</td>
                <td>
                    <span class="badge badge-{{ $assignment->status }}">
                        {{ $assignment->status_text }}
                    </span>
                </td>
                <td>
                    @php
                        $priorityText = [
                            'low' => 'Rendah',
                            'medium' => 'Sedang',
                            'high' => 'Tinggi'
                        ];
                    @endphp
                    {{ $priorityText[$assignment->priority] ?? $assignment->priority }}
                </td>
                <td>{{ $assignment->created_at->format('d/m/Y') }}</td>
                <td>{{ $assignment->deadline->format('d/m/Y') }}</td>
                <td>{{ $assignment->creator->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="summary">
        <h3 style="margin-top: 0; color: #0054A6;">Ringkasan</h3>
        <div class="info-row">
            <div class="info-label">Total Penugasan:</div>
            <div>{{ $totalAssignments }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Selesai:</div>
            <div>{{ $completedCount }} ({{ $totalAssignments > 0 ? round(($completedCount/$totalAssignments)*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Terlambat:</div>
            <div>{{ $overdueCount }} ({{ $totalAssignments > 0 ? round(($overdueCount/$totalAssignments)*100, 1) : 0 }}%)</div>
        </div>
    </div>
    @else
    <div style="text-align: center; padding: 40px; color: #666;">
        <h3>Tidak ada data penugasan dalam periode yang dipilih</h3>
    </div>
    @endif
    
    <div class="footer">
        <p>TVRI Kalimantan Selatan &copy; {{ date('Y') }} - Assignment Management System</p>
        <p>Laporan di-generate otomatis oleh sistem</p>
    </div>
</body>
</html>