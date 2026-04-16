<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - RELOOP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Syne:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Palette - Flat & Crisp for Performance */
            --bg: #050504;
            --surface: #121210;
            --border: #2a2a27;
            --gold: #d4af37;
            --gold-hover: #eac246;
            --text: #f0ede8;
            --text-muted: #888885;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Syne', system-ui, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .serif { font-family: 'Cormorant Garamond', serif; }

        a { text-decoration: none; color: inherit; transition: color 0.2s; }

        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 60px;
        }

        @media(min-width: 900px) {
            .checkout-container {
                grid-template-columns: 4fr 8fr;
                padding: 100px 40px;
            }
        }

        /* --- Left Column --- */
        .summary-col {
            padding-right: 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 30px;
        }
        .back-link:hover { color: var(--gold); }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 48px;
            font-weight: 400;
            margin: 0 0 30px 0;
            color: var(--text);
        }

        .product-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .product-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
            background: #222;
        }

        .product-info h3 {
            margin: 0 0 4px 0;
            font-size: 18px;
            font-weight: 500;
        }

        .product-meta {
            font-size: 13px;
            color: var(--text-muted);
            display: block;
            margin-bottom: 8px;
        }

        .price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            color: var(--gold);
        }

        .total-row {
            margin-top: 30px;
            text-align: right;
            border-top: 1px solid var(--border);
            padding-top: 20px;
        }

        .total-label {
            font-size: 12px;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 1px;
            display: block;
            margin-bottom: 5px;
        }

        .total-amount {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            font-weight: 600;
            color: var(--text);
        }
        .total-amount span { color: var(--gold); }

        /* --- Right Column --- */
        .form-col { }

        .section-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold);
            margin: 35px 0 15px 0;
            font-weight: 600;
        }
        .section-title:first-child { margin-top: 0; }

        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        @media(max-width: 600px) { .input-row { grid-template-columns: 1fr; } }

        input {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            color: white;
            padding: 16px;
            border-radius: 6px;
            font-size: 15px;
            margin-bottom: 15px;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        input::placeholder { color: #555; }

        input:focus {
            outline: none;
            border-color: var(--gold);
        }

        /* Selection Grid */
        .option-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 12px;
        }

        .option {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 16px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
            user-select: none;
        }

        .option i {
            font-size: 18px;
            color: var(--text-muted);
            transition: color 0.2s;
        }

        .option span {
            font-size: 14px;
            font-weight: 500;
        }

        .option:hover {
            border-color: #444;
        }

        /* Active State - Clean & Crisp */
        .option.selected {
            border-color: var(--gold);
            background-color: #1a1a18;
        }

        .option.selected i {
            color: var(--gold);
        }

        /* Submit Button */
        .pay-button {
            width: 100%;
            background: var(--gold);
            color: #000;
            border: none;
            padding: 20px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 40px;
            transition: background 0.2s, transform 0.1s;
        }

        .pay-button:hover {
            background: var(--gold-hover);
        }
        
        .pay-button:active {
            transform: scale(0.99);
        }

    </style>
</head>
<body>
    <div class="checkout-container">
        
        <!-- Left Column: Order Summary -->
        <div class="summary-col">
            <a href="/" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            
            <h1>Checkout</h1>
            
            <div class="product-card">
                <img src="{{ $items[0]['image'] ?? 'https://via.placeholder.com/300' }}" 
                     alt="{{ $items[0]['title'] }}">
                <div class="product-info">
                    <h3>{{ $items[0]['title'] }}</h3>
                    <span class="product-meta">Quantity: 1</span>
                    <div class="price">
                        Rp {{ number_format($items[0]['price'], 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="total-row">
                <span class="total-label">Total Pembayaran</span>
                <div class="total-amount">
                    Rp <span>{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Form -->
        <div class="form-col">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $items[0]['id'] }}">

                <h2 class="section-title">Informasi Pengiriman</h2>
                <input type="text" name="name" placeholder="Nama Lengkap" required>
                <input type="text" name="address" placeholder="Alamat Lengkap" required>
                
                <div class="input-row">
                    <input type="text" name="city" placeholder="Kota / Kabupaten" required>
                    <input type="tel" name="phone" placeholder="Nomor WhatsApp" required>
                </div>

                <!-- Shipping -->
                <h2 class="section-title">Pilih Ekspedisi</h2>
                <div class="option-grid" id="shippingOptions">
                    <div class="option selected" data-value="jne">
                        <i class="fa-solid fa-truck"></i> <span>JNE</span>
                    </div>
                    <div class="option" data-value="jnt">
                        <i class="fa-solid fa-truck"></i> <span>J&T Express</span>
                    </div>
                    <div class="option" data-value="gosend">
                        <i class="fa-solid fa-motorcycle"></i> <span>GoSend</span>
                    </div>
                    <div class="option" data-value="sicepat">
                        <i class="fa-solid fa-truck"></i> <span>SiCepat</span>
                    </div>
                    <div class="option" data-value="meetup">
                        <i class="fa-solid fa-handshake"></i> <span>Meet Up</span>
                    </div>
                </div>
                <input type="hidden" name="shipping_method" id="shippingMethod" value="jne">

                <!-- Payment -->
                <h2 class="section-title">Metode Pembayaran</h2>
                <div class="option-grid" id="paymentOptions">
                    <div class="option selected" data-value="bca">
                        <i class="fa-solid fa-building-columns"></i> <span>BCA Transfer</span>
                    </div>
                    <div class="option" data-value="mandiri">
                        <i class="fa-solid fa-building-columns"></i> <span>Mandiri</span>
                    </div>
                    <div class="option" data-value="cod">
                        <i class="fa-solid fa-money-bill"></i> <span>COD</span>
                    </div>
                    <div class="option" data-value="gopay">
                        <i class="fa-solid fa-wallet"></i> <span>GoPay</span>
                    </div>
                </div>
                <input type="hidden" name="payment_method" id="paymentMethod" value="bca">

                <button type="submit" class="pay-button">
                    Selesaikan Pembayaran
                </button>
            </form>
        </div>
    </div>

    <script>
        // Simple Logic - No Animation Overhead
        function makeSelectable(containerId, hiddenId) {
            const options = document.querySelectorAll(`#${containerId} .option`);
            options.forEach(option => {
                option.addEventListener('click', () => {
                    options.forEach(o => o.classList.remove('selected'));
                    option.classList.add('selected');
                    document.getElementById(hiddenId).value = option.dataset.value;
                });
            });
        }

        makeSelectable('shippingOptions', 'shippingMethod');
        makeSelectable('paymentOptions', 'paymentMethod');
    </script>
</body>
</html>