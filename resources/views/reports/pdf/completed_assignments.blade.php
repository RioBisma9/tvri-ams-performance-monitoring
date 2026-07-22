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
            background-color: #28a745;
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
        
        .badge-completed { background: #e8f5e9; color: #388e3c; }
        
        .days-duration {
            font-weight: bold;
            color: #28a745;
        }
        
        .summary {
            margin-top: 30px;
            padding: 15px;
            background: #e8f5e9;
            border-radius: 5px;
            border: 1px solid #a3d9a5;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #666;
            font-size: 11px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .timeline {
            margin: 10px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>TVRI KALIMANTAN SELATAN</h1>
        <div class="subtitle">{{ $title }}</div>
        <div>Periode: {{ $period }}</div>
        <div>Divisi: {{ $division }}</div>
    </div>
    
    <div class="info-box">
        <div class="info-row">
            <div class="info-label">Total Tugas Selesai:</div>
            <div class="days-duration">{{ $totalCompleted }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Periode:</div>
            <div>{{ $period }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Rata-rata Durasi:</div>
            <div class="days-duration">{{ $averageDays }} hari</div>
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
                <th>Judul Tugas</th>
                <th>Divisi</th>
                <th>Prioritas</th>
                <th>Tanggal Buat</th>
                <th>Tanggal Selesai</th>
                <th>Durasi</th>
                <th>Dibuat Oleh</th>
                <th>Anggota</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $assignment)
            @php
                $duration = $assignment->created_at->diffInDays($assignment->updated_at);
                $isFast = $duration <= 3;
                $isMedium = $duration > 3 && $duration <= 7;
                $isSlow = $duration > 7;
            @endphp
            <tr>
                <td>#{{ $assignment->id }}</td>
                <td>
                    <strong>{{ $assignment->title }}</strong>
                </td>
                <td>{{ $assignment->division->name }}</td>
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
                <td>{{ $assignment->updated_at->format('d/m/Y') }}</td>
                <td class="days-duration">
                    {{ $duration }} hari
                    @if($isFast)
                    <span style="color: #28a745;"> (Cepat)</span>
                    @elseif($isMedium)
                    <span style="color: #ffc107;"> (Sedang)</span>
                    @else
                    <span style="color: #dc3545;"> (Lambat)</span>
                    @endif
                </td>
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
        <h3 style="margin-top: 0; color: #28a745;">Analisis Penyelesaian Tugas</h3>
        @php
            $fastCount = $assignments->filter(function($a) {
                return $a->created_at->diffInDays($a->updated_at) <= 3;
            })->count();
            
            $mediumCount = $assignments->filter(function($a) {
                $duration = $a->created_at->diffInDays($a->updated_at);
                return $duration > 3 && $duration <= 7;
            })->count();
            
            $slowCount = $assignments->filter(function($a) {
                return $a->created_at->diffInDays($a->updated_at) > 7;
            })->count();
            
            $highPriorityCount = $assignments->where('priority', 'high')->count();
            $mediumPriorityCount = $assignments->where('priority', 'medium')->count();
            $lowPriorityCount = $assignments->where('priority', 'low')->count();
            
            $totalDuration = $assignments->sum(function($a) {
                return $a->created_at->diffInDays($a->updated_at);
            });
        @endphp
        
        <div class="info-row">
            <div class="info-label">Total Durasi:</div>
            <div>{{ $totalDuration }} hari</div>
        </div>
        <div class="info-row">
            <div class="info-label">Rata-rata Durasi:</div>
            <div>{{ $averageDays }} hari</div>
        </div>
        <div class="info-row">
            <div class="info-label">Penyelesaian Cepat (≤3 hari):</div>
            <div>{{ $fastCount }} ({{ $assignments->count() > 0 ? round(($fastCount/$assignments->count())*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Penyelesaian Sedang (4-7 hari):</div>
            <div>{{ $mediumCount }} ({{ $assignments->count() > 0 ? round(($mediumCount/$assignments->count())*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Penyelesaian Lambat (>7 hari):</div>
            <div>{{ $slowCount }} ({{ $assignments->count() > 0 ? round(($slowCount/$assignments->count())*100, 1) : 0 }}%)</div>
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
    <div style="text-align: center; padding: 40px; color: #666;">
        <h3>Tidak ada tugas yang diselesaikan dalam periode ini</h3>
    </div>
    @endif
    
    <div class="footer">
        <p>TVRI Kalimantan Selatan &copy; {{ date('Y') }} - Assignment Management System</p>
        <p>Laporan di-generate otomatis oleh sistem</p>
    </div>
</body>
</html>