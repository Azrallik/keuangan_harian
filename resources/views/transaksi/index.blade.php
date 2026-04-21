<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keuangan Harian</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #eef2f3, #dfe9f3);
            padding: 30px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .container {
            max-width: 700px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
        }

        .saldo {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            color: white;
        }

        .btn {
            display: block;
            text-align: center;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.03);
            opacity: 0.9;
        }

        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #eee;
            transition: 0.25s;
            border-radius: 6px;
        }

        .item:hover {
            background: #f8f9ff;
            transform: scale(1.01);
        }

        .left {
            font-size: 14px;
        }

        .tanggal {
            font-size: 12px;
            color: #888;
        }

        .jumlah {
            font-weight: bold;
            font-size: 15px;
        }

        .masuk {
            color: #2ecc71;
        }

        .keluar {
            color: #e74c3c;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 20px;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success {
            background: #e6ffed;
            color: green;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>💰 Catatan Keuangan</h1>

    {{-- NOTIF --}}
    @if(session('success'))
        <div class="success fade-in">
            {{ session('success') }}
        </div>
    @endif

    {{-- SALDO --}}
    <div class="card saldo fade-in">
        Saldo: Rp {{ number_format($saldo, 0, ',', '.') }}
    </div>

    {{-- BUTTON --}}
    <a href="{{ route('transaksi.create') }}" class="btn">+ Tambah Transaksi</a>

    {{-- LIST DATA --}}
    <div class="card fade-in">

        @forelse($data as $t)
            <div class="item">
                <div class="left">
                    <div><strong>{{ $t->keterangan }}</strong></div>
                    <div class="tanggal">{{ $t->tanggal }}</div>
                </div>

                @if($t->jenis == 'masuk')
                    <div class="jumlah masuk">
                        + Rp{{ number_format($t->jumlah, 0, ',', '.') }}
                    </div>
                @else
                    <div class="jumlah keluar">
                        - Rp{{ number_format($t->jumlah, 0, ',', '.') }}
                    </div>
                @endif
            </div>
        @empty
            <div class="empty">
                Belum ada transaksi 😢
            </div>
        @endforelse

    </div>

</div>

</body>
</html>