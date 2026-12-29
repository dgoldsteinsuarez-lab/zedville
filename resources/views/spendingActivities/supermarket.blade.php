@extends('layouts.profile')

@section('title', 'Supermarket')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('asset/front/css/efd.css') }}?ver={{ rand(111, 999) }}">
        <link rel="stylesheet" href="{{ asset('asset/front/css/surveys.css') }}">
        <style>
            :root {
                --primary-teal: #00A47D;
                --primary-dark: #016950;
                --accent-yellow: #ffeaa7;
                --text-dark: #222222;
                --text-muted: #5C5C5C;
                --bg-body: #f8f9fa;
                --bg-sidebar: #f0fdfa;
                --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
                --border-color: #e2e8f0;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Open Sans', sans-serif;
            }

            body {
                background-color: var(--bg-body);
                color: var(--text-dark);
                height: 100vh;
                overflow: hidden;
                display: flex;
            }

            .sidebar {
                width: 280px;
                background-color: var(--bg-sidebar);
                height: 100%;
                display: flex;
                flex-direction: column;
                border-right: 1px solid var(--border-color);
                padding: 24px;
                flex-shrink: 0;
                z-index: 100;
            }

            .brand {
                font-size: 24px;
                font-weight: 700;
                margin-bottom: 30px;
                display: flex;
                align-items: center;
                gap: 5px;
            }

            .brand span.zed {
                color: #000;
            }

            .brand span.ville {
                color: var(--primary-teal);
            }

            .user-widget {
                background: #e0f2f1;
                padding: 12px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 30px;
                border: 1px solid #b2dfdb;
            }

            .user-avatar {
                width: 40px;
                height: 40px;
                background: #222222;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 20px;
            }

            .user-info h4 {
                font-size: 14px;
                font-weight: 600;
            }

            .user-info p {
                font-size: 12px;
                color: var(--text-muted);
            }

            .nav-menu {
                list-style: none;
                flex-grow: 1;
            }

            .nav-item {
                margin-bottom: 8px;
            }

            .nav-link {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                border-radius: 8px;
                text-decoration: none;
                color: var(--text-muted);
                font-weight: 500;
                font-size: 14px;
                transition: all 0.2s;
            }

            .nav-link:hover,
            .nav-link.active {
                background-color: #d1f2eb;
                color: var(--primary-dark);
                font-weight: 600;
            }

            .balance-card {
                background: var(--accent-yellow);
                padding: 20px;
                border-radius: 16px;
                margin-top: auto;
                border: 1px solid #fce38a;
                box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
            }

            .balance-label {
                font-size: 12px;
                color: #7f6000;
                font-weight: 600;
                margin-bottom: 4px;
            }

            .balance-amount {
                font-size: 24px;
                font-weight: 800;
                color: #222222;
            }

            .main-content {
                flex-grow: 1;
                overflow-y: auto;
                padding: 30px 40px;
                position: relative;
            }

            header h1 {
                font-size: 28px;
                font-weight: 700;
                color: #222222;
            }

            .app-grid {
                display: grid;
                grid-template-columns: 2fr 1fr;
                gap: 30px;
                align-items: start;
            }

            .section-card {
                background: white;
                border-radius: 12px;
                padding: 25px;
                box-shadow: var(--card-shadow);
                border: 1px solid var(--border-color);
            }

            .section-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                padding-bottom: 15px;
                border-bottom: 1px solid var(--border-color);
            }

            .section-title {
                font-size: 18px;
                font-weight: 700;
                color: #222222;
            }

            .view-controls {
                display: flex;
                gap: 5px;
                background: #EEF9F5;
                padding: 4px;
                border-radius: 30px;
                border: 1px solid #D2DDDB;
            }

            .view-btn {
                border: none;
                background: transparent;
                padding: 6px 14px;
                cursor: pointer;
                border-radius: 30px;
                color: var(--text-muted);
                font-size: 14px;
                font-weight: 600;
            }

            .view-btn.active {
                background: #00A47D;
                color: #fff;
                box-shadow: none;
                font-weight: 600;
            }

            .items-container {
                display: grid;
                gap: 15px;
            }

            .items-container.grid-view {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }

            .items-container.grid-view .item-card {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .items-container.grid-view .item-emoji {
                font-size: 48px;
                margin-bottom: 10px;
            }

            .items-container.grid-view .item-name {
                margin-bottom: 5px;
            }

            .items-container.list-view {
                grid-template-columns: 1fr;
            }

            .items-container.list-view .item-card {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding: 10px 20px;
                height: 65px;
            }

            .items-container.list-view .item-left {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .items-container.list-view .item-emoji {
                font-size: 24px;
                margin-bottom: 0;
            }

            .items-container.list-view .item-name {
                margin-bottom: 0;
                font-size: 15px;
            }

            .items-container.list-view .item-price {
                margin-right: 15px;
            }

            .item-card {
                border: 1px solid #D2DDDB;
                border-radius: 12px;
                background: #fff;
                transition: all 0.2s ease;
                cursor: pointer;
                display: flex;
            }

            .item-card:hover {
                border-color: var(--primary-teal);
                background: #EEF9F5;
                box-shadow: 0 2px 8px rgba(0, 164, 125, .12);
            }

            .item-name {
                font-weight: 600;
                color: #222222;
            }

            .item-price {
                display: inline-block;
                padding: 4px 12px;
                background: #EEF9F5;
                border: 1px solid #B7E3D6;
                border-radius: 20px;
                font-weight: 700;
                font-size: 13px;
                color: #016950;
                white-space: nowrap;
            }

            /* the shelf label's small print: the pack and the price per kilo, litre or unit */
            .item-unit {
                display: block;
                font-size: 12px;
                color: #5C5C5C;
                margin-top: 2px;
            }

            .item-controls {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .btn-mini {
                width: 28px;
                height: 28px;
                border-radius: 6px;
                border: none;
                cursor: pointer;
                font-weight: bold;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: 0.2s;
            }

            .btn-minus {
                background: #fee2e2;
                color: #ef4444;
            }

            .btn-plus {
                background: #d1fae5;
                color: #10b981;
            }

            .qty-badge {
                font-weight: 700;
                font-size: 14px;
                min-width: 15px;
                text-align: center;
            }

            .tracker-section {
                position: sticky;
                top: 20px;
            }

            .cart-list {
                min-height: 150px;
                margin-bottom: 20px;
            }

            .cart-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 12px;
                border: 1px solid #D2DDDB;
                border-radius: 10px;
                margin-bottom: 8px;
                background: #F7FCF7;
            }

            .cart-item-info {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .cart-item-emoji {
                font-size: 18px;
            }

            .cart-item-text {
                display: flex;
                flex-direction: column;
            }

            .cart-item-name {
                font-weight: 600;
                font-size: 13px;
            }

            .cart-item-sub {
                font-size: 12px;
                color: var(--text-muted);
            }

            .cart-item-actions {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .cart-item-price {
                font-weight: 700;
                font-size: 14px;
                color: var(--primary-teal);
            }

            .btn-remove-cart {
                background: none;
                border: none;
                color: #fab1a0;
                font-size: 18px;
                cursor: pointer;
                padding: 2px;
                line-height: 1;
            }

            .btn-remove-cart:hover {
                color: #d63031;
            }

            .empty-cart {
                text-align: center;
                color: #b2bec3;
                font-style: italic;
                padding: 30px 0;
                border: 2px dashed #e2e8f0;
                border-radius: 12px;
            }

            .budget-row.total {
                border-top: 2px dashed #e2e8f0;
                padding-top: 15px;
                margin-top: 15px;
                font-weight: 700;
                font-size: 18px;
                color: #222222;
                display: flex;
                justify-content: space-between;
            }

            /* ── VALIDATION BAR ── */
            #validationBar {
                padding: 10px 14px;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 600;
                margin-bottom: 12px;
                display: none;
                /* JS will show/hide */
            }

            .checkout-box {
                margin-top: 20px;
                background: #EEF9F5;
                padding: 20px;
                border-radius: 12px;
                border: 1px solid #B7E3D6;
            }

            .form-group {
                margin-bottom: 12px;
            }

            .form-group label {
                display: block;
                font-size: 12px;
                font-weight: 700;
                margin-bottom: 4px;
                color: #546e7a;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .form-control {
                width: 100%;
                padding: 10px 12px;
                border: 1px solid #D2DDDB;
                border-radius: 8px;
                font-size: 13px;
                transition: 0.15s;
                background: #fff;
            }

            .form-control:focus {
                outline: none;
                border-color: var(--primary-teal);
                background: white;
                box-shadow: 0 0 0 3px rgba(0, 164, 125, .15);
            }

            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .btn-pay {
                width: 100%;
                padding: 14px;
                background: var(--primary-teal);
                color: white;
                border: 1px solid var(--primary-dark);
                border-radius: 30px;
                font-weight: 700;
                font-size: 15px;
                cursor: pointer;
                box-shadow: 0 3px 0 var(--primary-dark);
                transition: 0.2s;
                margin-top: 10px;
            }

            .btn-pay:hover {
                background: var(--primary-dark);
                transform: translateY(3px);
                box-shadow: 0 1px 0 var(--primary-dark);
            }

            .btn-pay:disabled {
                background: #b2bec3;
                cursor: not-allowed;
                transform: none;
                box-shadow: none;
            }

            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(5px);
                z-index: 1000;
                display: none;
                justify-content: center;
                align-items: center;
            }

            .overlay.show {
                display: flex;
                animation: fadeIn 0.3s;
            }

            .success-modal {
                background: white;
                padding: 40px;
                border-radius: 12px;
                text-align: center;
                max-width: 450px;
                width: 90%;
                border-top: 8px solid var(--primary-teal);
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            @media (max-width: 900px) {
                .app-grid {
                    grid-template-columns: 1fr;
                }

                .sidebar {
                    display: none;
                }
            }

            .survey-info-box {
                position: relative;
                z-index: 1000;
                pointer-events: auto;
                background: rgba(255, 255, 255, 0.95);
                padding: 20px;
                border-radius: 12px;
                margin-bottom: 15px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            }

            .survey-info-box h2 {
                font-size: 22px;
                font-weight: bold;
                margin-bottom: 8px;
            }

            .survey-info-box p {
                color: #555;
                font-size: 15px;
                margin-bottom: 15px;
            }

            .modal-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.7);
                z-index: 9999;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .modal-overlay.show {
                display: flex;
            }

            .modal-content-wrapper {
                background: #fff;
                border-radius: 12px;
                width: 100%;
                max-width: 800px;
                max-height: 90vh;
                overflow-y: auto;
                position: relative;
            }

            .modal-close-btn {
                position: sticky;
                top: 10px;
                right: 10px;
                float: right;
                z-index: 10;
                background: white;
                border: none;
                cursor: pointer;
                padding: 8px;
                border-radius: 50%;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            }

            .btn {
                padding: 12px 30px;
                border-radius: 6px;
                border: none;
                cursor: pointer;
                font-weight: 600;
                font-size: 16px;
                text-decoration: none;
                display: inline-block;
                margin: 5px;
            }

            .btn-primary {
                background: #00A47D;
                border: 1px solid #016950;
                box-shadow: 0 3px 0 #016950;
                color: #fff;
            }

            .btn-primary:hover {
                background: #016950;
                transform: translateY(3px);
                box-shadow: 0 1px 0 #016950;
            }

            .btn-secondary {
                background: #fff;
                border: 1px solid #D2DDDB;
                color: #5C5C5C;
            }

            .btn-secondary:hover {
                background: #d1d5db;
            }

            .survey-placeholder {
                padding: 40px;
                border-radius: 12px;
                text-align: center;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                max-width: 500px;
                width: 90%;
                margin: 80px auto;
                background: rgba(255, 255, 255, 0.95);
            }

            .survey-placeholder h3 {
                margin: 0 0 15px;
                font-size: 22px;
                color: #333;
            }

            .survey-placeholder p {
                margin: 0 0 20px;
                color: #666;
                font-size: 16px;
            }

            .centered-box {
                max-width: 400px;
                /* smaller width */
                margin: 60px auto 0;
                /* top margin + center */
                text-align: center;
                /* center align text */
                padding: 20px;
                border-radius: 10px;
                background: #f8f9fa;
                /* light background */
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .centered-box h3 {
                font-size: 18px;
                margin-bottom: 10px;
            }

            .centered-box p {
                font-size: 14px;
                margin-bottom: 10px;
            }

            /* header: the shop's name left, the Task button in the middle of the row */
            .zv-shop-head { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 16px; }
            .zv-task-btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 22px; border-radius: 999px;
                border: 2px solid #00A47D; background: #fff; color: #016950; font-weight: 700; font-size: 14px; cursor: pointer;
                transition: background .2s, color .2s; }
            .zv-task-btn:hover { background: #00A47D; color: #fff; }
            @media (max-width: 640px) { .zv-shop-head { grid-template-columns: 1fr; } }
        </style>
    @endpush

    <div class="zv-shop-head pb-6">
        @php
            $titles = [
                'omnivore' => 'Omnivore',
                'vegetarian' => 'Vegetarian',
                'pescatarian' => 'Pescatarian',
                'vegan' => 'Vegan',
            ];
        @endphp
        <div>
            <h1 class="text-xl font-bold whitespace-nowrap">
                {{ __('shop.diets')[$type] ?? __('shop.supermarket') }}
            </h1>
            <p class="text-gray-500 mb-5">{{ __('shop.secure_supermarket') }}</p>
        </div>
        @if ($activity)
            {{-- the task, to read again while shopping (Daniel, 2026-10-28) --}}
            <button type="button" class="zv-task-btn" onclick="zvOpenTask()">📋 {{ __('shop.task') }}</button>
        @endif
    </div>

    {{-- the Intermediate's new prices (App\Services\PriceRise) --}}
    @include('partials.price-rise-banner')
    <div class="grid grid-cols-1 gap-5" x-data="{viewPin: false  }">
        <div class="themeTabspills">
            <div class="w-full">


                <div class="tailCard w-full rounded-lg" x-data="{ changeImageModal: false, moodMeater: false }">

                    {{-- ✅ FIX 1: Removed "show" class — popup was opening on page load --}}
                    <div class="overlay" id="overlay">
                        <div class="success-modal">
                            <h1 style="font-size: 50px; margin-bottom: 10px;">✔</h1>
                            <h2 style="color: var(--primary-dark); margin-bottom: 10px;">{{ __('shop.payment_successful') }}</h2>
                            <p id="deliveryMessage" style="color: #5C5C5C; margin-bottom: 25px; line-height: 1.6;">
                                {{ __('shop.transaction_complete') }}</p>
                            <button class="btn-pay" onclick="closeSuccessMessage()"
                                style="background: var(--text-dark);">{{ __('shop.close') }}</button>
                        </div>
                    </div>

                    <div class="sidebar" style="display: none;">
                        <div class="brand"><span class="zed">Zed</span><span class="ville">Ville</span></div>
                        <div class="user-widget">
                            <div class="user-avatar">DG</div>
                            <div class="user-info">
                                <h4>Daniel G.</h4>
                                <p>Grade 8 Student</p>
                            </div>
                        </div>
                        <ul class="nav-menu">
                            <li class="nav-item"><a href="#" class="nav-link"><span class="nav-icon">🏠</span> Home</a></li>
                            <li class="nav-item"><a href="#" class="nav-link active"><span class="nav-icon">🛍️</span> The
                                    Basics Co.</a></li>
                            <li class="nav-item"><a href="#" class="nav-link"><span class="nav-icon">📊</span> Bank
                                    Account</a></li>
                        </ul>
                        <div class="balance-card">
                            <div class="balance-label">ACCOUNT BALANCE</div>
                            <div class="balance-amount"><span
                                    id="sidebarBalance">{{ number_format($lastBalance, 2) }}</span> ZED</div>
                        </div>
                    </div>

                    <div>
                        <div class="app-grid">
                            <div class="store-section section-card">
                                <div class="section-header">
                                    <span class="section-title">{{ __('shop.products') }}</span>
                                    <div class="view-controls">
                                        <button class="view-btn active" id="btnList" onclick="switchView('list')">{{ __('shop.list_view') }}</button>
                                        <button class="view-btn" id="btnGrid" onclick="switchView('grid')">{{ __('shop.grid_view') }}</button>
                                    </div>
                                </div>
                                <div class="items-container list-view" id="itemsContainer"></div>
                            </div>

                            <div class="tracker-section section-card">
                                <div class="section-header">
                                    <span class="section-title">{{ __('shop.your_cart') }}</span>
                                    <!-- <span id="itemCounter" style="background: #e2e8f0; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 700; display:none;">0/10</span> -->
                                </div>

                                @if (!empty($shoppingList))<div id="zvList" class="zv-list"></div>@endif
                                <div class="cart-list" id="selectedItemsList">
                                    <div class="empty-cart">{{ __('shop.cart_empty') }}</div>
                                </div>

                                {{-- ✅ FIX 2: Validation bar defined in HTML so it always exists in DOM --}}
                                <div id="validationBar"></div>

                                {{-- how many things are in the cart, next to what the task asks for (Daniel, 2026-10-28) --}}
                                <div class="budget-row">
                                    <span>{{ __('shop.items_in_cart') }}</span>
                                    <span id="cartItemCount">0</span>
                                </div>

                                <div class="budget-row total">
                                    <span>{{ __('shop.total') }}</span>
                                    <span id="checkoutTotal">{{ zeds(0) }}</span>
                                </div>

                                <div class="checkout-box">
                                    <h4 style="margin-bottom: 15px; color: var(--primary-dark); font-weight:700;">{{ __('shop.secure_checkout') }}</h4>

                                    <div class="form-group">
                                        <label>{{ __('shop.shipping_method') }}</label>
                                        <select id="shippingType" class="form-control" onchange="updateShippingAddress()">
                                            <option value="self">{{ __('shop.ship_self') }}</option>
                                            <option value="discretionary" selected>{{ __('shop.ship_discretionary') }}</option>
                                            <option value="classmate">{{ __('shop.ship_classmate') }}</option>
                                            <option value="npo">{{ __('shop.ship_npo') }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label id="addressLabel">{{ __('shop.delivery_address') }}</label>
                                        <div id="addressDisplay"
                                            style="font-size: 13px; color: #555; padding: 10px; background: #fff; border-radius: 8px; border: 1px dashed #ccc;">
                                            {{ $user->address ?: __('shop.own_address') }}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('shop.student_name') }}</label>
                                        <input type="text" class="form-control" placeholder="{{ __('shop.student_name') }}"
                                            value="{{ $user->nickname }}">
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('shop.card_number') }}</label>
                                        <input type="text" class="form-control" placeholder="xxxx xxxx xxxx xxxx"
                                            value="{{ trim(chunk_split($bankAccount->card_number, 4, ' ')) }}">
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>{{ __('shop.expiry') }}</label>
                                            <input type="text" class="form-control" placeholder="{{ __('shop.expiry_placeholder') }}"
                                                value="{{ \Carbon\Carbon::parse($bankAccount->card_valid)->format('m/y') }}">
                                        </div>
                                        <div class="form-group">
                                            <label>{{ __('shop.cvv') }}</label>
                                            <input type="text" class="form-control" placeholder="123"
                                                value="{{ $bankAccount->card_cvv }}">
                                        </div>
                                    </div>
                                    {{-- debit or credit card, from the Intermediate (App\Services\CreditCardService) --}}
                                    @include('partials.pay-with')
                                    <div class="form-group">
                                        <label>{{ __('shop.enter_pin') }}</label>
                                        <input type="password" id="pinInput" class="form-control" maxlength="4"
                                            placeholder="• • • •">
                                    </div>
                                    <!-- Forgot PIN Link -->
                                    <div class="text-center pt-1">
                                        <p class="text-sm text-gray-500">
                                            {{ __('shop.forgot_pin') }} <!--href="#my-accounts" id="forgotPinLink" -->
                                            <a href="javascript:void(0)" @click="viewPin = true"
                                                class="text-warm-500 hover:text-warm-600 font-semibold inline-flex items-center gap-1 hover:underline transition-colors">
                                                {{ __('shop.view_pin') }}
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                                    </path>
                                                </svg>
                                            </a>
                                        </p>
                                    </div>
                                    {{-- ✅ FIX 3: Removed onclick — bound via addEventListener below --}}
                                    <button id="payButton" class="btn-pay" disabled>{{ __('shop.pay_now') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- For Model -->
        <!-- View Pin Modal -->
        <div x-show="viewPin" x-transition.opacity
            class="fixed w-full h-full z-100 overflow-y-auto top-0 left-0 overflow-x-hidden themeModal"
            @keydown.escape.window="viewPin = false" style="display: none;">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-50" @click="viewPin = false"></div>
            <!-- Modal Box -->
            <div class="modalDilog max-w-[450px]">
                <div class="modalContent bg-white py-12 px-6 rounded-lg z-100 border border-color-[#D2DDDB]">
                    <div class="flex justify-between items-center mb-4">
                        <button @click="viewPin = false"
                            class="absolute top-4 right-4 text-gray-500 hover:opacity-80 focus:outline-none transition">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="9" fill="#E7FBF3" />
                                <path d="M16 8L8 16" stroke="#016950" stroke-width="1.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M8 8L16 16" stroke="#016950" stroke-width="1.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                    <div class="bodyContent">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-eye text-green-600">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ __('shop.your_pin') }}</h3>
                                <p class="text-sm text-gray-600">{{ __('shop.debit_card_pin') }}</p>
                            </div>
                        </div>
                        <div class="bg-green-50 p-3 rounded border border-green-200">
                            <div class="text-xl text-center text-green-800 font-bold mb-3">{{$bankAccount->card_pin}}</div>
                            <div class="text-md text-center text-green-800 font-semibold mb-2">{{ __('shop.pin_security_title') }}</div>
                            <ul class="text-left space-y-1">
                                @foreach (__('shop.pin_security') as $line)
                                    <li>• {{ $line }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="text-center mt-8">
                            <button @click="viewPin = false" class="themeBtn w-full">{{ __('shop.close') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Only in the student's own diet section (Daniel, 2026-10-23): the basket
         comes from their survey diet, which only the survey changes. --}}
    @if (strtolower((string) ($type ?? '')) === strtolower((string) ($basketDiet ?? '')))
    @include('profile.partials.shopping-basket', ['anchorId' => 'myShoppingBasket'])
    @endif

    @include('partials.finish')

    @if ($activity)
        @include('spendingActivities._task')
        @includeWhen(!empty($shoppingList), 'spendingActivities._list-mode')
    @endif

    <select id="classmateSelect" class="form-control" style="display:none;">
        <option value="">{{ __('shop.select_classmate') }}</option>
        @foreach($classmates as $classmate)
            <option value="{{ $classmate->id }}">{{ $classmate->nickname }}</option>
        @endforeach
    </select>

    @php
        $storeItems = [];
        foreach ($products as $p) {
            // the shelf label: the price per kilo, litre or unit (App\Support\UnitPrice)
            $label = \App\Support\UnitPrice::label($p->unit, $p->pack_size, (float) $p->price);
            $storeItems[] = [
                'id' => $p->id,
                'name' => \App\Support\ContentTranslations::get('products', $p->product_name),
                'price' => $p->price,
                'price_text' => $label['price'] ?? zeds($p->price),
                'unit_note' => $label['note'] ?? '',
                // sold loose by the kilo: the cart counts kilos
                'qty_unit' => $label['qty'] ?? null,
                'image' => \App\Support\ProductImage::url($p, 'supermarket'),
                'quantity' => 0,
                'type' => 'debit',
                'category' => $p->category,
            ];
        }
    @endphp
@endsection

@push('scripts')
    @include('partials.receipt-link')
    <script>
        // Texts in the student's language (lang/<language>/shop.php).
        const T = @json(__('shop'));
        T.own_address = @json(e($user->address ?: __('shop.own_address'))); // where this student lives in Zedville
        const t = (text, params) => Object.keys(params || {})
            .sort((a, b) => b.length - a.length)
            .reduce((s, name) => s.split(':' + name).join(params[name]), text);
        const GROCERIES_FROM_SURVEY = @json($groceries);
        const STORE_TYPE = 'supermarket';

        // ── Activity Rules from DB ────────────────────────────
        const ACTIVITY_RULES = {
            minZeds:  {{ $activity->min_zeds ?? 395 }},
            maxZeds:  {{ $activity->max_zeds ?? 791 }},
            minItems: {{ $activity->min_items ?? 4 }},
            maxItems: {{ $activity->max_items ?? 8 }},
        };
        // the task's own item range (no upper limit when it has none - not the 8 above)
        const TASK_ITEMS = { min: {{ optional($activity)->min_items ?? 0 }}, max: {{ optional($activity)->max_items ?? 'null' }} };
        console.log('ACTIVITY_RULES:', ACTIVITY_RULES);

        function loadGroceriesFromSurvey(groceries) {
            if (!groceries || groceries.length === 0) return;
            cart = [];
            groceries.forEach(g => {
                const id = parseInt(g.id);
                const storeItem = storeItems.find(i => i.id === id);
                if (!storeItem) return;
                storeItem.quantity = g.quantity;
                cart.push({
                    id: storeItem.id,
                    name: storeItem.name,
                    // the shop's price, which is what checkout charges (with the Intermediate's new prices too)
                    price: parseFloat(storeItem.price),
                    quantity: g.quantity,
                    image: storeItem.image,
                    type: storeItem.type,
                    category: storeItem.category
                });
            });
            updateDisplay();
            renderItems();
        }

        // a number the way the student's language writes it, with cents only when there are some (App\Support\Money)
        const MONEY = @json(\App\Support\Money::style());
        function formatZed(amount) {
            const [whole, cents] = Number(amount).toFixed(2).split('.');
            return whole.replace(/\B(?=(\d{3})+(?!\d))/g, MONEY.thou) + (cents === '00' ? '' : MONEY.dec + cents);
        }
        function zeds(amount) {
            return MONEY.before ? 'Ƶ ' + formatZed(amount) : formatZed(amount) + '\u00A0Ƶ';
        }


        const INITIAL_BALANCE = {{ $lastBalance }};
        let storeItems = @json($storeItems);
        let cart = [];
        let totalSpent = 0;
        let currentView = 'list';
        let cartLoadedFromServer = false;

        // ── Save Cart ─────────────────────────────────────────
        function saveCartToServer() {
            fetch('/cart/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ cart, store_type: STORE_TYPE })
            });
        }

        // ── View Toggle ───────────────────────────────────────
        function switchView(view) {
            currentView = view;
            const container = document.getElementById('itemsContainer');
            if (view === 'grid') {
                container.classList.remove('list-view');
                container.classList.add('grid-view');
                document.getElementById('btnGrid').classList.add('active');
                document.getElementById('btnList').classList.remove('active');
            } else {
                container.classList.remove('grid-view');
                container.classList.add('list-view');
                document.getElementById('btnList').classList.add('active');
                document.getElementById('btnGrid').classList.remove('active');
            }
            renderItems();
        }

        // ── Render Items ──────────────────────────────────────
        function renderItems() {
            const container = document.getElementById('itemsContainer');
            container.innerHTML = '';
            storeItems.forEach(item => {
                const itemCard = document.createElement('div');
                itemCard.className = 'item-card';
                if (currentView === 'list') {
                    itemCard.innerHTML = `
                        <div class="item-left">
                            <img src="${item.image}" alt="${item.name}"
                                style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
                            <span>
                                <span class="item-name">${item.name}</span>
                                ${item.unit_note ? `<span class="item-unit">${item.unit_note}</span>` : ''}
                            </span>
                        </div>
                        <div class="item-right" style="display:flex; align-items:center;">
                            <span class="item-price">${item.price_text}</span>
                            <div class="item-controls">
                                <button class="btn-mini btn-minus" onclick="removeltem(${item.id})">-</button>
                                <span class="qty-badge" id="qty-${item.id}">${item.quantity}</span>
                                <button class="btn-mini btn-plus" onclick="addItem(${item.id})">+</button>
                            </div>
                        </div>
                    `;
                } else {
                    itemCard.innerHTML = `
                        <img src="${item.image}" alt="${item.name}"
                            style="width:100%;height:auto;object-fit:cover;border-radius:6px;">
                        <div class="item-name">${item.name}</div>
                        <div class="item-price">${item.price_text}</div>
                        ${item.unit_note ? `<div class="item-unit">${item.unit_note}</div>` : ''}
                        <div class="item-controls" style="justify-content:center; margin-top:10px;">
                            <button class="btn-mini btn-minus" onclick="removeltem(${item.id})">-</button>
                            <span class="qty-badge" id="qty-${item.id}">${item.quantity}</span>
                            <button class="btn-mini btn-plus" onclick="addItem(${item.id})">+</button>
                        </div>
                    `;
                }
                container.appendChild(itemCard);
            });
        }

        // ── Add Item ──────────────────────────────────────────
        function addItem(itemId) {
            const item = storeItems.find(i => i.id === itemId);
            // on the shopping list? if not, say why (spendingActivities/_list-mode)
            if (window.ZV_LIST) {
                const verdict = zvListTry(item, cart);
                if (!verdict.ok) { showValidationBar(verdict.message, 'error'); return; }
            }
            const totalItems = cart.reduce((sum, i) => sum + i.quantity, 0);
            /*if (totalItems >= ACTIVITY_RULES.maxItems) {
                showValidationBar(`❌ Maximum ${ACTIVITY_RULES.maxItems} items allowed for this activity.`, 'error');
                return;
            }*/
            item.quantity++;
            const cartItem = cart.find(i => i.id === itemId);
            if (cartItem) {
                cartItem.quantity++;
            } else {
                cart.push({ ...item });
            }
            updateDisplay();
        }

        // ── Remove Item ───────────────────────────────────────
        function removeltem(itemId) {
            const item = storeItems.find(i => i.id === itemId);
            if (item.quantity > 0) {
                item.quantity--;
                const cartItem = cart.find(i => i.id === itemId);
                if (cartItem) {
                    cartItem.quantity--;
                    if (cartItem.quantity === 0) {
                        cart = cart.filter(i => i.id !== itemId);
                    }
                }
            }
            updateDisplay();
        }

        // ── Remove Completely ─────────────────────────────────
        function removeCartItemCompletely(itemId) {
            const item = storeItems.find(i => i.id === itemId);
            item.quantity = 0;
            cart = cart.filter(i => i.id !== itemId);
            updateDisplay();
        }

        // ── Validation Bar ────────────────────────────────────
        // ✅ FIX: Use the bar already in DOM — no dynamic createElement needed
        function showValidationBar(message, type = 'info') {
            const bar = document.getElementById('validationBar');
            if (!bar) return;

            const styles = {
                error: { bg: '#fee2e2', color: '#ef4444', border: '1px solid #fca5a5' },
                warning: { bg: '#fff7ed', color: '#d97706', border: '1px solid #fcd34d' },
                success: { bg: '#d1fae5', color: '#059669', border: '1px solid #6ee7b7' },
                info: { bg: '#eff6ff', color: '#2563eb', border: '1px solid #93c5fd' },
            };

            const s = styles[type] || styles.info;
            bar.style.background = s.bg;
            bar.style.color = s.color;
            bar.style.border = s.border;
            bar.style.padding = '10px 14px';
            bar.style.borderRadius = '8px';
            bar.style.fontSize = '13px';
            bar.style.fontWeight = '600';
            bar.style.marginBottom = '12px';
            bar.style.display = 'block'; // ✅ Always set display:block here
            bar.textContent = message;
        }

        function hideValidationBar() {
            const bar = document.getElementById('validationBar');
            if (bar) bar.style.display = 'none';
        }

        // ── Real-time Budget Feedback ─────────────────────────
        function renderBudgetFeedback() {
            if (window.ZV_LIST) {
                const state = zvListRender(cart, totalSpent);
                showValidationBar(state.message, state.type);
                const pay = document.getElementById('payButton');
                if (pay) pay.disabled = !state.canPay;
                return;
            }
            if (cart.length === 0) { hideValidationBar(); return; }

            const totalItems = cart.reduce((sum, i) => sum + i.quantity, 0);

            /*if (totalItems < ACTIVITY_RULES.minItems) {
                const needed = ACTIVITY_RULES.minItems - totalItems;
                showValidationBar(
                    `🛒 Add ${needed} more item${needed > 1 ? 's' : ''}. Need ${ACTIVITY_RULES.minItems}–${ACTIVITY_RULES.maxItems} items. You have ${totalItems}.`,
                    'info'
                );
                return;
            }*/
            if (totalSpent < ACTIVITY_RULES.minZeds) {
                showValidationBar(
                    t(T.spend_more, { min: ACTIVITY_RULES.minZeds, spent: formatZed(totalSpent) }),
                    'warning'
                );
                return;
            }
            if (totalSpent > ACTIVITY_RULES.maxZeds) {
                showValidationBar(
                    t(T.over_limit, { max: ACTIVITY_RULES.maxZeds, spent: formatZed(totalSpent) }),
                    'error'
                );
                return;
            }
            showValidationBar(
                t(T.looking_good, { items: totalItems, spent: formatZed(totalSpent), min: ACTIVITY_RULES.minZeds, max: ACTIVITY_RULES.maxZeds }),
                'success'
            );
        }

        // ── Update Display ────────────────────────────────────
        function updateDisplay() {
            storeItems.forEach(item => {
                const el = document.getElementById(`qty-${item.id}`);
                if (el) el.textContent = item.quantity;
            });

            totalSpent = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

            document.getElementById('sidebarBalance').textContent = formatZed(INITIAL_BALANCE - totalSpent);
            document.getElementById('checkoutTotal').textContent = zeds(totalSpent);

            // items in the cart, against the task's range: green once it's right
            const countEl = document.getElementById('cartItemCount');
            if (countEl && window.ZV_LIST) {
                countEl.textContent = totalItems;
            } else if (countEl) {
                const range = TASK_ITEMS.max ? `${TASK_ITEMS.min}–${TASK_ITEMS.max}` : `${TASK_ITEMS.min}+`;
                const inRange = totalItems >= TASK_ITEMS.min && (!TASK_ITEMS.max || totalItems <= TASK_ITEMS.max);
                countEl.textContent = `${totalItems} / ${range}`;
                countEl.style.color = totalItems === 0 ? '' : (inRange ? '#059669' : '#b45309');
                countEl.style.fontWeight = '700';
            }

            //const counterEl = document.getElementById('itemCounter');
            //counterEl.textContent = `${totalItems}/${ACTIVITY_RULES.maxItems}`;
            //counterEl.style.display = 'inline-block';

            /*if (totalItems >= ACTIVITY_RULES.minItems && totalItems <= ACTIVITY_RULES.maxItems) {
                counterEl.style.background = '#d1fae5';
                counterEl.style.color      = '#059669';
            } else {
                counterEl.style.background = '#fee2e2';
                counterEl.style.color      = '#ef4444';
            }*/

            document.getElementById('payButton').disabled = cart.length === 0;

            const cartList = document.getElementById('selectedItemsList');
            if (cart.length === 0) {
                cartList.innerHTML = `<div class="empty-cart">${T.cart_empty}</div>`;
            } else {
                cartList.innerHTML = cart.map(item => `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <img src="${item.image}" alt="${item.name}"
                                style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
                            <div class="cart-item-text">
                                <span class="cart-item-name">${item.name}</span>
                                <span class="cart-item-sub">${item.qty_unit ? item.quantity + ' ' + item.qty_unit : t(T.qty, { n: item.quantity })}</span>
                            </div>
                        </div>
                        <div class="cart-item-actions">
                            <div class="cart-item-price">${zeds(item.price * item.quantity)}</div>
                            <button class="btn-remove-cart" onclick="removeCartItemCompletely(${item.id})" title="${T.remove_item}">×</button>
                        </div>
                    </div>
                `).join('');
            }

            if (cartLoadedFromServer) {
                saveCartToServer();
            }

            renderBudgetFeedback();
        }
        const npos = @json($npos);
        // ── Shipping Address ──────────────────────────────────
        function updateShippingAddress() {
            const type = document.getElementById('shippingType').value;
            const display = document.getElementById('addressDisplay');
            if (type === 'self') {
                display.innerHTML = T.own_address;
            } else if (type === 'classmate') {
                display.innerHTML = '';
                const select = document.getElementById('classmateSelect');
                select.style.display = 'block';
                display.appendChild(select);
            } else if (type === 'npo') {
                //display.innerHTML = '<select class="form-control"><option>Animal Shelter</option><option>Senior Care Home</option><option>Food Bank</option></select>';
                let options = `<option value="">${T.select_npo}</option>`;

                npos.forEach(npo => {
                    options += `<option value="${npo.id}">${npo.name}</option>`;
                });

                display.innerHTML = `
                    <select class="form-control" id="npoSelect">
                        ${options}
                    </select>
                `;

            } else if (type === 'discretionary') {
                display.innerHTML = T.own_address;
            }
        }

        // ── Process Payment ───────────────────────────────────
        function processPayment() {
            const pin = document.getElementById('pinInput').value;

            if (pin.length !== 4) {
                alert(T.enter_pin_alert);
                return;
            }

            const totalItems = cart.reduce((sum, i) => sum + i.quantity, 0);
            const errors = [];

            /*if (totalItems < ACTIVITY_RULES.minItems) {
                errors.push(`❌ Need at least ${ACTIVITY_RULES.minItems} items. You have ${totalItems}.`);
            }

            if (totalItems > ACTIVITY_RULES.maxItems) {
                errors.push(`❌ Maximum ${ACTIVITY_RULES.maxItems} items allowed. You have ${totalItems}.`);
            }*/

            if (window.ZV_LIST) {
                const state = zvListRender(cart, totalSpent);
                if (!state.canPay) errors.push(state.message);
            } else {
                if (totalSpent < ACTIVITY_RULES.minZeds) {
                    errors.push(t(T.min_spend_error, { min: ACTIVITY_RULES.minZeds, spent: formatZed(totalSpent) }));
                }

                if (totalSpent > ACTIVITY_RULES.maxZeds) {
                    errors.push(t(T.max_spend_error, { max: ACTIVITY_RULES.maxZeds, spent: formatZed(totalSpent) }));
                }
            }

            // ❌ STOP if validation fails
            if (errors.length) {
                alert(T.cannot_checkout + "\n\n" + errors.join('\n'));
                return;
            }

            // ✅ ONLY runs if validation passes
            fetch('/order/placeActivity', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    pin: pin,
                    cart: cart,
                    total: totalSpent,
                    catalog: 'supermarkets',
                    activity_id: @json($activity->id ?? null),
                    pay_with: window.zvPayWith ? zvPayWith() : 'account',
                    ...zvShipping()
                })
            })
                .then(res => res.json())
                .then(res => {
                    if (!res.status) {
                        alert(res.message);
                        return;
                    }

                    // paid with the credit card: what is left on it (partials/pay-with)
                    document.getElementById('deliveryMessage').innerHTML = ((window.zvPaidWith && zvPaidWith(res)) || t(T.payment_done, { amount: res.total_text, balance: res.balance_text }))
                        + (res.list_message ? '<br><strong>' + res.list_message + '</strong>' : '') + zvReceiptLink(res);

                    document.getElementById('overlay').classList.add('show');
                    resetCart();
                })
                .catch(() => {
                    alert(T.payment_error);
                });
        }

        // ── Close Success ─────────────────────────────────────
        function closeSuccessMessage() {
            document.getElementById('overlay').classList.remove('show');
            if (window.ZV_LIST) location.reload(); // the list as it is now
        }

        // ── Reset Cart ────────────────────────────────────────
        function resetCart() {
            cart = [];
            storeItems.forEach(i => i.quantity = 0);
            document.getElementById('pinInput').value = '';
            updateDisplay();
            renderItems();
            fetch('/cart/clear?store_type=supermarket', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
        }

        // ── Initialize ────────────────────────────────────────
        renderItems();
        updateDisplay();

        document.addEventListener('DOMContentLoaded', () => {
            // ✅ FIX: Bind payButton via addEventListener — onclick on disabled button was bypassing validation
            document.getElementById('payButton')
                .addEventListener('click', processPayment);

            // Load saved cart
            // not with a shopping list: the basket starts empty
            if (!window.ZV_LIST) fetch('/cart/get?store_type=supermarket')
                .then(res => res.json())
                .then(data => {
                    if (!data.cart || data.cart.length === 0) {
                        cartLoadedFromServer = true;
                        return;
                    }
                    cart = data.cart;
                    storeItems.forEach(item => {
                        const saved = cart.find(c => c.id === item.id);
                        item.quantity = saved ? saved.quantity : 0;
                    });
                    cartLoadedFromServer = true;
                    updateDisplay();
                    renderItems();
                });
        });
        document.addEventListener('DOMContentLoaded', function () {
            updateShippingAddress(); // 🔥 this sets correct default
        });
    </script>
@endpush