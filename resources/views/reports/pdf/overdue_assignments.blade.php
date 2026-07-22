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
            background-color: #dc3545;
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
        
        .badge-overdue { background: #ffebee; color: #d32f2f; }
        .badge-created { background: #e3f2fd; color: #1976d2; }
        .badge-assigned { background: #e8f5e9; color: #388e3c; }
        .badge-shooting { background: #fff3e0; color: #f57c00; }
        .badge-editing { background: #f3e5f5; color: #7b1fa2; }
        .badge-revision { background: #ffebee; color: #d32f2f; }
        .badge-ready_to_air { background: #e8f5e9; color: #388e3c; }
        
        .days-late {
            font-weight: bold;
            color: #dc3545;
        }
        
        .priority-high {
            font-weight: bold;
            color: #dc3545;
        }
        
        .summary {
            margin-top: 30px;
            padding: 15px;
            background: #ffe6e6;
            border-radius: 5px;
            border: 1px solid #ff9999;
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
            <div class="info-label">Total Tugas Terlambat:</div>
            <div class="days-late">{{ $totalOverdue }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Periode Monitor:</div>
            <div>{{ $period }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Di-generate pada:</div>
            <div>{{ $generated_at }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div style="color: #dc3545; font-weight: bold;">PERLU TINDAKAN SEGERA</div>
        </div>
    </div>
    
    @if($assignments->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Tugas</th>
                <th>Divisi</th>
                <th>Status</th>
                <th>Prioritas</th>
                <th>Deadline</th>
                <th>Keterlambatan</th>
                <th>Dibuat Oleh</th>
                <th>Anggota</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $assignment)
            @php
                $daysLate = now()->diffInDays($assignment->deadline);
                $isHighPriority = $assignment->priority === 'high';
            @endphp
            <tr>
                <td>#{{ $assignment->id }}</td>
                <td>
                    <strong>{{ $assignment->title }}</strong>
                    @if($isHighPriority)
                    <span class="priority-high"> (PRIORITAS TINGGI)</span>
                    @endif
                </td>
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
                    <span class="{{ $isHighPriority ? 'priority-high' : '' }}">
                        {{ $priorityText[$assignment->priority] ?? $assignment->priority }}
                    </span>
                </td>
                <td>{{ $assignment->deadline->format('d/m/Y') }}</td>
                <td class="days-late">{{ $daysLate }} hari</td>
                <td>{{ $assignment->creator->name }}</td>
                <td>
                    @php
                        $members = $assignment->members->pluck('user.name')->toArray();
                    @endphp
                    {{ implode(', ', array_slice($members, 0, 3)) }}
                    @if(count($members) > 3)
                    ... +{{ count($members) - 3 }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="summary">
        <h3 style="margin-top: 0; color: #dc3545;">Analisis Keterlambatan</h3>
        @php
            $highPriorityCount = $assignments->where('priority', 'high')->count();
            $mediumPriorityCount = $assignments->where('priority', 'medium')->count();
            $lowPriorityCount = $assignments->where('priority', 'low')->count();
            
            $avgDaysLate = $assignments->count() > 0 ? 
                round($assignments->sum(function($a) {
                    return now()->diffInDays($a->deadline);
                }) / $assignments->count(), 1) : 0;
            
            $maxDaysLate = $assignments->max(function($a) {
                return now()->diffInDays($a->deadline);
            }) ?? 0;
        @endphp
        
        <div class="info-row">
            <div class="info-label">Rata-rata Keterlambatan:</div>
            <div class="days-late">{{ $avgDaysLate }} hari</div>
        </div>
        <div class="info-row">
            <div class="info-label">Keterlambatan Terlama:</div>
            <div class="days-late">{{ $maxDaysLate }} hari</div>
        </div>
        <div class="info-row">
            <div class="info-label">Prioritas Tinggi:</div>
            <div>{{ $highPriorityCount }} ({{ $assignments->count() > 0 ? round(($highPriorityCount/$assignments->count())*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Prioritas Sedang:</div>
            <div>{{ $mediumPriorityCount }} ({{ $assignments->count() > 0 ? round(($mediumPriorityCount/$assignments->count())*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Prioritas Rendah:</div>
            <div>{{ $lowPriorityCount }} ({{ $assignments->count() > 0 ? round(($lowPriorityCount/$assignments->count())*100, 1) : 0 }}%)</div>
        </div>
    </div>
    @else
    <div style="text-align: center; padding: 40px; color: #28a745;">
        <h3>Tidak ada tugas yang terlambat dalam periode ini</h3>
        <p>Selamat! Semua tugas berjalan sesuai jadwal.</p>
    </div>
    @endif
    
    <div class="footer">
        <p>TVRI Kalimantan Selatan &copy; {{ date('Y') }} - Assignment Management System</p>
        <p>Laporan di-generate otomatis oleh sistem</p>
    </div>
</body>
</html>