<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #PAY-{{ $payment->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 40px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
        }
        .invoice-info {
            text-align: right;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .details-table th {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px;
            text-align: left;
        }
        .details-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
        }
        .total-amount {
            font-size: 20px;
            font-weight: bold;
            color: #2563eb;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .paid { background: #dcfce7; color: #166534; }
        .pending { background: #fef9c3; color: #854d0e; }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table style="width: 100%;">
            <tr>
                <td class="logo">EfhaNet</td>
                <td class="invoice-info">
                    <strong>Invoice #PAY-{{ $payment->id }}</strong><br>
                    Tanggal: {{ $payment->created_at->format('d F Y') }}<br>
                    Status: <span class="status-badge {{ $payment->status }}">{{ $payment->status }}</span>
                </td>
            </tr>
        </table>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

        <table style="width: 100%; margin-bottom: 40px;">
            <tr>
                <td style="width: 50%;">
                    <strong>Penerima:</strong><br>
                    {{ $payment->user->name }}<br>
                    {{ $payment->user->email }}<br>
                </td>
                <td style="width: 50%; text-align: right;">
                    <strong>Penerbit:</strong><br>
                    PT. EfhaNet Telecommunications<br>
                    Jl. Jaringan Cepat No. 101<br>
                    Jakarta, Indonesia
                </td>
            </tr>
        </table>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Deskripsi Layanan</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        {{ $payment->subscription ? $payment->subscription->service->name : 'Layanan Kustom' }}<br>
                        <small style="color: #64748b;">Metode Pembayaran: {{ strtoupper($payment->payment_method ?? 'Transfer') }}</small>
                    </td>
                    <td style="text-align: right;">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <p>Total Pembayaran:</p>
            <p class="total-amount">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
        </div>

        <div class="footer">
            <p>Terima kasih telah berlangganan layanan EfhaNet.</p>
            <p>Jika Anda memiliki pertanyaan, silakan hubungi kami di support@efhanet.com</p>
        </div>
    </div>
</body>
</html>
