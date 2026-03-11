<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mot de passe oublié — Sore Sports Management</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-new-SSM.png') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Barlow+Condensed:700|Poppins:300,400,600,700&display=swap');

        :root {
            --navy: #0D1B2E;
            --navy-light: #162942;
            --orange: #F58220;
            --orange-dark: #cc6a1a;
            --white: #FFFFFF;
            --primary-gradient: linear-gradient(135deg, var(--navy) 0%, var(--orange) 100%);
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--navy);
            overflow: hidden;
            position: relative;
        }

        .forgot-container {
            background: rgba(255, 255, 255, 0.98);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 450px;
            z-index: 10;
            text-align: center;
        }

        .logo-container {
            margin-bottom: 30px;
        }

        .logo-container img {
            max-width: 160px;
        }

        h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.8rem;
            color: var(--navy);
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        p {
            font-size: 0.9rem;
            color: #555;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #f9f9f9;
            box-sizing: border-box;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--orange);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(245, 130, 32, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--orange);
            color: white;
            border: none;
            border-radius: 4px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
        }

        button:hover {
            background: var(--orange-dark);
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: var(--navy);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .back-link:hover {
            color: var(--orange);
        }

        .status-msg {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }

        .error-msg {
            color: #721c24;
            background-color: #f8d7da;
            padding: 8px;
            border-radius: 4px;
            margin-top: -15px;
            margin-bottom: 15px;
            font-size: 0.8rem;
        }
        
        #canvas1 {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
    </style>
</head>
<body>
    <canvas id="canvas1"></canvas>

    <div class="forgot-container">
        <div class="logo-container">
            <a href="/">
                <img src="{{ asset('images/logo-new-SSM.png') }}" alt="SSM Logo">
            </a>
        </div>

        <h1>Mot de passe oublié ?</h1>
        
        @if (session('status'))
            <div class="status-msg">
                {{ session('status') }}
            </div>
        @endif

        <p>Pas de soucis. Indiquez-nous votre adresse e-mail et nous vous enverrons un lien de réinitialisation.</p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <input type="email" name="email" placeholder="Votre adresse e-mail" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror

            <button type="submit">Envoyer le lien</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Retour à la connexion
        </a>
    </div>

    <script>
        // Particle background logic (simplified from login)
        const canvas = document.getElementById("canvas1");
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        let particlesArray = [];

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 1;
                this.speedX = Math.random() * 1 - 0.5;
                this.speedY = Math.random() * 1 - 0.5;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x > canvas.width) this.x = 0;
                if (this.x < 0) this.x = canvas.width;
                if (this.y > canvas.height) this.y = 0;
                if (this.y < 0) this.y = canvas.height;
            }
            draw() {
                ctx.fillStyle = 'rgba(245, 130, 32, 0.2)';
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function init() {
            for (let i = 0; i < 100; i++) {
                particlesArray.push(new Particle());
            }
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = 0; i < particlesArray.length; i++) {
                particlesArray[i].update();
                particlesArray[i].draw();
            }
            requestAnimationFrame(animate);
        }

        init();
        animate();
        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    </script>
</body>
</html>
