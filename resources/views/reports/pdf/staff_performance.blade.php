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
        
        .badge-excellent { background: #e8f5e9; color: #388e3c; }
        .badge-good { background: #fff3e0; color: #f57c00; }
        .badge-average { background: #e3f2fd; color: #1976d2; }
        .badge-poor { background: #ffebee; color: #d32f2f; }
        
        .progress-bar {
            height: 20px;
            background-color: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin: 5px 0;
        }
        
        .progress-fill {
            height: 100%;
            background-color: #28a745;
            text-align: center;
            line-height: 20px;
            color: white;
            font-size: 11px;
            font-weight: bold;
        }
        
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
        
        .rating {
            font-weight: bold;
            font-size: 14px;
        }
        
        .rating.excellent { color: #388e3c; }
        .rating.good { color: #f57c00; }
        .rating.average { color: #1976d2; }
        .rating.poor { color: #d32f2f; }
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
            <div class="info-label">Periode Evaluasi:</div>
            <div>{{ $period }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jumlah Staff:</div>
            <div>{{ $staffs->count() }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Di-generate pada:</div>
            <div>{{ $generated_at }}</div>
        </div>
    </div>
    
    @if($staffs->count() > 0)
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Staff</th>
                <th>Divisi</th>
                <th>Total Tugas</th>
                <th>Tugas Selesai</th>
                <th>Tingkat Penyelesaian</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffs as $index => $staff)
            @php
                $performance = $staff->performance_data;
                $completionRate = $performance['completion_rate'];
                
                // Tentukan rating
                if ($completionRate >= 90) {
                    $rating = 'excellent';
                    $ratingText = 'Sangat Baik';
                } elseif ($completionRate >= 75) {
                    $rating = 'good';
                    $ratingText = 'Baik';
                } elseif ($completionRate >= 60) {
                    $rating = 'average';
                    $ratingText = 'Cukup';
                } else {
                    $rating = 'poor';
                    $ratingText = 'Perlu Perbaikan';
                }
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $staff->name }}</strong><br>
                    <small>{{ $staff->email }}</small>
                </td>
                <td>{{ $staff->division ? $staff->division->name : 'Tidak ada divisi' }}</td>
                <td>{{ $performance['total_assignments'] }}</td>
                <td>{{ $performance['completed_assignments'] }}</td>
                <td>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $completionRate }}%;">
                            {{ $completionRate }}%
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge badge-{{ $rating }}">
                        {{ $ratingText }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="summary">
        <h3 style="margin-top: 0; color: #0054A6;">Statistik Kinerja Staff</h3>
        @php
            $totalAssignments = $staffs->sum(function($staff) {
                return $staff->performance_data['total_assignments'];
            });
            $totalCompleted = $staffs->sum(function($staff) {
                return $staff->performance_data['completed_assignments'];
            });
            $averageRate = $staffs->count() > 0 ? $staffs->avg(function($staff) {
                return $staff->performance_data['completion_rate'];
            }) : 0;
            
            $excellentCount = $staffs->filter(function($staff) {
                return $staff->performance_data['completion_rate'] >= 90;
            })->count();
            
            $goodCount = $staffs->filter(function($staff) {
                $rate = $staff->performance_data['completion_rate'];
                return $rate >= 75 && $rate < 90;
            })->count();
            
            $averageCount = $staffs->filter(function($staff) {
                $rate = $staff->performance_data['completion_rate'];
                return $rate >= 60 && $rate < 75;
            })->count();
            
            $poorCount = $staffs->filter(function($staff) {
                return $staff->performance_data['completion_rate'] < 60;
            })->count();
        @endphp
        
        <div class="info-row">
            <div class="info-label">Total Tugas:</div>
            <div>{{ $totalAssignments }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Total Tugas Selesai:</div>
            <div>{{ $totalCompleted }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Rata-rata Penyelesaian:</div>
            <div>{{ round($averageRate, 1) }}%</div>
        </div>
        <div class="info-row">
            <div class="info-label">Staff Sangat Baik:</div>
            <div>{{ $excellentCount }} ({{ $staffs->count() > 0 ? round(($excellentCount/$staffs->count())*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Staff Baik:</div>
            <div>{{ $goodCount }} ({{ $staffs->count() > 0 ? round(($goodCount/$staffs->count())*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Staff Cukup:</div>
            <div>{{ $averageCount }} ({{ $staffs->count() > 0 ? round(($averageCount/$staffs->count())*100, 1) : 0 }}%)</div>
        </div>
        <div class="info-row">
            <div class="info-label">Staff Perlu Perbaikan:</div>
            <div>{{ $poorCount }} ({{ $staffs->count() > 0 ? round(($poorCount/$staffs->count())*100, 1) : 0 }}%)</div>
        </div>
    </div>
    @else
    <div style="text-align: center; padding: 40px; color: #666;">
        <h3>Tidak ada data kinerja staff dalam periode yang dipilih</h3>
    </div>
    @endif
    
    <div class="footer">
        <p>TVRI Kalimantan Selatan &copy; {{ date('Y') }} - Assignment Management System</p>
        <p>Laporan di-generate otomatis oleh sistem</p>
    </div>
</body>
</html>