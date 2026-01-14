<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smashed Cow - Premium Dining Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600;700&display=swap');
        
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            overflow-y: scroll;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: #ffffff;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/images/burgerbackground.jpg') center/cover fixed no-repeat;
            z-index: -2;
        }
        
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10, 10, 10, 0.75);
            z-index: -1;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            letter-spacing: 2px;
        }

        .accent { color: #d4af37; }

        /* Animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes glow {
            0%, 100% { text-shadow: 0 0 10px rgba(212, 175, 55, 0.3); }
            50% { text-shadow: 0 0 20px rgba(212, 175, 55, 0.8); }
        }

        .hero h1 {
            animation: slideInUp 0.8s ease-out;
        }

        .section-title {
            animation: glow 3s ease-in-out infinite;
        }

        .hero {
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f0d660 100%);
            color: #000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            border: 2px solid #d4af37;
            position: relative;
            overflow: hidden;
        }

        .btn-gold::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.4s ease;
        }

        .btn-gold:hover::before {
            left: 100%;
        }

        .btn-gold:hover {
            background: linear-gradient(135deg, #f0d660 0%, #f9e79f 100%);
            border-color: #f0d660;
            box-shadow: 0 12px 30px rgba(212, 175, 55, 0.4), inset 0 0 20px rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        .btn-outline {
            border: 2px solid #d4af37;
            color: #d4af37;
            background: transparent;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .btn-outline:hover {
            background-color: #d4af37;
            color: #000;
        }

        .nav-link {
            color: #ffffff;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            padding-bottom: 5px;
            border-bottom: 2px solid transparent;
        }

        .nav-link:hover {
            color: #d4af37;
            border-bottom-color: #d4af37;
        }

        .dish-card {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.95) 0%, rgba(42, 42, 42, 0.95) 100%);
            border: 2px solid #333;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .dish-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .dish-card:hover::before {
            left: 100%;
        }

        .dish-card:hover {
            border-color: #d4af37;
            box-shadow: 0 20px 50px rgba(212, 175, 55, 0.25), inset 0 0 30px rgba(212, 175, 55, 0.1);
            transform: translateY(-12px);
            background: linear-gradient(135deg, rgba(40, 40, 40, 0.98) 0%, rgba(55, 55, 55, 0.98) 100%);
        }

        .dish-image {
            height: 280px;
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            overflow: hidden;
            position: relative;
            display: block;
        }

        .dish-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .dish-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            margin: 2rem 0;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
        }

        .section-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            color: #aaaaaa;
            font-size: 1.1rem;
            font-weight: 300;
            letter-spacing: 1px;
        }

        /* Navigation styling */
        nav {
            box-shadow: 0 4px 20px rgba(212, 175, 55, 0.1);
        }

        /* Modal styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0);
            animation: fadeIn 0.3s ease;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.98) 0%, rgba(42, 42, 42, 0.98) 100%);
            border: 2px solid #d4af37;
            border-radius: 12px;
            padding: 40px;
            width: 90%;
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #d4af37;
            padding-bottom: 20px;
        }

        .modal-header h2 {
            color: #d4af37;
            margin: 0;
        }

        .close-btn {
            font-size: 28px;
            font-weight: bold;
            color: #d4af37;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            background: none;
        }

        .close-btn:hover {
            color: #f0d660;
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.8);
        }

        .modal-menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .modal-menu-item {
            background: rgba(30, 30, 30, 0.9);
            border: 1px solid #444;
            border-radius: 6px;
            padding: 15px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .modal-menu-item:hover {
            border-color: #d4af37;
            background: rgba(40, 40, 40, 0.95);
        }

        .modal-menu-item.selected {
            border-color: #d4af37;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
        }

        .menu-item-info {
            margin-bottom: 12px;
        }

        .modal-menu-item .item-name {
            color: #ffffff;
            font-weight: 500;
            margin: 0 0 8px 0;
            font-size: 0.9rem;
            line-height: 1.2;
        }

        .modal-menu-item .item-price {
            color: #d4af37;
            font-weight: 600;
            margin: 0 0 10px 0;
            font-size: 1.1rem;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .qty-btn {
            background: #d4af37;
            color: #000;
            border: none;
            width: 26px;
            height: 26px;
            border-radius: 3px;
            cursor: pointer;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .qty-btn:hover {
            background: #f0d660;
        }

        .qty-display {
            color: #ffffff;
            font-weight: 600;
            font-size: 1rem;
            min-width: 25px;
            text-align: center;
        }

        .modal-order-summary {
            background: rgba(30, 30, 30, 0.8);
            border: 1px solid #444;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .modal-order-summary h3 {
            color: #d4af37;
            margin: 0 0 15px 0;
            font-size: 1.1rem;
        }

        .order-item-list {
            list-style: none;
            padding: 0;
            margin-bottom: 12px;
        }

        .order-item-list li {
            padding: 8px 0;
            border-bottom: 1px solid #444;
            color: #aaa;
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
        }

        .order-item-list li .item-details {
            text-align: left;
            flex: 1;
        }

        .order-item-list li .item-qty {
            color: #d4af37;
            margin: 0 10px;
            font-weight: 600;
        }

        .order-item-list li .item-subtotal {
            color: #d4af37;
            font-weight: 600;
        }

        .order-item-list li:last-child {
            border-bottom: none;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-top: 2px solid #d4af37;
            color: #d4af37;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .modal-buttons button {
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit-order {
            background: linear-gradient(135deg, #d4af37 0%, #f0d660 100%);
            color: #000;
            border: 2px solid #d4af37;
        }

        .btn-submit-order:hover {
            background: linear-gradient(135deg, #f0d660 0%, #f9e79f 100%);
            box-shadow: 0 12px 30px rgba(212, 175, 55, 0.4);
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: transparent;
            color: #d4af37;
            border: 2px solid #d4af37;
        }

        .btn-cancel:hover {
            background: #d4af37;
            color: #000;
        }

        /* Customer Info & Receipt Modals */
        .modal-input {
            width: 100%;
            padding: 12px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid #555;
            border-radius: 4px;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .modal-input::placeholder {
            color: #888;
        }

        .modal-input:focus {
            outline: none;
            border-color: #d4af37;
            background: rgba(0, 0, 0, 0.7);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            color: #d4af37;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .receipt-content {
            background: #f5f1e8;
            border: 2px solid #8b7355;
            border-radius: 2px;
            padding: 30px;
            margin-bottom: 20px;
            font-family: 'Courier New', monospace;
            color: #333;
            text-align: center;
            box-shadow: none;
            position: relative;
        }

        .receipt-content::before,
        .receipt-content::after {
            content: '';
            position: absolute;
            left: 0;
            width: 100%;
            height: 4px;
            background: repeating-linear-gradient(
                90deg,
                #8b7355 0px,
                #8b7355 5px,
                transparent 5px,
                transparent 10px
            );
        }

        .receipt-content::before {
            top: 10px;
        }

        .receipt-content::after {
            bottom: 10px;
        }

        .receipt-section {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #999;
        }

        .receipt-section:last-child {
            border-bottom: none;
            margin-bottom: 10px;
        }

        .receipt-label {
            color: #333;
            font-weight: bold;
            font-size: 0.9rem;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .receipt-value {
            color: #333;
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            color: #333;
            font-size: 0.95rem;
            border-bottom: 1px dotted #ccc;
        }

        .receipt-item:last-child {
            border-bottom: none;
        }

        .receipt-total {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-top: 2px double #333;
            border-bottom: 2px double #333;
            color: #333;
            font-weight: bold;
            font-size: 1.15rem;
            margin: 10px 0;
            letter-spacing: 0.5px;
        }

        #receiptModal .modal-content {
            max-width: 420px;
            padding: 0;
            background: #f5f1e8;
            border: 2px solid #8b7355;
            box-shadow: none;
        }

        #receiptModal .modal-header {
            text-align: center;
            border-bottom: 2px dashed #999;
            padding: 15px;
            background: #f5f1e8;
        }

        #receiptModal .modal-header h2 {
            color: #333;
            margin: 0;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
            font-size: 1.3rem;
        }

        #receiptModal .modal-header p {
            margin: 5px 0 0 0;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            color: #666;
        }

        #receiptModal .close-btn {
            color: #333;
            position: absolute;
            top: 10px;
            right: 15px;
        }

        #receiptModal .close-btn:hover {
            color: #8b7355;
            text-shadow: none;
        }

        #receiptModal .btn-submit-order {
            background: linear-gradient(135deg, #d4af37 0%, #c9a82d 100%);
            color: #333 !important;
            border: 1px solid #8b7355;
            font-weight: bold;
        }

        #receiptModal .btn-submit-order:hover {
            background: linear-gradient(135deg, #e0ba44 0%, #d4af37 100%);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.5);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 bg-black/95 backdrop-blur-sm border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="flex items-center gap-2 cursor-pointer transition" style="opacity: 1;" onmouseover="this.style.opacity='0.8'; this.style.textShadow='0 0 10px rgba(212, 175, 55, 0.8)'; document.querySelector('span[style*=color]').style.color='#d4af37'" onmouseout="this.style.opacity='1'; this.style.textShadow='none'; document.querySelector('span[style*=color]').style.color='#ffffff'" onclick="document.documentElement.scrollTop = 0; document.body.scrollTop = 0;">
                <img src="{{ asset('images/cowlogo.png') }}" alt="Smashed Cow Logo" class="h-6 w-auto">
                <span class="text-xl font-bold tracking-widest" style="color: #ffffff; transition: color 0.3s ease;">SMASHED COW</span>
            </div>
            <div class="hidden md:flex gap-12">
                <a href="#about" class="nav-link">About</a>
                <a href="#menu" class="nav-link">Menu</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>
            <a href="#contact" class="btn-gold px-6 py-2 rounded text-sm" onclick="openOrderModal(); return false;">ORDER NOW!</a>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero min-h-screen pt-20 relative z-10 overflow-hidden flex items-center" style="background-image: url('{{ asset('images/golf.jpg') }}'); background-size: cover; background-position: right 65%;">
        <div class="absolute inset-0 bg-black/70 z-0"></div>
        <div class="max-w-6xl mx-auto px-6 w-full relative z-10">
            <div class="max-w-3xl ml-2">
                <p class="accent text-sm tracking-widest mb-4 uppercase">Premium Dining Experience</p>
                <h1 class="text-7xl md:text-8xl font-bold mb-6 leading-tight">
                    Smashed Cow
                </h1>
                <p class="text-xl text-gray-300 mb-8 font-light leading-relaxed">
                    Where premium beef meets culinary excellence. A go-to snack crafted for the people of Tagum City!
                </p>
                <div class="flex gap-4">
                    <a href="#menu" class="btn-gold px-8 py-3 rounded text-lg inline-block">
                        Explore Menu
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="min-h-screen py-32 px-6 relative overflow-hidden border-t border-gray-800 flex items-center" style="background-image: url('{{ asset('images/smoky.jpg') }}'); background-size: cover; background-position: center;">
        <div class="absolute inset-0 bg-black/80 z-0"></div>
        <div class="max-w-6xl mx-auto relative z-10">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="section-title">Grilling Excellence</h2>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        We make fresh smashed burgers with love. Real beef cooked hot, melted cheese, clean and yummy toppings. Simple and good, that is what we make.
                    </p>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        Every burger is made fresh to order. We don't cut corners on ingredients. Quality beef, fresh buns, real cheese. We care about what goes on your plate.
                    </p>
                    <div class="flex flex-wrap gap-8">
                        <div>
                            <p class="text-3xl accent font-bold">100%</p>
                            <p class="text-gray-400 text-sm">Fresh Daily</p>
                        </div>
                        <div>
                            <p class="text-3xl accent font-bold">⚡</p>
                            <p class="text-gray-400 text-sm">Made Fresh</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gradient-to-br from-gray-900 to-black rounded-lg border border-gray-800 h-48 overflow-hidden">
                        <img src="{{ asset('images/about1.jpg') }}" alt="About 1" class="w-full h-full object-cover">
                    </div>
                    <div class="bg-gradient-to-br from-gray-900 to-black rounded-lg border border-gray-800 h-48 overflow-hidden">
                        <img src="{{ asset('images/about2.jpg') }}" alt="About 2" class="w-full h-full object-cover">
                    </div>
                    <div class="bg-gradient-to-br from-gray-900 to-black rounded-lg border border-gray-800 h-48 overflow-hidden">
                        <img src="{{ asset('images/about3.jpg') }}" alt="About 3" class="w-full h-full object-cover">
                    </div>
                    <div class="bg-gradient-to-br from-gray-900 to-black rounded-lg border border-gray-800 h-48 overflow-hidden">
                        <img src="{{ asset('images/about4.jpg') }}" alt="About 4" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Highlights -->
    <section id="menu" class="min-h-screen py-32 px-6 relative overflow-hidden border-t border-gray-800 flex items-center" style="background-image: url('{{ asset('images/board.jpg') }}'); background-size: cover; background-position: center;">
        <div class="absolute inset-0 bg-black/75 z-0"></div>
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-16">
                <p class="accent text-sm tracking-widest mb-4 uppercase">Signature Collection</p>
                <h2 class="section-title">Our Menu</h2>
                <p class="section-subtitle">Fresh smashed burgers and premium sides</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <!-- Smashed Cow Regular -->
                <div class="dish-card">
                    <div class="dish-image flex items-center justify-center">
                        <img src="{{ asset('images/burgerbackground.jpg') }}" alt="Smashed Cow" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Smashed Cow (Regular)</h3>
                        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Classic Smashed Cheeseburger with Veggies and Signature Sauce</p>
                        <p class="text-xl accent font-bold">₱139</p>
                    </div>
                </div>

                <!-- Gochujang Mayo Cow -->
                <div class="dish-card">
                    <div class="dish-image flex items-center justify-center">
                        <img src="{{ asset('images/burgerbackground.jpg') }}" alt="Gochujang Mayo Cow" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Gochujang Mayo Cow</h3>
                        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Classic Smashed Cheeseburger with Veggies and Special Gochujang Sauce</p>
                        <p class="text-xl accent font-bold">₱139</p>
                    </div>
                </div>

                <!-- Double Cow -->
                <div class="dish-card">
                    <div class="dish-image flex items-center justify-center">
                        <img src="{{ asset('images/burgerbackground.jpg') }}" alt="Double Cow" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Double Cow</h3>
                        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Two Classic Smashed Cheeseburger Stacked with Veggies and Signature Sauce</p>
                        <p class="text-xl accent font-bold">₱219</p>
                    </div>
                </div>

                <!-- Cheesy Cow -->
                <div class="dish-card">
                    <div class="dish-image flex items-center justify-center">
                        <img src="{{ asset('images/burgerbackground.jpg') }}" alt="Cheesy Cow" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Cheesy Cow</h3>
                        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Two Classic Smashed Cheeseburger Stacked Overloaded with Cheese with Veggies and Signature Sauce</p>
                        <p class="text-xl accent font-bold">₱229</p>
                    </div>
                </div>

                <!-- Double Gochujang Mayo Cow -->
                <div class="dish-card">
                    <div class="dish-image flex items-center justify-center">
                        <img src="{{ asset('images/burgerbackground.jpg') }}" alt="Double Gochujang Mayo Cow" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Double Gochujang Mayo Cow</h3>
                        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Two Classic Smashed Cheeseburger with Veggies and Special Gochujang Sauce</p>
                        <p class="text-xl accent font-bold">₱219</p>
                    </div>
                </div>

                <!-- Animal-style Fries -->
                <div class="dish-card">
                    <div class="dish-image flex items-center justify-center">
                        <img src="{{ asset('images/burgerbackground.jpg') }}" alt="Animal-style Fries" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Animal-style Fries</h3>
                        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Crinkle Cut Fries topped with Cheese and Signature Sauce</p>
                        <p class="text-xl accent font-bold">₱105</p>
                    </div>
                </div>

                <!-- Gochujang Mayo Fries -->
                <div class="dish-card">
                    <div class="dish-image flex items-center justify-center">
                        <img src="{{ asset('images/burgerbackground.jpg') }}" alt="Gochujang Mayo Fries" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-2">Gochujang Mayo Fries</h3>
                        <p class="text-gray-400 text-sm mb-4 leading-relaxed">Crinkle Cut Fries topped with Cheese and Special Gochujang Sauce</p>
                        <p class="text-xl accent font-bold">₱105</p>
                    </div>
                </div>

                <!-- Coke -->
                <div class="dish-card">
                    <div class="p-8">
                        <h3 class="text-3xl font-bold mb-8 accent">DRINKS</h3>
                        <div class="space-y-6">
                            <div>
                                <p class="text-2xl font-bold mb-2">Coke</p>
                                <p class="text-xl accent font-bold">₱25</p>
                            </div>
                            <div class="border-t border-gray-700 pt-6">
                                <p class="text-2xl font-bold mb-2">Water</p>
                                <p class="text-xl accent font-bold">₱20</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-8">
                <p class="text-gray-400 mb-4">Available for Takeout and Delivery</p>
                <button onclick="openOrderModal()" class="btn-gold px-8 py-3 rounded text-lg">Order Now</button>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="min-h-screen py-32 px-6 bg-black border-t border-gray-800 flex items-center">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <p class="accent text-sm tracking-widest mb-4 uppercase">Get In Touch</p>
                <h2 class="section-title">Order Now</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-8 mb-16 text-center">
                <div>
                    <i class="fas fa-map-marker-alt text-3xl accent mb-4 block"></i>
                    <p class="text-gray-300">Tagum City</p>
                </div>
                <div>
                    <i class="fas fa-phone text-3xl accent mb-4 block"></i>
                    <p class="text-gray-300">+63 0967</p>
                </div>
            </div>

            <div class="bg-gradient-to-b from-gray-900 to-black border border-gray-800 p-10 rounded-lg">
                <form class="space-y-5">
                    <input type="text" placeholder="Your Name" class="w-full px-5 py-4 bg-black border border-gray-700 text-white placeholder-gray-600 focus:outline-none focus:border-gold transition">
                    <input type="email" placeholder="Email Address" class="w-full px-5 py-4 bg-black border border-gray-700 text-white placeholder-gray-600 focus:outline-none focus:border-gold transition">
                    <input type="text" placeholder="Delivery Address" class="w-full px-5 py-4 bg-black border border-gray-700 text-white placeholder-gray-600 focus:outline-none focus:border-gold transition">
                    <textarea placeholder="Your Order Details" rows="4" class="w-full px-5 py-4 bg-black border border-gray-700 text-white placeholder-gray-600 focus:outline-none focus:border-gold transition"></textarea>
                    <button type="submit" class="w-full btn-gold py-4 rounded text-lg font-bold hover:shadow-2xl">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black border-t border-gray-800 py-12 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 pb-8 border-b border-gray-800">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <img src="{{ asset('images/cowlogo.png') }}" alt="Smashed Cow Logo" class="h-6 w-auto">
                    <span class="text-xl font-bold tracking-widest">SMASHED COW</span>
                </div>
                <div class="flex gap-8">
                    <a href="https://www.instagram.com/smashedcow.tgm/" target="_blank" class="text-gray-400 transition duration-300 relative" style="padding-bottom: 5px; border-bottom: 2px solid transparent;" onmouseover="this.style.color='#d4af37'; this.style.borderBottomColor='#d4af37'" onmouseout="this.style.color='#9ca3af'; this.style.borderBottomColor='transparent'">Instagram</a>
                    <a href="https://www.facebook.com/profile.php?id=61583817385476" target="_blank" class="text-gray-400 transition duration-300 relative" style="padding-bottom: 5px; border-bottom: 2px solid transparent;" onmouseover="this.style.color='#d4af37'; this.style.borderBottomColor='#d4af37'" onmouseout="this.style.color='#9ca3af'; this.style.borderBottomColor='transparent'">Facebook</a>
                </div>
            </div>
            <div class="text-center text-gray-500 text-sm">
                <p>&copy; 2025 Smashed Cow. BADS</p>
            </div>
        </div>
    </footer>

    <!-- Order Modal -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Place Your Order</h2>
                <button class="close-btn" onclick="closeOrderModal()">&times;</button>
            </div>

            <div class="modal-menu-grid" id="menuItemsGrid">
                <!-- Menu items will be populated by JavaScript -->
            </div>

            <div class="modal-order-summary">
                <h3>Order Summary</h3>
                <ul class="order-item-list" id="orderList">
                    <li style="color: #888;">No items selected yet</li>
                </ul>
                <div class="order-total">
                    <span>Total:</span>
                    <span id="totalPrice">₱0</span>
                </div>
            </div>

            <div class="modal-buttons">
                <button class="btn-cancel" onclick="closeOrderModal()">Cancel</button>
                <button class="btn-submit-order" onclick="openCustomerModal()">Confirm Order</button>
            </div>
        </div>
    </div>

    <!-- Customer Info Modal -->
    <div id="customerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Customer Information</h2>
                <button class="close-btn" onclick="closeCustomerModal()">&times;</button>
            </div>

            <form class="space-y-5" onsubmit="generateReceipt(event)">
                <div class="form-group">
                    <label for="customerName">Enter customer's name *</label>
                    <input type="text" id="customerName" class="modal-input" placeholder="Full name" required>
                </div>

                <div class="form-group">
                    <label for="customerAddress">Address (Landmark) *</label>
                    <input type="text" id="customerAddress" class="modal-input" placeholder="Address and landmark" required>
                </div>

                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeCustomerModal()">Back</button>
                    <button type="submit" class="btn-submit-order">Proceed</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div id="receiptModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header" style="text-align: center; border-bottom: 2px dashed #999; padding-bottom: 15px;">
                <h2 style="margin: 0; font-family: 'Courier New', monospace; letter-spacing: 2px; font-size: 1.3rem;">SMASHED COW</h2>
                <p style="margin: 5px 0 0 0; font-family: 'Courier New', monospace; font-size: 0.85rem; color: #666;">ORDER RECEIPT</p>
                <button class="close-btn" onclick="closeReceiptModal()" style="position: absolute; top: 10px; right: 15px;">&times;</button>
            </div>

            <div class="receipt-content">
                <div class="receipt-section">
                    <div class="receipt-label">Customer Name</div>
                    <div class="receipt-value" id="receiptName">-</div>
                </div>

                <div class="receipt-section">
                    <div class="receipt-label">Address (Landmark)</div>
                    <div class="receipt-value" id="receiptAddress">-</div>
                </div>

                <div class="receipt-section">
                    <div class="receipt-label">Order Items</div>
                    <div id="receiptItems">
                        <!-- Items will be populated here -->
                    </div>
                </div>

                <div class="receipt-total">
                    <span>Total Amount:</span>
                    <span id="receiptTotal">₱0</span>
                </div>

                <div style="text-align: center; margin-top: 15px; padding-top: 15px; border-top: 1px dashed #999; font-size: 0.85rem; color: #555; line-height: 1.4;">
                    <p style="margin: 0; font-style: italic;">Kindly send the order receipt to<br/>Smashed Cow's Messenger</p>
                </div>
            </div>

            <div class="modal-buttons">
                <button class="btn-submit-order" onclick="downloadReceiptPNG()">Download Receipt</button>
            </div>
        </div>
    </div>

    <!-- Order Modal -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Place Your Order</h2>
                <button class="close-btn" onclick="closeOrderModal()">&times;</button>
            </div>

            <div class="modal-menu-grid" id="menuItemsGrid">
                <!-- Menu items will be populated by JavaScript -->
            </div>

            <div class="modal-order-summary">
                <h3>Order Summary</h3>
                <ul class="order-item-list" id="orderList">
                    <li style="color: #888;">No items selected yet</li>
                </ul>
                <div class="order-total">
                    <span>Total:</span>
                    <span id="totalPrice">₱0</span>
                </div>
            </div>

            <div class="modal-buttons">
                <button class="btn-cancel" onclick="closeOrderModal()">Cancel</button>
                <button class="btn-submit-order" onclick="submitOrder()">Confirm Order</button>
            </div>
        </div>
    </div>

    </footer>

    <script>
        // Menu data with images
        const menuData = [
            { id: 1, name: 'Smashed Cow (Regular)', price: 139 },
            { id: 2, name: 'Gochujang Mayo Cow', price: 139 },
            { id: 3, name: 'Double Cow', price: 219 },
            { id: 4, name: 'Cheesy Cow', price: 229 },
            { id: 5, name: 'Double Gochujang Mayo Cow', price: 219 },
            { id: 6, name: 'Animal-style Fries', price: 105 },
            { id: 7, name: 'Gochujang Mayo Fries', price: 105 },
            { id: 8, name: 'Coke', price: 25 },
            { id: 9, name: 'Water', price: 20 }
        ];

        let selectedItems = {};

        // Initialize modal menu items
        function initializeModal() {
            const grid = document.getElementById('menuItemsGrid');
            grid.innerHTML = '';
            
            menuData.forEach(item => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'modal-menu-item';
                itemDiv.id = `item-${item.id}`;
                const currentQty = selectedItems[item.id] ? selectedItems[item.id].quantity : 0;
                itemDiv.innerHTML = `
                    <div class="menu-item-info">
                        <p class="item-name">${item.name}</p>
                        <p class="item-price">₱${item.price}</p>
                        <div class="quantity-control">
                            <button type="button" class="qty-btn" onclick="decreaseQty(${item.id})">−</button>
                            <span class="qty-display" id="qty-${item.id}">${currentQty}</span>
                            <button type="button" class="qty-btn" onclick="increaseQty(${item.id})">+</button>
                        </div>
                    </div>
                `;
                if (currentQty > 0) {
                    itemDiv.classList.add('selected');
                }
                grid.appendChild(itemDiv);
            });
        }

        function openOrderModal() {
            document.getElementById('orderModal').classList.add('show');
            initializeModal();
            updateOrder();
        }

        function closeOrderModal() {
            document.getElementById('orderModal').classList.remove('show');
            selectedItems = {};
        }

        function increaseQty(itemId) {
            const item = menuData.find(m => m.id === itemId);
            if (!selectedItems[itemId]) {
                selectedItems[itemId] = { ...item, quantity: 0 };
            }
            selectedItems[itemId].quantity++;
            document.getElementById(`qty-${itemId}`).textContent = selectedItems[itemId].quantity;
            document.getElementById(`item-${itemId}`).classList.add('selected');
            updateOrder();
        }

        function decreaseQty(itemId) {
            if (selectedItems[itemId] && selectedItems[itemId].quantity > 0) {
                selectedItems[itemId].quantity--;
                document.getElementById(`qty-${itemId}`).textContent = selectedItems[itemId].quantity;
                
                if (selectedItems[itemId].quantity === 0) {
                    delete selectedItems[itemId];
                    document.getElementById(`item-${itemId}`).classList.remove('selected');
                }
            }
            updateOrder();
        }

        function updateOrder() {
            // Update order summary
            const orderList = document.getElementById('orderList');
            const totalPriceEl = document.getElementById('totalPrice');

            const itemsWithQty = Object.values(selectedItems).filter(item => item.quantity > 0);

            if (itemsWithQty.length === 0) {
                orderList.innerHTML = '<li style="color: #888;">No items selected yet</li>';
                totalPriceEl.textContent = '₱0';
            } else {
                let total = 0;
                orderList.innerHTML = '';
                
                itemsWithQty.forEach(item => {
                    const subtotal = item.price * item.quantity;
                    const li = document.createElement('li');
                    li.innerHTML = `
                        <div class="item-details">
                            <div>${item.name}</div>
                            <div style="font-size: 0.85rem; color: #666;">₱${item.price} each</div>
                        </div>
                        <span class="item-qty">x${item.quantity}</span>
                        <span class="item-subtotal">₱${subtotal}</span>
                    `;
                    orderList.appendChild(li);
                    total += subtotal;
                });

                totalPriceEl.textContent = `₱${total}`;
            }
        }

        function submitOrder() {
            const itemsWithQty = Object.values(selectedItems).filter(item => item.quantity > 0);
            if (itemsWithQty.length === 0) {
                alert('Please select at least one item to order');
                return;
            }
        }

        function closeCustomerModal() {
            document.getElementById('customerModal').classList.remove('show');
            document.getElementById('customerName').value = '';
            document.getElementById('customerAddress').value = '';
        }

        function openCustomerModal() {
            const itemsWithQty = Object.values(selectedItems).filter(item => item.quantity > 0);
            if (itemsWithQty.length === 0) {
                alert('Please select at least one item to order');
                return;
            }
            document.getElementById('orderModal').classList.remove('show');
            document.getElementById('customerModal').classList.add('show');
        }

        function generateReceipt(event) {
            event.preventDefault();
            
            const name = document.getElementById('customerName').value.trim();
            const address = document.getElementById('customerAddress').value.trim();

            if (!name || !address) {
                alert('Please fill in all fields');
                return;
            }

            const itemsWithQty = Object.values(selectedItems).filter(item => item.quantity > 0);
            const total = itemsWithQty.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            // Populate receipt
            document.getElementById('receiptName').textContent = name;
            document.getElementById('receiptAddress').textContent = address;
            
            const itemsHtml = itemsWithQty.map(item => 
                `<div class="receipt-item"><span>${item.name} x${item.quantity}</span><span>₱${item.price * item.quantity}</span></div>`
            ).join('');
            document.getElementById('receiptItems').innerHTML = itemsHtml;
            document.getElementById('receiptTotal').textContent = `₱${total}`;

            // Show receipt modal
            document.getElementById('customerModal').classList.remove('show');
            document.getElementById('receiptModal').classList.add('show');
        }

        function closeReceiptModal() {
            document.getElementById('receiptModal').classList.remove('show');
        }

        function downloadReceiptPNG() {
            const receiptElement = document.querySelector('.receipt-content');
            
            html2canvas(receiptElement, {
                backgroundColor: '#f5f1e8',
                scale: 2,
                logging: false,
                useCORS: true
            }).then(canvas => {
                // Create link element
                const link = document.createElement('a');
                const timestamp = new Date().toISOString().slice(0, 19).replace(/:/g, '-');
                link.href = canvas.toDataURL('image/png');
                link.download = `Smashed_Cow_Receipt_${timestamp}.png`;
                
                // Trigger download
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Show success message and close
                alert('Receipt downloaded successfully!');
                closeReceiptModal();
                closeOrderModal();
                selectedItems = {};
            }).catch(err => {
                console.error('Error generating receipt:', err);
                alert('Error downloading receipt. Please try again.');
            });
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your reservation request. We will confirm shortly.');
            this.reset();
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('orderModal');
            if (event.target == modal) {
                closeOrderModal();
            }
        }
    </script>
</body>
</html>
