<x-guest-layout>
    <style>
        @keyframes soft-blink {
            0%, 100% {
                box-shadow: 0 0 15px #00ff88, 0 0 30px #00ff88;
            }
            50% {
                box-shadow: 0 0 5px #00ff88, 0 0 10px #00ff88;
            }
        }

        body {
            background-color: #0b2e13; /* Hijau tua */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #ccffcc;
            animation: soft-blink 6s infinite alternate;
        }

        .auth-box {
            background-color: rgba(11, 46, 19, 0.92);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 0 30px #00ff88, inset 0 0 20px rgba(0, 255, 136, 0.2);
            max-width: 500px;
            margin: 60px auto;
            animation: soft-blink 4s infinite ease-in-out;
            border: 1px solid #00ff88;
        }

        h2, .text-sm {
            text-align: center;
            color: #90ee90;
            text-shadow: 0 0 10px #00ff88;
        }

        label {
            color: #ccffcc;
            text-shadow: 0 0 5px #00ff88;
            font-weight: bold;
        }

        input[type="email"] {
            background-color: rgba(0, 61, 31, 0.85);
            color: #ccffcc;
            border: 1px solid #00ff88;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            box-shadow: 0 0 8px #00ff88;
            transition: 0.3s ease;
        }

        input[type="email"]:focus {
            outline: none;
            box-shadow: 0 0 15px #00ff88, inset 0 0 5px #00ff88;
            background-color: rgba(0, 61, 31, 1);
        }

        .mt-2 {
            color: #ff8080;
            font-size: 0.9rem;
        }

        button, .login-button, .primary-button, x-primary-button {
            background-color: #006633;
            color: #ccffcc;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            box-shadow: 0 0 15px #00ff88;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: all 0.3s ease;
            animation: soft-blink 5s infinite ease-in-out;
        }

        button:hover, .login-button:hover, .primary-button:hover, x-primary-button:hover {
            background-color: #00cc66;
            transform: scale(1.05);
            box-shadow: 0 0 25px #00ff88;
        }

        .flex.items-center.justify-end.mt-4 {
            margin-top: 30px;
            text-align: center;
            justify-content: center;
        }
    </style>

    <div class="auth-box">
        <div class="mb-4 text-sm">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Email Password Reset Link') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
