<?php require_once 'includes/header.php';
if (!isLoggedIn()) {
    redirect('login.php');
}
?>

<style>
    /* Animated Gradient Background */
    .animated-bg {
        background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
    }

    @keyframes gradient {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    /* Floating Shapes */
    .shape {
        position: absolute;
        filter: blur(50px);
        opacity: 0.6;
        animation: float 20s infinite;
        z-index: 0;
    }

    .shape-1 {
        top: -10%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: #ffecd2;
        border-radius: 50%;
        animation-delay: 0s;
    }

    .shape-2 {
        bottom: -20%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: #fcb69f;
        border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        animation-delay: -5s;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
        }

        50% {
            transform: translateY(-20px) rotate(10deg);
        }
    }
</style>

<div class="relative min-h-[calc(100vh-64px)] bg-gray-50 dark:bg-gray-900 overflow-hidden py-12">
    <!-- Background Animation Layer -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div
            class="absolute inset-0 bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 opacity-80">
        </div>
        <div class="shape shape-1 bg-blue-200 dark:bg-blue-900"></div>
        <div class="shape shape-2 bg-purple-200 dark:bg-purple-900"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 container mx-auto max-w-4xl px-4">
        <h1 class="text-3xl font-bold mb-8 text-gray-800 dark:text-gray-100">Checkout</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Left Column: Shipping & Payment Form -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                <form id="checkout-form">
                    <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">Shipping Information</h2>

                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Full Address</label>
                        <textarea id="address"
                            class="w-full border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-primary transition"
                            rows="3" placeholder="Enter your full street address, city, and zip code"
                            required></textarea>
                    </div>

                    <h2 class="text-xl font-bold mb-4 mt-8 text-gray-800 dark:text-gray-100">Payment Method</h2>
                    <div class="space-y-3 mb-8">
                        <label
                            class="flex items-center space-x-3 p-4 border dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                            onclick="togglePaymentMethod('card')">
                            <input type="radio" name="payment" value="card" checked
                                class="text-primary w-5 h-5 focus:ring-primary">
                            <div class="flex-1">
                                <span class="font-bold text-gray-800 dark:text-gray-200">Credit / Debit Card</span>
                                <div class="flex space-x-2 mt-1 text-gray-400">
                                    <i class="fab fa-cc-visa text-xl"></i>
                                    <i class="fab fa-cc-mastercard text-xl"></i>
                                    <i class="fab fa-cc-amex text-xl"></i>
                                </div>
                            </div>
                        </label>

                        <label
                            class="flex items-center space-x-3 p-4 border dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                            onclick="togglePaymentMethod('cod')">
                            <input type="radio" name="payment" value="cod"
                                class="text-primary w-5 h-5 focus:ring-primary">
                            <span class="font-bold text-gray-800 dark:text-gray-200">
                                <i class="fas fa-money-bill-wave mr-2 text-green-500"></i> Cash on Delivery
                            </span>
                        </label>
                    </div>

                    <!-- Credit Card Form (Hidden for COD) -->
                    <div id="card-form" class="space-y-4 mb-8">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Card
                                Number</label>
                            <div class="relative">
                                <input type="text" id="card-number"
                                    class="w-full pl-10 pr-4 py-3 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                    placeholder="0000 0000 0000 0000" maxlength="19">
                                <i class="fas fa-credit-card absolute left-3 top-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Expiration</label>
                                <input type="text" id="card-expiry"
                                    class="w-full px-4 py-3 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                    placeholder="MM / YY" maxlength="5">
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">CVC</label>
                                <div class="relative">
                                    <input type="text" id="card-cvc"
                                        class="w-full px-4 py-3 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                        placeholder="123" maxlength="3">
                                    <i class="fas fa-lock absolute right-3 top-3.5 text-gray-400 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Cardholder
                                Name</label>
                            <input type="text" id="card-name"
                                class="w-full px-4 py-3 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                placeholder="ARFAT PANCHBHAI">
                        </div>
                    </div>

                    <div class="border-t dark:border-gray-700 pt-6">
                        <div class="flex justify-between text-xl font-bold mb-6 text-gray-800 dark:text-white">
                            <span>Total Amount</span>
                            <span id="checkout-total">Loading...</span>
                        </div>

                        <button type="submit" id="pay-btn"
                            class="w-full bg-primary hover:bg-blue-600 text-white py-4 rounded-lg font-bold text-lg shadow-lg hover:shadow-xl transition-all flex items-center justify-center space-x-2">
                            <span>Place Order</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                        <p class="text-center text-xs text-gray-400 mt-4">
                            <i class="fas fa-shield-alt mr-1"></i> Secure 256-bit SSL Encrypted Payment
                        </p>
                    </div>
                </form>
            </div>

            <!-- Right Column: Order Summary & Card Preview -->
            <div class="space-y-8">
                <!-- Visual Credit Card -->
                <div id="card-preview" class="hidden md:block perspective-1000">
                    <!-- Front -->
                    <div
                        class="relative h-56 w-full rounded-2xl bg-gradient-to-br from-gray-900 to-gray-800 text-white shadow-2xl p-6 transition-transform transform hover:scale-105 duration-300">
                        <!-- Chip -->
                        <div
                            class="w-12 h-10 bg-yellow-400 bg-opacity-80 rounded-md mb-6 flex items-center justify-center">
                            <div class="w-8 h-px bg-yellow-600 opacity-50"></div>
                            <div class="w-px h-6 bg-yellow-600 opacity-50 absolute"></div>
                        </div>

                        <!-- Card Number -->
                        <div class="text-2xl font-mono tracking-widest mb-6" id="preview-number">#### #### #### ####
                        </div>

                        <div class="flex justify-between items-end">
                            <div>
                                <div class="text-xs text-gray-300 mb-1">Card Holder</div>
                                <div class="font-bold tracking-wider uppercase" id="preview-name">ARFAT PANCHBHAI</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-300 mb-1">Expires</div>
                                <div class="font-bold tracking-wider" id="preview-expiry">MM/YY</div>
                            </div>
                        </div>

                        <!-- Logo Overlay -->
                        <div class="absolute bottom-6 right-6 opacity-50 text-4xl">
                            <i class="fab fa-cc-visa"></i>
                        </div>

                        <!-- Shine Effect -->
                        <div
                            class="absolute inset-0 bg-gradient-to-tr from-white to-transparent opacity-10 rounded-2xl pointer-events-none">
                        </div>
                    </div>
                </div>

                <!-- Order Summary (Mini) -->
                <div
                    class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg border border-dashed border-gray-300 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-700 dark:text-gray-300 mb-4">You're Buying</h3>
                    <div id="mini-cart-items" class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <!-- Populated by JS -->
                        <div class="animate-pulse h-4 bg-gray-200 rounded w-3/4"></div>
                        <div class="animate-pulse h-4 bg-gray-200 rounded w-1/2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePaymentMethod(method) {
        const cardForm = document.getElementById('card-form');
        const cardPreview = document.getElementById('card-preview');

        if (method === 'card') {
            cardForm.classList.remove('hidden');
            if (cardPreview) cardPreview.classList.remove('opacity-50', 'blur-sm');
        } else {
            cardForm.classList.add('hidden');
            if (cardPreview) cardPreview.classList.add('opacity-50', 'blur-sm');
        }
    }

    // Input Formatting & Preview Updates
    document.addEventListener('DOMContentLoaded', async () => {
        // Init total load
        loadCartData();

        // Card Inputs
        const inputs = {
            number: document.getElementById('card-number'),
            expiry: document.getElementById('card-expiry'),
            name: document.getElementById('card-name'),
            cvc: document.getElementById('card-cvc')
        };

        const previews = {
            number: document.getElementById('preview-number'),
            expiry: document.getElementById('preview-expiry'),
            name: document.getElementById('preview-name')
        };

        // Format Number: 0000 0000 0000 0000
        inputs.number.addEventListener('input', (e) => {
            let val = e.target.value.replace(/\D/g, '').substring(0, 16);
            val = val.match(/.{1,4}/g)?.join(' ') || val;
            e.target.value = val;

            // Preview
            previews.number.textContent = val || '#### #### #### ####';
        });

        // Format Date: MM/YY
        inputs.expiry.addEventListener('input', (e) => {
            let val = e.target.value.replace(/\D/g, '').substring(0, 4);
            if (val.length >= 3) {
                val = val.substring(0, 2) + '/' + val.substring(2);
            }
            e.target.value = val;
            previews.expiry.textContent = val || 'MM/YY';
        });

        inputs.name.addEventListener('input', (e) => {
            previews.name.textContent = e.target.value || 'ARFAT PANCHBHAI';
        });
    });

    async function loadCartData() {
        try {
            const cart = await Api.get('/cart.php');
            document.getElementById('checkout-total').textContent = '$' + Number(cart.total).toFixed(2);

            // Populate Mini Summary
            const container = document.getElementById('mini-cart-items');
            container.innerHTML = '';

            if (cart.count === 0) {
                alert('Cart is empty!');
                window.location.href = 'shop.php';
                return;
            }

            cart.items.forEach(item => {
                const div = document.createElement('div');
                div.className = 'flex justify-between';
                div.innerHTML = `<span>${item.name} <span class="text-xs">x${item.quantity}</span></span> <span>$${(item.price * item.quantity).toFixed(2)}</span>`;
                container.appendChild(div);
            });

        } catch (e) {
            console.error(e);
        }
    }

    document.getElementById('checkout-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('pay-btn');
        const payment = document.querySelector('input[name="payment"]:checked').value;
        const address = document.getElementById('address').value;

        // Simple Validation
        if (!address.trim()) {
            showToast('Please enter your address', 'error');
            return;
        }

        if (payment === 'card') {
            const num = document.getElementById('card-number').value.replace(/\s/g, '');
            const expiry = document.getElementById('card-expiry').value;
            const cvc = document.getElementById('card-cvc').value;
            const name = document.getElementById('card-name').value;

            if (num.length < 16) {
                showToast('Invalid card detail: Card Number must be 16 digits', 'error');
                return;
            }
            if (!/^\d{2}\/\d{2}$/.test(expiry)) {
                showToast('Invalid card detail: Card Expiration format must be MM/YY', 'error');
                return;
            }
            const [month, year] = expiry.split('/');
            if (parseInt(month) < 1 || parseInt(month) > 12) {
                showToast('Invalid card detail: Card Expiration month must be between 01 and 12', 'error');
                return;
            }
            if (cvc.length < 3) {
                showToast('Invalid card detail: Card CVC must be 3 digits', 'error');
                return;
            }
            if (!name.trim()) {
                showToast('Invalid card detail: Cardholder Name is required', 'error');
                return;
            }
        }

        // Start Processing
        btn.disabled = true;
        btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Processing Payment...`;

        // Simulate Grid/Bank Delay
        if (payment === 'card') {
            await new Promise(r => setTimeout(r, 2000)); // 2 sec fake delay
        }

        try {
            const res = await Api.post('/orders.php', {
                address: address,
                payment_method: payment
            });

            btn.classList.remove('bg-primary', 'hover:bg-blue-600');
            btn.classList.add('bg-green-500', 'hover:bg-green-600');
            btn.innerHTML = `<i class="fas fa-check"></i> Payment Success!`;

            showToast('Order Placed Successfully!');

            setTimeout(() => {
                window.location.href = 'account.php';
            }, 1500);

        } catch (err) {
            showToast(err.message || 'Payment Failed', 'error');
            btn.disabled = false;
            btn.innerHTML = `<span>Place Order</span> <i class="fas fa-arrow-right"></i>`;
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>