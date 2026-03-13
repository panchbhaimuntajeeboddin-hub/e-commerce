<?php require_once 'includes/header.php'; ?>

<style>
    /* Animated Gradient Background */
    .animated-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        background-size: 200% 200%;
        animation: gradient 10s ease infinite;
        position: relative;
        overflow: hidden;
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

    .shake {
        animation: shake 0.5s cubic-bezier(.36, .07, .19, .97) both;
    }

    @keyframes shake {

        10%,
        90% {
            transform: translate3d(-1px, 0, 0);
        }

        20%,
        80% {
            transform: translate3d(2px, 0, 0);
        }

        30%,
        50%,
        70% {
            transform: translate3d(-4px, 0, 0);
        }

        40%,
        60% {
            transform: translate3d(4px, 0, 0);
        }
    }
</style>

<div
    class="min-h-[calc(100vh-64px)] flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Page Background decorations -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-tl from-purple-50 to-pink-50"></div>
        <div
            class="absolute top-[-10%] right-[-5%] w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob">
        </div>
        <div
            class="absolute top-[-10%] left-[-5%] w-72 h-72 bg-yellow-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute bottom-[-20%] left-[20%] w-72 h-72 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000">
        </div>
    </div>

    <style>
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>

    <div
        class="max-w-4xl w-full space-y-8 bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl overflow-hidden flex flex-row-reverse z-10 border border-white/50">

        <!-- Decoration Image Side -->
        <div class="hidden md:block w-1/2 animated-bg relative">
            <div class="absolute inset-0 bg-black/10 flex flex-col justify-end p-8 text-white z-10">
                <h2 class="text-3xl font-bold mb-2">Join E-Shop Today</h2>
                <p class="text-gray-100">Create an account to unlock exclusive deals and faster checkout.</p>
            </div>

            <!-- Floating Particles -->
            <div class="absolute w-full h-full top-0 left-0 overflow-hidden">
                <div class="absolute top-[20%] left-[20%] w-4 h-4 bg-white rounded-full opacity-50 animate-ping"></div>
                <div class="absolute top-[60%] right-[30%] w-6 h-6 bg-white rounded-full opacity-30 animate-pulse">
                </div>
            </div>
        </div>

        <!-- Form Side -->
        <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <div class="text-center mb-8">
                <div class="inline-block p-3 rounded-full bg-blue-50 text-primary mb-4">
                    <i class="fas fa-user-plus text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Create Account</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Already have an account? <a href="login.php"
                        class="font-medium text-primary hover:text-blue-500 transition">Sign in instead</a>
                </p>
            </div>

            <form class="space-y-6" id="register-form">
                <div class="space-y-4">
                    <!-- Name Input -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input id="name" name="name" type="text" required
                            class="appearance-none block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition sm:text-sm bg-gray-50 focus:bg-white"
                            placeholder="Full Name">
                    </div>

                    <!-- Email Input -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="appearance-none block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition sm:text-sm bg-gray-50 focus:bg-white"
                            placeholder="Email address">
                    </div>

                    <!-- Mobile Number Input -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-phone text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input id="mobile" name="mobile" type="tel" required
                            class="appearance-none block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition sm:text-sm bg-gray-50 focus:bg-white"
                            placeholder="Mobile Number">
                    </div>

                    <!-- Password Input -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="new-password" required
                            minlength="6"
                            class="appearance-none block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition sm:text-sm bg-gray-50 focus:bg-white"
                            placeholder="Password (min 6 chars)">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer"
                            onclick="togglePassword('password', 'eye-icon')">
                            <i class="fas fa-eye text-gray-400 hover:text-gray-600 transition" id="eye-icon"></i>
                        </div>
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input id="confirm_password" name="confirm_password" type="password" required minlength="6"
                            class="appearance-none block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition sm:text-sm bg-gray-50 focus:bg-white"
                            placeholder="Confirm Password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer"
                            onclick="togglePassword('confirm_password', 'eye-icon-confirm')">
                            <i class="fas fa-eye text-gray-400 hover:text-gray-600 transition"
                                id="eye-icon-confirm"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center text-sm">
                    <input id="terms" name="terms" type="checkbox" required
                        class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                    <label for="terms" class="ml-2 block text-gray-900">
                        I agree to the <a href="#" class="text-primary hover:underline">Terms of Service</a> and <a
                            href="#" class="text-primary hover:underline">Privacy Policy</a>
                    </label>
                </div>

                <div>
                    <button type="submit" id="submit-btn"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transform transition hover:-translate-y-0.5 shadow-md">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-user-check text-blue-300 group-hover:text-blue-100 transition"></i>
                        </span>
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    document.getElementById('register-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('submit-btn');
        const formContainer = document.querySelector('.max-w-4xl');

        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<i class="fas fa-circle-notch fa-spin mr-2"></i> Creating Account...`;
        btn.classList.add('opacity-75', 'cursor-not-allowed');

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const mobile = document.getElementById('mobile').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const terms = document.getElementById('terms').checked;

        try {
            if (!terms) throw new Error("You must agree to the terms.");
            if (password !== confirmPassword) throw new Error("Passwords do not match.");

            await Api.post('/auth.php?action=register', { name, email, mobile, password });

            btn.innerHTML = `<i class="fas fa-check mr-2"></i> Created!`;
            btn.classList.remove('from-blue-500', 'to-blue-600');
            btn.classList.add('from-green-500', 'to-green-600');

            showToast('Account created successfully! Redirecting...', 'success');

            setTimeout(() => {
                window.location.href = 'login.php';
            }, 1500);

        } catch (err) {
            showToast(err.message, 'error');
            btn.disabled = false;
            btn.innerHTML = originalContent;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');

            formContainer.classList.add('shake');
            document.getElementById('password').value = '';
            document.getElementById('confirm_password').value = '';
            setTimeout(() => formContainer.classList.remove('shake'), 500);
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>