 <?php session_start();
 include 'modelo/conexion.php';
include 'modelo/modelo.php'; ?>
 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AseoPro | Iniciar Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #0a1a3d, #0f2b5e);
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        canvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; }

        .login-box {
            position: relative; z-index: 10;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(100,200,255,0.3);
            border-radius: 24px;
            padding: 50px 40px;
            width: 420px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            text-align: center;
        }
        .logo {
            width: 100px; height: 100px; margin: 0 auto 20px;
            background: rgba(100,200,255,0.25);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 48px; border: 3px solid rgba(100,200,255,0.6);
            box-shadow: 0 0 30px rgba(100,200,255,0.4);
        }
        h1 { font-size: 30px; margin-bottom: 8px; font-weight: 700; }
        p { font-size: 15px; opacity: 0.9; margin-bottom: 35px; }

        .input-group {
            position: relative; margin: 28px 0;
        }
        .input-group input {
            width: 100%; padding: 16px 55px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(100,200,255,0.4);
            border-radius: 14px; color: white; font-size: 16px;
            outline: none; transition: all 0.3s;
        }
        .input-group input:focus {
            border-color: #64c8ff;
            box-shadow: 0 0 20px rgba(100,200,255,0.6);
        }
        .input-group i:first-child {
            position: absolute; left: 20px; top: 50%;
            transform: translateY(-50%); color: #64c8ff; font-size: 19px;
        }
        .toggle-password {
            position: absolute; right: 18px; top: 50%;
            transform: translateY(-50%); color: #64c8ff;
            font-size: 19px; cursor: pointer;
        }
        .toggle-password:hover { color: #a0e0ff; }

        .btn {
            width: 100%; padding: 16px;
            background: linear-gradient(90deg, #00c2ff, #007bff);
            border: none; border-radius: 14px; color: white;
            font-size: 18px; font-weight: 600; cursor: pointer;
            transition: 0.4s; box-shadow: 0 10px 25px rgba(0,140,255,0.4);
        }
        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,140,255,0.6);
        }

        .message-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(10,26,61,0.9);
            backdrop-filter: blur(12px);
            display: flex; align-items: center; justify-content: center;
            z-index: 100; opacity: 0; visibility: hidden;
            transition: all 0.6s ease;
        }
        .message-overlay.active { opacity: 1; visibility: visible; }
        .message-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(100,200,255,0.4);
            border-radius: 24px;
            padding: 60px 50px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            transform: scale(0.7);
            transition: all 0.7s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .message-overlay.active .message-card { transform: scale(1); }
        .message-card i {
            font-size: 80px; color: #64c8ff; margin-bottom: 20px;
            animation: float 4s ease-in-out infinite;
        }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-20px)} }
        .message-card h2 { font-size: 36px; margin-bottom: 15px; }
        .message-card p { font-size: 18px; opacity: 0.9; }
    </style>
</head>
<body>

    <canvas id="particles"></canvas>

    <div class="login-box">
       <img src="assets/img/imagen12.png" alt="navbar brand" class="navbar-brand">
       
        
        <p>Sistema Profesional de Higiene y Bienestar</p>

        <form id="loginForm" action="controlador/login_controlador.php" method="POST" >
            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" id="username" placeholder="Usuario" required>
            </div>
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Contraseña" required>
                <i class="fa fa-eye toggle-password" id="togglePassword"></i>
            </div>
            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>

        <div style="margin-top: 30px; font-size: 13px; opacity: 0.8;">
            © 2025 Aseos-Ismi — Tecnología al servicio del Bienestar
        </div>
    </div>

    <!-- Mensaje bonito -->
    <div class="message-overlay" id="messageOverlay">
        <div class="message-card">
            <i class="fa fa-spa" id="messageIcon"></i>
            <h2 id="messageTitle">¡Bienvenido!</h2>
            <p id="messageText">Accediendo al sistema...</p>
        </div>
    </div>

   
    <script>
        const overlay = document.getElementById('messageOverlay');
        const title = document.getElementById('messageTitle');
        const text = document.getElementById('messageText');
        const icon = document.getElementById('messageIcon');

        function mostrarMensaje(tipo, titulo, mensaje) {
            overlay.classList.add('active');
            if (tipo === 'error') {
                icon.className = "fas fa-exclamation-triangle";
                title.style.color = "#ff6b6b";
            } else {
                icon.className = "fa fa-spa";
                title.style.color = "#64c8ff";
            }
            title.textContent = titulo;
            text.textContent = mensaje;
            setTimeout(() => overlay.classList.remove('active'), 4000);
        }

<?php if (isset($_SESSION['logout_message'])): ?>
    document.getElementById('messageTitle').textContent = '¡Sesión cerrada!';
    document.getElementById('messageText').textContent = '<?= $_SESSION['logout_message'] ?>';
    document.getElementById('messageIcon').className = 'fas fa-heart';

    document.getElementById('messageOverlay').classList.add('active');

    // Animación de salida + limpiar
    setTimeout(() => {
        document.getElementById('messageOverlay').style.opacity = '0';
    }, 3000);

    <?php unset($_SESSION['logout_message']); ?>
<?php endif; ?>







<?php if (isset($_SESSION['login_success'])): ?>
    // Cambiar el icono y texto (por si quieres personalizar)
    document.getElementById('messageTitle').textContent = '¡Bienvenido de nuevo!';
    document.getElementById('messageText').innerHTML = '<?= $_SESSION['login_success'] ?>';
    document.getElementById('messageIcon').className = 'fa fa-spa';

    // Animación de entrada más suave
    document.getElementById('messageOverlay').style.opacity = '0';
    document.getElementById('messageOverlay').classList.add('active');
    setTimeout(() => {
        document.getElementById('messageOverlay').style.transition = 'opacity 0.6s';
        document.getElementById('messageOverlay').style.opacity = '1';
    }, 100);

    // REDIRECCIÓN AUTOMÁTICA después de 3 segundos
    setTimeout(function() {
        // Animación de salida
        document.getElementById('messageOverlay').style.opacity = '0';
        setTimeout(() => {
            <?php
            if ($_SESSION['id_rol'] == 1) {
                echo "window.location.href = 'vistas/index.php';";
            } elseif ($_SESSION['id_rol'] == 2) {
                echo "window.location.href = 'vistas/modulo.php';";
            } else {
                echo "window.location.href = 'index.php';";
            }
            ?>
        }, 150);
    }, 3000);

    <?php unset($_SESSION['login_success']); // limpiar para que no se repita ?>
<?php endif; ?>

        // Mensajes de sesión
              // Mensajes de sesión
        <?php if (isset($_SESSION['login_error'])): ?>
            mostrarMensaje('error', 'Error', '<?= addslashes($_SESSION['login_error']) ?>');
            <?php unset($_SESSION['login_error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['login_success'])): ?>
            mostrarMensaje('success', 'Éxito', '<?= addslashes($_SESSION['login_success']) ?>');
            <?php unset($_SESSION['login_success']); ?>
        <?php endif; ?>


        // Toggle contraseña
        document.getElementById('togglePassword').addEventListener('click', function () {
            const pass = document.getElementById('password');
            const type = pass.type === 'password' ? 'text' : 'password';
            pass.type = type;
            this.classList.toggle('fa-eye-slash');
        });

        // Partículas (igual que antes)
        const canvas = document.getElementById('particles');
        const ctx = canvas.getContext('2d');
        canvas.width = innerWidth; canvas.height = innerHeight;
        let particlesArray = [];
        const numberOfParticles = 90;
        const mouse = { x: null, y: null, radius: 120 };

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 4 + 1;
                this.speedX = Math.random() * 1 - 0.5;
                this.speedY = Math.random() * 1 - 0.5;
            }
            update() {
                this.x += this.speedX; this.y += this.speedY;
                if (mouse.x && mouse.y) {
                    let dx = mouse.x - this.x;
                    let dy = mouse.y - this.y;
                    let distance = Math.sqrt(dx*dx + dy*dy);
                    if (distance < mouse.radius) {
                        let force = (mouse.radius - distance) / mouse.radius;
                        this.x -= dx * force * 4;
                        this.y -= dy * force * 4;
                    }
                }
                if (this.x < 0 || this.x > canvas.width) this.speedX *= -1;
                if (this.y < 0 || this.y > canvas.height) this.speedY *= -1;
            }
            draw() {
                ctx.fillStyle = 'rgba(100,200,255,0.8)';
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function init() { particlesArray = []; for(let i=0;i<numberOfParticles;i++) particlesArray.push(new Particle()); }
        function connectParticles() {
            for(let a=0;a<particlesArray.length;a++){
                for(let b=a;b<particlesArray.length;b++){
                    let distance = ((particlesArray[a].x-particlesArray[b].x)**2) + ((particlesArray[a].y-particlesArray[b].y)**2);
                    if(distance < 12000){
                        ctx.strokeStyle = `rgba(100,200,255,${0.3-distance/40000})`;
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
            ctx.clearRect(0,0,canvas.width,canvas.height);
            particlesArray.forEach(p=>{p.update();p.draw();});
            connectParticles();
            requestAnimationFrame(animate);
        }
        window.addEventListener('mousemove', e=>{mouse.x=e.x;mouse.y=e.y;});
        window.addEventListener('resize',()=>{canvas.width=innerWidth;canvas.height=innerHeight;init();});
        init(); animate();

       
    </script>
  <script></script>

</body>
</html>




