<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Cafeku</title>

    <!-- Add Bootstrap Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4');
            font-family: 'Arial', sans-serif;
        }

        /* Menu Header */
        .menu-header {
            margin-top: 30px;
            margin-bottom: 20px;
            color: #e3b873;
            text-align: center;
        }

        .menu-item {
            margin-bottom: 30px;
        }

        .menu-item .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .menu-item .card-img-top {
            border-radius: 15px 15px 0 0;
            height: 200px;
            object-fit: cover;
        }

        .menu-item .card-title {
            font-size: 1.5rem;
            color: #333;
        }

        .menu-item .price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
        }

        /* Navbar Styling */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: rgba(0, 0, 0, 0.8);
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #e3b873;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
        }

        .nav-links a:hover {
            color: #e3b873;
        }

        .btn-custom {
            background-color: #8B4513; /* Coklat */
            color: white;
        }

        .btn-custom:hover {
            background-color: #6A3E13; /* Coklat lebih gelap saat dihover */
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="bi bi-cup-hot"></i>Cafeku
        </div>
        <ul class="nav-links">
        <li><a href="dashboard">Home</a></li>
            <li><a href="{{ route('meja.index')}}">Meja</a></li>
            <li><a href="{{ route('menu.index')}}">Menu</a></li>
            <li><a href="{{ route('pesanan.index')}}">Pesanan</a></li>
            <li><a href="{{ route('api.index')}}">API Dashboard</a></li>
        </ul>
        <button class="btn btn-outline-light position-relative" data-bs-toggle="modal" data-bs-target="#cartModal">
            <i class="bi bi-cart"></i> Pesanan
            <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                0
            </span>
        </button>
    </nav>

    <!-- Menu Section -->
    <div class="container mt-5">
        <h1 class="menu-header text-center">Daftar Menu Cafeku</h1>
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->title }} Image" style="object-fit: cover; height: 250px; width: 100%;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <button class="btn btn-dark add-to-cart" data-name="{{ $product->title }}" data-price="{{ $product->price }}">Tambahkan ke keranjang</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal for Cart -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Keranjang Anda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="cart-items" class="list-group"></ul>
                    <div class="mt-3">
                        <strong>Total: Rp <span id="cart-total">0</span></strong>
                    </div>
                    <!-- Pesan jika keranjang kosong -->
                    <div id="empty-cart-message" class="alert alert-warning mt-3" style="display: none;">
                        Keranjang Anda kosong. Silakan tambahkan item ke keranjang terlebih dahulu.
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('menu.pembayaran') }}" method="POST" id="cart-form">
                        @csrf
                        <input type="hidden" name="cart_items" id="cart-items-input">
                        <input type="hidden" name="cart_total" id="cart-total-input">
                        <button type="submit" class="btn btn-custom btn-lg" id="checkout-btn">Lanjutkan Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const cart = JSON.parse(localStorage.getItem('cart')) || []; // Load cart from localStorage
        const cartItems = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        const cartItemsInput = document.getElementById('cart-items-input');
        const cartTotalInput = document.getElementById('cart-total-input');
        const cartCount = document.getElementById('cart-count');
        const emptyCartMessage = document.getElementById('empty-cart-message');
        const checkoutBtn = document.getElementById('checkout-btn');

        function updateCartCount() {
            cartCount.textContent = cart.length;
            cartCount.style.display = cart.length > 0 ? 'inline' : 'none';
        }

        function updateCart() {
            cartItems.innerHTML = '';
            let total = 0;

            cart.forEach((item, index) => {
                const li = document.createElement('li');
                li.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center');
                const itemText = document.createElement('span');
                itemText.textContent = `${item.name} - Rp ${item.price}`;
                li.appendChild(itemText);

                const removeButton = document.createElement('button');
                removeButton.classList.add('btn', 'btn-sm', 'btn-danger');
                removeButton.textContent = 'Hapus';
                removeButton.addEventListener('click', () => removeItem(index));
                li.appendChild(removeButton);

                cartItems.appendChild(li);
                total += item.price;
            });

            cartTotal.textContent = total;
            cartItemsInput.value = JSON.stringify(cart);
            cartTotalInput.value = total;

            // Tampilkan pesan jika keranjang kosong
            if (cart.length === 0) {
                emptyCartMessage.style.display = 'block';
                checkoutBtn.disabled = true; // Disable pembayaran button
            } else {
                emptyCartMessage.style.display = 'none';
                checkoutBtn.disabled = false; // Enable pembayaran button
            }

            // Simpan keranjang di localStorage
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        function removeItem(index) {
            cart.splice(index, 1);
            updateCart();
            updateCartCount();
        }

        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', () => {
                const name = button.getAttribute('data-name');
                const price = parseInt(button.getAttribute('data-price'));
                cart.push({ name, price });
                updateCart();
                updateCartCount();
            });
        });

        // Initial state
        updateCartCount();
        updateCart();
        // Update cart when a new item is added
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', () => {
        const name = button.getAttribute('data-name');
        const price = parseInt(button.getAttribute('data-price'));
        cart.push({ name, price });
        updateCart();
        updateCartCount();

        // Update the cart total in localStorage for payment page
        localStorage.setItem('cart_total', cart.reduce((acc, item) => acc + item.price, 0));
    });
});

// Update the cart display
function updateCart() {
    cartItems.innerHTML = '';
    let total = 0;
    cart.forEach((item, index) => {
        const li = document.createElement('li');
        li.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center');
        const itemText = document.createElement('span');
        itemText.textContent = `${item.name} - Rp ${item.price}`;
        li.appendChild(itemText);

        const removeButton = document.createElement('button');
        removeButton.classList.add('btn', 'btn-sm', 'btn-danger');
        removeButton.textContent = 'Hapus';
        removeButton.addEventListener('click', () => removeItem(index));
        li.appendChild(removeButton);

        cartItems.appendChild(li);
        total += item.price;
    });

    cartTotal.textContent = total;
    cartItemsInput.value = JSON.stringify(cart);
    cartTotalInput.value = total;
    
    // Update localStorage for checkout
    localStorage.setItem('cart_total', total);

    if (cart.length === 0) {
        emptyCartMessage.style.display = 'block';
        checkoutBtn.disabled = true;
    } else {
        emptyCartMessage.style.display = 'none';
        checkoutBtn.disabled = false;
    }

    // Save cart to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
}

    </script>
</body>
</html>
