<?php require_once 'includes/header.php'; ?>

<style>
    .animated-bg {
        background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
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

    .shape {
        position: absolute;
        filter: blur(50px);
        opacity: 0.8;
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
   
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-indigo-100"></div>
        <div class="shape shape-1 bg-blue-200"></div>
        <div class="shape shape-2 bg-purple-200"></div>
    </div>

    <div
        class="max-w-4xl w-full space-y-8 bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl overflow-hidden flex z-10 border border-white/50">

        
        <div class="hidden md:block w-1/2 animated-bg relative">
            <div class="absolute inset-0 bg-black/10 flex flex-col justify-end p-8 text-white z-10">
                <h2 class="text-3xl font-bold mb-2">Welcome Back!</h2>
                <p class="text-gray-100">Discover the latest trends in fashion and electronics.</p>
            </div>

            <
            <div class="absolute top-10 right-10 w-20 h-20 bg-white/20 rounded-full blur-xl animate-pulse"></div>
            <div class="absolute bottom-20 left-10 w-32 h-32 bg-white/20 rounded-full blur-xl animate-pulse"
                style="animation-delay: 1s"></div>
        </div>

        
        <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <div class="text-center mb-8">
                <div class="inline-block p-3 rounded-full bg-blue-50 text-primary mb-4">
                    <i class="fas fa-user-circle text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Member Login</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Or <a href="register.php" class="font-medium text-primary hover:text-blue-500 transition">start your
                        14-day free trial</a>
                </p>
            </div>

            <form class="space-y-6" id="login-form">
                <div class="space-y-4">
                   
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="appearance-none block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition sm:text-sm bg-gray-50 focus:bg-white"
                            placeholder="Email address">
                    </div>

                   
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="appearance-none block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition sm:text-sm bg-gray-50 focus:bg-white"
                            placeholder="Password">

                      
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer"
                            onclick="togglePassword()">
                            <i class="fas fa-eye text-gray-400 hover:text-gray-600 transition" id="eye-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox"
                            class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                            Remember me
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-primary hover:text-blue-500 hover:underline">
                            Forgot your password?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit" id="submit-btn"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transform transition hover:-translate-y-0.5 shadow-md">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-sign-in-alt text-blue-300 group-hover:text-blue-100 transition"></i>
                        </span>
                        Sign in
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');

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

    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('submit-btn');
        const formContainer = document.querySelector('.max-w-4xl'); // The card

        // Loading State
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<i class="fas fa-circle-notch fa-spin mr-2"></i> Signing in...`;
        btn.classList.add('opacity-75', 'cursor-not-allowed');

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const res = await Api.post('/auth.php?action=login', { email, password });

            btn.innerHTML = `<i class="fas fa-check mr-2"></i> Success!`;
            btn.classList.remove('from-blue-500', 'to-blue-600');
            btn.classList.add('from-green-500', 'to-green-600');

            showToast('Welcome back, ' + res.user.name + '!', 'success');

            setTimeout(() => {
                if (res.user.role === 'admin') {
                    window.location.href = 'admin/index.php';
                } else {
                    window.location.href = 'index.php';
                }
            }, 800);

        } catch (err) {
          
            showToast(err.message, 'error');
            btn.disabled = false;
            btn.innerHTML = originalContent;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');

           
            formContainer.classList.add('shake');
            document.getElementById('password').value = '';
            setTimeout(() => formContainer.classList.remove('shake'), 500);
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>