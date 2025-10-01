<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            margin-top: 50px;
            border: none;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
        }
        .btn-custom:hover {
            background-color: #0056b3;
            color: white;
        }
        .qris-image {
            width: 150px;
            margin-top: 20px;
        }

        .custom-select {
            width: 100%;
            padding: 10px;
            background-color: rgba(0,0,0,0.1);
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .bank-option {
            display: flex;
            align-items: center;
        }

        .bank-option img {
            width: 30px;
            margin-right: 10px;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper select {
            padding-left: 35px; /* Adjust this padding so text doesn't overlap with icon */
        }

        .bank-code {
            display: none;
            margin-top: 20px;
            background-color: #f1f1f1;
            padding: 10px;
            border-radius: 5px;
        }

        .bank-code input {
            border: none;
            background: transparent;
            font-size: 16px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center bg-dark text-white">
                        <h3>Form Pembayaran</h3>
                    </div>
                    <div class="card-body">
                    <form action="{{ route('proses-pembayaran') }}" method="POST">
    @csrf
    <!-- Nama Pemesan -->
    <div class="mb-3">
        <label for="name" class="form-label">Nama Pemesan</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama Anda" required oninput="updateOrderSummary()">
    </div>

    <!-- Jumlah Pembayaran -->
    <div class="mb-3">
        <label for="amount" class="form-label">Jumlah Pembayaran</label>
        <input type="number" class="form-control" id="amount" name="amount" placeholder="Masukkan jumlah pembayaran" required oninput="updateOrderSummary()">
    </div>

    <!-- Metode Pembayaran -->
    <div class="mb-3">
        <label for="payment_method" class="form-label">Metode Pembayaran</label>
        <div class="select-wrapper">
            <select class="custom-select" id="payment_method" name="payment_method" required onchange="togglePaymentInfo(this.value)">
                <option value="">Pilih metode pembayaran</option>
                <optgroup label="Transfer Bank">
                    <option value="bni" class="bank-option">
                        <img src="img/bni.jpg" alt="BNI">BNI
                    </option>
                    <option value="bri" class="bank-option">
                        <img src="images/bri.png" alt="BRI">BRI
                    </option>
                    <option value="mandiri" class="bank-option">
                        <img src="images/mandiri.png" alt="Mandiri">Mandiri
                    </option>
                    <option value="bca" class="bank-option">
                        <img src="images/bca.png" alt="BCA">BCA
                    </option>
                </optgroup>
                <option value="credit_card">Kartu Kredit</option>
            </select>
        </div>
    </div>

    <!-- QRIS Container -->
    <div id="qris-container" class="text-center" style="display: none;">
        <h5>Scan QRIS untuk Pembayaran</h5>
        <img src="image/qris.jpg" alt="QRIS" class="qris-image">
    </div>

    <!-- Bank Payment Info -->
    <div id="bank-info" class="bank-code" style="display: none;">
        <h5>Kode Pembayaran Transfer Bank:</h5>
        <input type="text" id="bank-code-input" readonly>
        <button type="button" class="btn btn-light mt-2" onclick="copyBankCode()">Salin Kode</button>
    </div>

    <!-- Ringkasan Pesanan -->
    <div class="mt-4">
        <h5>Ringkasan Pesanan:</h5>
        <p id="order-summary">Nama Pesanan: -<br>Jumlah Pembayaran: <span id="cart-total"></span>-</p>
    </div>

    <!-- Submit Button -->
    <div class="text-center mt-4">
        <button type="submit" class="btn btn-dark btn-lg">Bayar Sekarang</button>
    </div>
</form>

<!-- Script untuk Mengatur Ringkasan Pesanan dan Menampilkan Informasi Pembayaran -->
<script>
    // Fungsi untuk memperbarui ringkasan pesanan
    function updateOrderSummary() {
        const name = document.getElementById('name').value;
        const amount = document.getElementById('amount').value;
        
        document.getElementById('order-summary').innerHTML = `Nama Pesanan: ${name}<br>Jumlah Pembayaran: ${amount}`;
        document.getElementById('cart-total').textContent = amount;
    }

    // Fungsi untuk menampilkan info pembayaran terkait metode yang dipilih
    function togglePaymentInfo(paymentMethod) {
        // Sembunyikan semua informasi pembayaran
        document.getElementById('qris-container').style.display = 'none';
        document.getElementById('bank-info').style.display = 'none';

        // Menampilkan sesuai dengan pilihan metode pembayaran
        if (paymentMethod === 'qris') {
            document.getElementById('qris-container').style.display = 'block';
        } else if (paymentMethod === 'bni' || paymentMethod === 'bri' || paymentMethod === 'mandiri' || paymentMethod === 'bca') {
            document.getElementById('bank-info').style.display = 'block';
        }
    }

    // Fungsi untuk menyalin kode bank
    function copyBankCode() {
        const bankCode = document.getElementById('bank-code-input');
        bankCode.select();
        document.execCommand('copy');
    }
</script>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Link Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleQRIS(paymentMethod) {
            const qrisContainer = document.getElementById('qris-container');
            if (paymentMethod === 'qris') {
                qrisContainer.style.display = 'block';
            } else {
                qrisContainer.style.display = 'none';
            }
        }

        function updateOrderSummary() {
            const name = document.getElementById('name').value;
            const amount = document.getElementById('amount').value;
            const summary = document.getElementById('order-summary');
            
            summary.innerHTML = `Nama Pesanan: ${name || '-'}` + '<br>' + `Jumlah Pembayaran: ${amount ? 'Rp ' + new Intl.NumberFormat().format(amount) : '-'}`;
        }

        function togglePaymentInfo(paymentMethod) {
            const bankInfo = document.getElementById('bank-info');
            const bankCodeInput = document.getElementById('bank-code-input');
            if (['bni', 'bri', 'mandiri', 'bca'].includes(paymentMethod)) {
                bankInfo.style.display = 'block';
                // Set the bank code based on the selected bank
                switch (paymentMethod) {
                    case 'bni':
                        bankCodeInput.value = 'BNI: 123-456-7890';
                        break;
                    case 'bri':
                        bankCodeInput.value = 'BRI: 987-654-3210';
                        break;
                    case 'mandiri':
                        bankCodeInput.value = 'Mandiri: 123-987-6543';
                        break;
                    case 'bca':
                        bankCodeInput.value = 'BCA: 456-123-7890';
                        break;
                }
            } else {
                bankInfo.style.display = 'none';
            }
        }

        function copyBankCode() {
            const bankCodeInput = document.getElementById('bank-code-input');
            bankCodeInput.select();
            document.execCommand('copy');
            alert('Kode Pembayaran telah disalin');
        }

        window.onload = function() {
            // Get cart total from localStorage
            const cartTotal = localStorage.getItem('cart_total') || 0;
            document.getElementById('cart-total').textContent = 'Rp ' + new Intl.NumberFormat().format(cartTotal);

            // Set the amount input field to the cart total
            document.getElementById('amount').value = cartTotal;
            document.getElementById('cart-total-input').value = cartTotal; // For form submission
        };
    </script>
</body>
</html>
