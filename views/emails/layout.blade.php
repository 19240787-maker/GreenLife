<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GreenLife')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2ecc71;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #145a32;
            margin-bottom: 10px;
        }
        .logo::before {
            content: "🌿 ";
        }
        .tagline {
            color: #666;
            font-size: 14px;
        }
        .content {
            margin-bottom: 30px;
        }
        .receipt-number {
            background-color: #2ecc71;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
            display: inline-block;
        }
        /* Status Terjemahan */
        .status-pending { background-color: #fff3cd; color: #856404; } /* Menunggu */
        .status-processing { background-color: #cce5ff; color: #004085; } /* Diproses */
        .status-shipped { background-color: #e2e3ff; color: #383d41; } /* Dikirim */
        .status-delivered { background-color: #d4edda; color: #155724; } /* Sampai */
        .status-completed { background-color: #d4edda; color: #155724; } /* Selesai */
        .status-cancelled { background-color: #f8d7da; color: #721c24; } /* Dibatalkan */
        .status-contacted { background-color: #cce5ff; color: #004085; } /* Dihubungi */
        .status-scheduled { background-color: #e2e3ff; color: #383d41; } /* Dijadwalkan */
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .total-row {
            background-color: #2ecc71;
            color: white;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            color: #666;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #2ecc71;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin: 10px 0;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #2ecc71;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">GreenLife</div>
            <div class="tagline">Toko Tanaman & Layanan Instalasi</div>
        </div>
        
        <div class="content">
            @yield('content')
        </div>
        
        <div class="footer">
            <p>Terima kasih telah memilih GreenLife!</p>
            <p>
                📧 rayan050205@gmail.com | 📞 +62 812-3456-7890<br>
                🌐 <a href="http://127.0.0.1:8000" style="color: #2ecc71;">Kunjungi situs kami</a>
            </p>
            <p style="font-size: 12px; color: #999;">
                Ini adalah email otomatis. Mohon tidak membalas pesan ini.
            </p>
        </div>
    </div>
</body>
</html>