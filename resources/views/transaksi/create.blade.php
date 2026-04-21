<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* DECORATION BACKGROUND */
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.4;
            animation: float 6s ease-in-out infinite;
        }

        .bg1 {
            width: 300px;
            height: 300px;
            background: #00f2fe;
            top: 10%;
            left: 10%;
        }

        .bg2 {
            width: 250px;
            height: 250px;
            background: #ff9a9e;
            bottom: 10%;
            right: 10%;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* CARD */
        .card {
            position: relative;
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.15);
            padding: 30px;
            border-radius: 16px;
            width: 400px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            color: white;
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-size: 13px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 6px 0 14px;
            border-radius: 8px;
            border: none;
            outline: none;
            transition: 0.3s;
        }

        input:hover, select:hover {
            transform: scale(1.02);
        }

        input:focus, select:focus {
            box-shadow: 0 0 0 2px #00f2fe;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #00f2fe, #4facfe);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .error-box {
            background: rgba(255, 0, 0, 0.2);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: rgba(0, 255, 100, 0.2);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #ddd;
            transition: 0.3s;
        }

        .back:hover {
            color: white;
        }
    </style>
</head>
<body>

<!-- BACKGROUND DECOR -->
<div class="bg-circle bg1"></div>
<div class="bg-circle bg2"></div>

<div class="card">
    <h2>💸 Tambah Transaksi</h2>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- FORM --}}
    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal') }}" required>

        <label>Keterangan</label>
        <input type="text" name="keterangan"
               value="{{ old('keterangan') }}"
               placeholder="Contoh: Gaji / Makan" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah"
               value="{{ old('jumlah') }}"
               placeholder="Contoh: 50000" required>

        <label>Jenis</label>
        <select name="jenis" required>
            <option value="">-- Pilih --</option>
            <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>Pemasukan</option>
            <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
        </select>

        <button type="submit">Simpan</button>
    </form>

    <a href="{{ route('transaksi.index') }}" class="back">← Kembali</a>
</div>

</body>
</html>