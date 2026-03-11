<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — Sore Sports Management</title>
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
            --gray: #8E9EAB;
            --primary-gradient: linear-gradient(135deg, var(--navy) 0%, var(--orange) 100%);
            --glass-bg: rgba(255, 255, 255, 0.95);
            --glass-border: 1px solid rgba(255, 255, 255, 0.2);
            --glass-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.2);
        }

        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            background: var(--navy);
        }

        h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            margin: 0;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        h1.white-text {
            color: #fff;
        }

        p {
            font-size: 14px;
            font-weight: 300;
            line-height: 20px;
            letter-spacing: 0.5px;
            margin: 20px 0 30px;
            color: #eee;
        }

        span {
            font-size: 12px;
            color: #666;
            margin-bottom: 15px;
        }

        a {
            color: var(--navy);
            font-size: 14px;
            text-decoration: none;
            margin: 15px 0;
            transition: color 0.3s;
        }

        a:hover {
            color: var(--orange);
        }

        /* Modern Button Styling */
        button, .btn-link {
            border-radius: 4px;
            border: none;
            background: var(--orange);
            color: #FFFFFF;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: bold;
            padding: 12px 45px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(245, 130, 32, 0.3);
            display: inline-block;
        }

        button:hover, .btn-link:hover {
            background: var(--orange-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 130, 32, 0.4);
        }

        button:active {
            transform: scale(0.98);
        }

        button:focus {
            outline: none;
        }

        button.ghost {
            background: transparent;
            border: 2px solid #FFFFFF;
            box-shadow: none;
            color: #FFFFFF;
        }
        
        button.ghost:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
        }

        /* Form Styling */
        form {
            background-color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 50px;
            height: 100%;
            text-align: center;
        }

        .logo-container {
            margin-bottom: 20px;
        }
        
        .logo-container img {
            max-width: 140px;
        }

        /* Modern Input Fields */
        input {
            background-color: #f4f7f6;
            border: 1px solid #eee;
            border-radius: 4px;
            padding: 12px 15px;
            margin: 8px 0;
            width: 100%;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--orange);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(245, 130, 32, 0.1);
        }

        input::placeholder {
            color: #aaa;
        }

        /* Main Container */
        .container {
            background: var(--glass-bg);
            box-shadow: var(--glass-shadow);
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            width: 900px;
            max-width: 100%;
            min-height: 580px;
            z-index: 10;
        }

        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-in-container {
            left: 0;
            width: 50%;
            z-index: 2;
        }

        .container.right-panel-active .sign-in-container {
            transform: translateX(100%);
        }

        .sign-up-container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }

        .container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            animation: show 0.6s;
        }

        @keyframes show {
            0%, 49.99% {
                opacity: 0;
                z-index: 1;
            }
            50%, 100% {
                opacity: 1;
                z-index: 5;
            }
        }

        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }

        .overlay {
            background: var(--navy);
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            background-repeat: no-repeat;
            background-size: cover;
            background-position: 0 0;
            color: #FFFFFF;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .container.right-panel-active .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 40px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .overlay-left {
            transform: translateX(-20%);
        }

        .container.right-panel-active .overlay-left {
            transform: translateX(0);
        }

        .overlay-right {
            right: 0;
            transform: translateX(0);
        }

        .container.right-panel-active .overlay-right {
            transform: translateX(20%);
        }

        .social-container {
            margin: 20px 0;
        }

        .social-container a {
            border: 1px solid #DDDDDD;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 5px;
            height: 40px;
            width: 40px;
            transition: 0.3s;
            color: #333;
        }

        .social-container a:hover {
            background-color: var(--orange);
            color: white;
            border-color: var(--orange);
            transform: translateY(-3px);
        }

        /* Particle Overlay */
        #canvas1 {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: -1;
            background: #0D1B2E;
        }
        
        .error-msg {
            color: #e3342f;
            font-size: 12px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .container {
                width: 100%;
                min-height: 100vh;
                border-radius: 0;
            }
            .overlay-container {
                display: none;
            }
            .sign-in-container, .sign-up-container {
                width: 100%;
            }
            .container.right-panel-active .sign-in-container {
                transform: translateX(-100%);
                opacity: 0;
            }
            .container.right-panel-active .sign-up-container {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <a href="{{ url('/') }}" style="position: fixed; top: 20px; left: 20px; z-index: 1000; color: white; background: rgba(0,0,0,0.5); padding: 10px 20px; border-radius: 50px; text-decoration: none; font-size: 0.9rem; font-family: 'Barlow Condensed', sans-serif; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(5px);">
        <i class="fas fa-arrow-left"></i> Retour au site
    </a>

    <div class="container @if(($action ?? null) === 'register' || ($errors->any() && (old('form_type') === 'register' || Request::query('action') === 'register'))) right-panel-active @endif" id="container">
        <!-- Sign Up -->
        <div class="form-container sign-up-container">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="form_type" value="register">
                
                <div class="logo-container">
                    <a href="/">
                        <img src="{{ asset('images/logo-new-SSM.png') }}" alt="SSM Logo">
                    </a>
                </div>
                
                <h1>Créer un compte</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fab fa-google"></i></a>
                    <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <span>ou utilisez votre e-mail pour l'inscription</span>
                
                <input type="text" name="name" placeholder="Nom complet" value="{{ old('name') }}" required />
                @error('name') <div class="error-msg">{{ $message }}</div> @enderror
                
                <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required />
                @error('email', 'register') <div class="error-msg">{{ $message }}</div> @enderror
                
                <input type="password" name="password" placeholder="Mot de passe" required />
                @error('password', 'register') <div class="error-msg">{{ $message }}</div> @enderror
                
                <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required />
                
                <button type="submit" style="margin-top: 20px;">S'inscrire</button>
                
                <a href="#" id="mobileSignIn" style="display: none;">Déjà un compte ? Se connecter</a>
            </form>
        </div>

        <!-- Sign In -->
        <div class="form-container sign-in-container">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="form_type" value="login">

                <div class="logo-container">
                    <a href="/">
                        <img src="{{ asset('images/logo-new-SSM.png') }}" alt="SSM Logo">
                    </a>
                </div>

                <h1>Se connecter</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fab fa-google"></i></a>
                    <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <span>ou utilisez votre compte</span>
                
                <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required autofocus />
                @error('email') <div class="error-msg">{{ $message }}</div> @enderror
                
                <input type="password" name="password" placeholder="Mot de passe" required />
                @error('password') <div class="error-msg">{{ $message }}</div> @enderror
                
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                @endif
                
                <button type="submit">Connexion</button>
                
                <a href="#" id="mobileSignUp" style="display: none;">Pas de compte ? S'inscrire</a>
            </form>
        </div>

        <!-- Overlay -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1 class="white-text">Ravi de vous revoir !</h1>
                    <p>Pour rester connecté avec nous, veuillez vous connecter avec vos informations personnelles</p>
                    <button class="ghost" id="signIn">Se connecter</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1 class="white-text">Salut l'Ami !</h1>
                    <p>Entrez vos coordonnées personnelles et commencez votre voyage avec nous</p>
                    <button class="ghost" id="signUp">S'inscrire</button>
                </div>
            </div>
        </div>
    </div>

    <canvas id="canvas1"></canvas>

    <script>
        // --- Form Toggle Logic ---
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const mobileSignUp = document.getElementById('mobileSignUp');
        const mobileSignIn = document.getElementById('mobileSignIn');
        const mainContainer = document.getElementById('container');

        signUpButton.addEventListener('click', () => {
            mainContainer.classList.add("right-panel-active");
        });

        signInButton.addEventListener('click', () => {
            mainContainer.classList.remove("right-panel-active");
        });
        
        if(window.innerWidth <= 768) {
            mobileSignUp.style.display = 'block';
            mobileSignIn.style.display = 'block';
            
            mobileSignUp.addEventListener('click', (e) => {
                e.preventDefault();
                mainContainer.classList.add("right-panel-active");
            });
            
            mobileSignIn.addEventListener('click', (e) => {
                e.preventDefault();
                mainContainer.classList.remove("right-panel-active");
            });
        }

        // --- Background Particle Effect Logic ---
        const canvas = document.getElementById("canvas1");
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        let particlesArray;

        let mouse = {
            x: null,
            y: null,
            radius: (canvas.height / 80) * (canvas.width / 80)
        }

        window.addEventListener('mousemove', function (event) {
            mouse.x = event.x;
            mouse.y = event.y;
        });

        window.addEventListener('resize', function () {
            canvas.width = innerWidth;
            canvas.height = innerHeight;
            mouse.radius = ((canvas.height / 80) * (canvas.height / 80));
            init();
        });

        window.addEventListener('mouseout', function () {
            mouse.x = undefined;
            mouse.y = undefined;
        });

        class Particle {
            constructor(x, y, directionX, directionY, size, color) {
                this.x = x;
                this.y = y;
                this.directionX = directionX;
                this.directionY = directionY;
                this.size = size;
                this.color = color;
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false);
                ctx.fillStyle = this.color;
                ctx.fill();
            }
            update() {
                if (this.x > canvas.width || this.x < 0) {
                    this.directionX = -this.directionX;
                }
                if (this.y > canvas.height || this.y < 0) {
                    this.directionY = -this.directionY;
                }

                let dx = mouse.x - this.x;
                let dy = mouse.y - this.y;
                let distance = Math.sqrt(dx * dx + dy * dy);
                if (distance < mouse.radius + this.size) {
                    if (mouse.x < this.x && this.x < canvas.width - this.size * 10) {
                        this.x += 3;
                    }
                    if (mouse.x > this.x && this.x > this.size * 10) {
                        this.x -= 3;
                    }
                    if (mouse.y < this.y && this.y < canvas.height - this.size * 10) {
                        this.y += 3;
                    }
                    if (mouse.y > this.y && this.y > this.size * 10) {
                        this.y -= 3;
                    }
                }
                this.x += this.directionX;
                this.y += this.directionY;
                this.draw();
            }
        }

        function init() {
            particlesArray = [];
            let numberOfParticles = (canvas.height * canvas.width) / 15000;
            for (let i = 0; i < numberOfParticles * 2; i++) {
                let size = (Math.random() * 2) + 1;
                let x = (Math.random() * ((innerWidth - size * 2) - (size * 2)) + size * 2);
                let y = (Math.random() * ((innerHeight - size * 2) - (size * 2)) + size * 2);
                let directionX = (Math.random() * 0.5) - 0.25;
                let directionY = (Math.random() * 0.5) - 0.25;
                let color = 'rgba(245, 130, 32, 0.3)';

                particlesArray.push(new Particle(x, y, directionX, directionY, size, color));
            }
        }

        function connect() {
            let opacityValue = 1;
            for (let a = 0; a < particlesArray.length; a++) {
                for (let b = a; b < particlesArray.length; b++) {
                    let distance = ((particlesArray[a].x - particlesArray[b].x) * (particlesArray[a].x - particlesArray[b].x))
                        + ((particlesArray[a].y - particlesArray[b].y) * (particlesArray[a].y - particlesArray[b].y));
                    if (distance < (canvas.width / 10) * (canvas.height / 10)) {
                        opacityValue = 1 - (distance / 20000);
                        ctx.strokeStyle = 'rgba(245, 130, 32,' + opacityValue * 0.1 + ')';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                        ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
                        ctx.stroke();
                    }
                }
            }
        }

        function animate() {
            requestAnimationFrame(animate);
            ctx.clearRect(0, 0, innerWidth, innerHeight);

            for (let i = 0; i < particlesArray.length; i++) {
                particlesArray[i].update();
            }
            connect();
        }

        init();
        animate();
    </script>
</body>
</html>
