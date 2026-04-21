<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelompok SUKI_SH</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #1c1c1c, #3a3a3a);
        color: white;
        text-align: center;
        padding-bottom: 60px; /* Biar konten tidak tertutup footer */
    }

    header {
        padding: 20px;
        font-size: 2em;
        font-weight: bold;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(5px);
    }

    .singkat {
        padding: 20px;
        font-size: 20px;
        font-weight: bold;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(5px);
    }

    nav {
        display: flex;
        justify-content: center;
        gap: 20px;
        background: rgba(255, 255, 255, 0.05);
        padding: 15px;
    }

    nav button {
        background: transparent;
        border: 2px solid white;
        color: white;
        padding: 10px 20px;
        font-size: 1em;
        cursor: pointer;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    nav button:hover {
        background: white;
        color: black;
        transform: scale(1.1);
    }

    .container {
        display: none;
        max-width: 500px;
        margin: 30px auto;
        background: rgba(255, 255, 255, 0.1);
        padding: 20px;
        border-radius: 10px;
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .container:hover {
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
    }
    
    /* Animasi Zoom In */
    @keyframes zoomIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    /* Animasi Fade In */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .zoom-in {
        animation: zoomIn 0.4s ease forwards;
    }

    .fade-in {
        animation: fadeIn 0.4s ease forwards;
    }
    
    footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        padding: 15px;
        font-size: 0.9em;
        text-align: center;
        backdrop-filter: blur(5px);
    }
</style>
</head>
<body>

<header>Kelompok SUKI_SH</header>
<div class="singkat">
    <p>Kelompok Solid | Unik | Kreatif | Inovatif | Sukses | Hebat</p>
</div>

<nav>
    <button onclick="tampilContainer(1)">Anggota 1</button>
    <button onclick="tampilContainer(2)">Anggota 2</button>
</nav>

<div id="container1" class="container">
    <h2>Mohamad Risqi Maulana Akbar</h2>
    <p>
        Saya adalah seorang pelajar di SMKN 6 Malang. Mengambil jurusan Sistem Informasi Jaringan dan Aplikasi dengan
        4 tahun pembelajaran. Saya mempunyai hobi dalam membaca cerita, baik itu fiksi ilmiah atau fantasi, namun saya juga
        suka menggali informasi sendiri di internet.
    </p>

    <p>
        Motivasi saya mengambil jurusan SIJA adalah karena kakak saya juga mengambil jurusan ini, jadi sedari awal saya sudah sedikit
        tahu mengenai jurusan ini. Seperti pembelajarannya, tempat pkl, pekerjaan apa yang sekiranya bisa saya gapai dengan keahlian jurusan ini.
    </p>

    <p>
        Keahlian saya mencakup jaringan, instalasi IoT serta coding. Saya pernah mengikuti projek Pembuatan Website Prakerin untuk Humas di Server sekolah.
        
    </p>
</div>

<div id="container2" class="container">
    <h2>Lucky Dwi Permana</h2>
    <p>Lahir 6 maret 2008 dimalang bersekolah di smkn 6 malang umur 17, tetaplah berusaha walau hasil tidak sesuai ekspetasi kita. memahami dasar pemograman,membuat kabel LAN</p>
</div>

<footer>
    &copy; 2025 Kelompok SUKI_SH
</footer>

<script>
    let activeContainer = null;

    function tampilContainer(id) {
        const containers = document.querySelectorAll('.container');
        const target = document.getElementById(`container${id}`);

        containers.forEach(c => c.style.display = 'none');

        if (activeContainer === null) {
            // Pertama kali muncul → Zoom In
            target.style.display = 'block';
            target.classList.remove('fade-in');
            target.classList.add('zoom-in');
        } else {
            // Pindah antar navbar → Fade In
            target.style.display = 'block';
            target.classList.remove('zoom-in');
            target.classList.add('fade-in');
        }

        activeContainer = id;
    }
</script>

</body>
</html>