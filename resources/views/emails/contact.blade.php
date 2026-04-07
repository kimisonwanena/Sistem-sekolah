<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Baru dari Website SMPN KUTIME</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .content {
            background: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .info-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 120px;
            color: #667eea;
        }
        .message-box {
            background: white;
            padding: 15px;
            border-left: 4px solid #667eea;
            margin-top: 15px;
        }
        .footer {
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0 0 10px 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0;">📬 Pesan Baru dari Website</h2>
        <p style="margin: 5px 0 0 0;">SMPN KUTIME</p>
    </div>
    
    <div class="content">
        <h3 style="color: #667eea;"> Informasi Pengirim</h3>
        <table class="info-table">
            <tr>
                <td>Nama</td>
                <td>{{ $data['nama'] }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>{{ $data['email'] }}</td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>{{ $data['telepon'] }}</td>
            </tr>
            <tr>
                <td>Subjek</td>
                <td>{{ $data['subjek'] }}</td>
            </tr>
        </table>
        
        <h3 style="color: #667eea; margin-top: 20px;">📝 Isi Pesan</h3>
        <div class="message-box">
            {{ $data['pesan'] }}
        </div>
    
    <div class="footer">
        <p style="margin: 0;">Pesan ini dikirim secara otomatis dari formulir kontak website SMPN KUTIME</p>
        <p style="margin: 5px 0 0 0;">{{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
