<!DOCTYPE html>
<html>
<head>
    <title>Surat Permohonan Mediasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .kop-surat {
            text-align: center;
            margin-bottom: 20px;
        }
        .kop-surat img {
            width: 80px;
            height: auto;
        }
        .kop-surat h1 {
            margin: 5px 0;
            font-size: 20px;
        }
        .kop-surat p {
            margin: 2px 0;
            font-size: 14px;
        }
        .content {
            margin-top: 20px;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>
<body>
    <!-- Kop Surat -->
    <div class="kop-surat">
        <img src="logo.png" alt="Logo Pemerintah">
        <h1>PEMERINTAH KOTA [Nama Kota]</h1>
        <p><strong>[Nama Dinas/Instansi]</strong></p>
        <p>Alamat: Jl. Contoh Alamat No. 123, Kota Contoh</p>
        <p>Email: contoh@pemerintah.go.id | Telepon: (021) 123456</p>
        <hr>
    </div>

    <!-- Isi Surat -->
    <div class="content">
        <h2><u>SURAT PERMOHONAN MEDIASI</u></h2>
        <p>Dengan ini kami menyampaikan informasi terkait permohonan mediasi:</p>
        <p><strong>Nama:</strong> {{ $data->nama }}</p>
        <p><strong>No HP:</strong> {{ $data->nohp }}</p>
        <p><strong>Alamat:</strong> {{ $data->alamat }}</p>
        <p><strong>Email:</strong> {{ $data->email }}</p>
        <p><strong>No Perkara:</strong> {{ $data->nopkr }}</p>
        <p><strong>Tanggal Sidang:</strong> {{ $data->tglsidang }}</p>
        <p>Demikian surat ini kami sampaikan untuk diproses lebih lanjut sesuai dengan prosedur yang berlaku.</p>
    </div>

    <!-- Tanda Tangan -->
    <div class="footer">
        <p>Kota [Nama Kota], {{ date('d-m-Y') }}</p>
        <p><strong>Kepala [Nama Dinas/Instansi]</strong></p>
        <br><br>
        <p><strong>(Nama Kepala Dinas)</strong></p>
    </div>
</body>
</html>
