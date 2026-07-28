@extends('layouts.dashboard')

@section('breadcrumb')
	<li class="breadcrumb-item active" aria-current="page">Home</li>
@endsection

@section('content')
<style>
   .statistic-card {
    background-color: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin: 10px;
    text-align: center;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.stat-number.total {
    font-size: 2rem;
    font-weight: bold;
    color: #007bff;
}

.stat-number.approve {
    font-size: 2rem;
    font-weight: bold;
    color:rgb(29, 255, 37);
}

.stat-number.reject {
    font-size: 2rem;
    font-weight: bold;
    color:rgb(255, 11, 11);
}

</style>

   <div class="alert alert-success text-center"><b>Selamat Datang</b> Di Aplikasi Permohonan Salinan Penetapan</div>
   <div class="statistic-card">
    <h3 class="stat-number total" data-number="{{ $totalPermohonan }}">0</h3>
    <p class="text-info">Total Permohonan Daftar</p>
</div>

<div class="statistic-card">
    <h3 class="stat-number approve" data-number="{{ $totalApproved }}">0</h3>
    <p class="text-success">Permohonan Diapprove</p>
</div>

<div class="statistic-card">
    <h3 class="stat-number reject" data-number="{{ $totalRejected }}">0</h3>
    <p class="text-danger">Permohonan Direject</p>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const statNumbers = document.querySelectorAll('.stat-number');
        
        statNumbers.forEach(statNumber => {
            let targetNumber = parseInt(statNumber.getAttribute('data-number'));
            let currentNumber = 0;

            const incrementNumber = setInterval(function() {
                currentNumber += 10; // Sesuaikan kecepatan animasi dengan angka ini
                statNumber.textContent = currentNumber;
                if (currentNumber >= targetNumber) {
                    clearInterval(incrementNumber); // Berhenti jika angka mencapai target
                    statNumber.textContent = targetNumber; // Menampilkan nilai final
                }
            }, 50); // Sesuaikan interval waktu (dalam milidetik) agar animasi lebih cepat atau lambat
        });
    });
</script>

@endsection
