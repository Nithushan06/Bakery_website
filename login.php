<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Hash password verification
            if (password_verify($password, $user['password_hash'])) {
                // Login successful
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['full_name'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_email'] = $user['email'];
                
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password!";
            }
        } else {
            $error = "Invalid username or password!";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Baker Best</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #000000;
            --bg-surface: #0A0A0A;
            --bg-card: #111111;
            --text-primary: #FFFFFF;
            --text-secondary: #A0A0A0;
            --text-muted: #666666;
            --accent-primary: #FFFFFF;
            --accent-secondary: #E0E0E0;
            --info-color: #CCCCCC;
            --error-color: #FF4444;
            --success-color: #00FF88;
            --warning-color: #FFAA00;
            --border-color: #333333;
            --shadow: 0 20px 40px rgba(0, 0, 0, 0.8);
            --shadow-card: 0 8px 24px rgba(0, 0, 0, 0.6);
            --gradient-primary: linear-gradient(135deg, #FFFFFF, #E0E0E0);
            --gradient-danger: linear-gradient(135deg, #FF4444, #CC0000);
            --gradient-black: linear-gradient(135deg, #000000, #333333);
            --gold-gradient: linear-gradient(135deg, #FFD700, #FFA500);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: 
                radial-gradient(circle at 15% 25%, rgba(255, 255, 255, 0.03) 0%, transparent 55%),
                radial-gradient(circle at 85% 75%, rgba(255, 255, 255, 0.02) 0%, transparent 55%);
            overflow: hidden;
            position: relative;
        }
        
        /* Animated Background Elements */
        .floating-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .particle:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
            background: rgba(255, 255, 255, 0.03);
        }
        
        .particle:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 60%;
            left: 80%;
            animation-delay: 1s;
            background: rgba(255, 255, 255, 0.02);
        }
        
        .particle:nth-child(3) {
            width: 80px;
            height: 80px;
            top: 80%;
            left: 20%;
            animation-delay: 2s;
            background: rgba(255, 255, 255, 0.04);
        }
        
        .particle:nth-child(4) {
            width: 120px;
            height: 120px;
            top: 30%;
            left: 70%;
            animation-delay: 3s;
            background: rgba(255, 255, 255, 0.03);
        }
        
        .smoke-effect {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            opacity: 0.4;
        }
        
        .smoke {
            position: absolute;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            border-radius: 50%;
            filter: blur(40px);
            animation: smokeFlow 15s linear infinite;
        }
        
        .smoke-1 {
            width: 300px;
            height: 200px;
            top: 10%;
            left: -100px;
            animation-delay: 0s;
        }
        
        .smoke-2 {
            width: 400px;
            height: 250px;
            top: 50%;
            right: -100px;
            animation-delay: 5s;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
        }
        
        .smoke-3 {
            width: 350px;
            height: 180px;
            bottom: 10%;
            left: 20%;
            animation-delay: 10s;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.04), transparent);
        }
        
        .login-container {
            background-color: var(--bg-card);
            padding: 3rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            width: 100%;
            max-width: 420px;
            text-align: center;
            position: relative;
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.8s ease-out;
            overflow: hidden;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            animation: shimmer 3s infinite;
        }
        
        .logo-container {
            position: relative;
            margin-bottom: 1.5rem;
        }

            /* logo ah horizontal rotate

            .logo-rotating {
    width: 100px;
    height: 100px;
    position: relative;
    animation: rotateHorizontal 15s linear infinite;
    filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.3));
    margin: 0 auto 1rem auto;
    transform-style: preserve-3d;
}


           @keyframes rotateHorizontal {
    0% { 
        transform: rotateY(0deg); 
    }
    25% {
        transform: rotateY(90deg); 
    }
    50% {
        transform: rotateY(180deg); 
    75% {
        transform: rotateY(270deg); 
    }
    100% { 
        transform: rotateY(360deg);
    }
}
             .logo-rotating img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--bg-surface);
    transition: all 0.5s ease;
    
    transform: perspective(500px) rotateY(0deg);
}

.logo-rotating:hover {
    animation-duration: 8s; 
}

.logo-rotating:hover img {
    transform: perspective(500px) rotateY(10deg) scale(1.1);
    filter: brightness(1.2) drop-shadow(0 0 30px rgba(255, 255, 255, 0.5));
}

            */



       .logo-rotating {
    width: 100px;
    height: 100px;
    position: relative;
    animation: pendulumSwing 8s ease-in-out infinite; /* 3s -> 5s */
    filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.3));
    margin: 0 auto 1rem auto;
    transform-origin: top center;
}

/* @keyframes pendulumSwing {
    0%, 100% { 
        transform: rotate(-15deg);
    }
    50% { 
        transform: rotate(15deg);
    }
} */


          .logo-rotating img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--bg-surface);
            transition: all 0.5s ease;
        }
        
        .logo-rotating:hover {
            animation-duration: 5s;
        }
        
        .logo-rotating:hover img {
            transform: scale(1.1);
            filter: brightness(1.2) drop-shadow(0 0 30px rgba(255, 255, 255, 0.5));
        }
        
        .logo-rotating::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            /* background: var(--gradient-primary); */
            border-radius: 50%;
            z-index: -1;
            animation: pulseGlow 3s ease-in-out infinite;
        }
        
      
        
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            /* background: var(--gradient-primary); */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
        }
        
        .login-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 400;
            letter-spacing: 1px;
            position: relative;
        }
        
        .login-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 2px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-primary);
            transition: all 0.3s ease;
        }
        
        .form-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-card);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
        
        .form-input:focus + .input-icon {
            color: var(--success-color);
            transform: translateY(-50%) scale(1.1);
        }
        
        .btn-primary {
            width: 100%;
            background: var(--gradient-primary);
            color: var(--bg-primary);
            border: none;
            padding: 1rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
            animation-delay: 0.3s;
            animation-fill-mode: both;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .error-message {
            background: rgba(255, 68, 68, 0.1);
            border: 1px solid var(--error-color);
            color: var(--error-color);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            animation: shake 0.5s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            backdrop-filter: blur(10px);
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 5px;
            border-radius: 4px;
        }
        
        .password-toggle:hover {
            color: var(--accent-primary);
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-50%) scale(1.1);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from { 
                opacity: 0; 
                transform: translateY(30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        @keyframes slideInFromTop {
            from { 
                opacity: 0; 
                transform: translateY(-30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        @keyframes scaleIn {
            from { 
                opacity: 0; 
                transform: scale(0.8); 
            }
            to { 
                opacity: 1; 
                transform: scale(1); 
            }
        }
        
        @keyframes rotateRightToLeft {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulseGlow {
            0%, 100% { 
                opacity: 0.5;
                transform: scale(1);
            }
            50% { 
                opacity: 0.8;
                transform: scale(1.1);
            }
        }
        
        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg);
            }
            50% { 
                transform: translateY(-20px) rotate(180deg);
            }
        }
        
        @keyframes smokeFlow {
            0% { 
                transform: translateX(-100%) scale(1);
                opacity: 0;
            }
            50% { 
                opacity: 0.3;
            }
            100% { 
                transform: translateX(100vw) scale(1.2);
                opacity: 0;
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        /* Responsive Design */
        @media (max-width: 480px) {
            .login-container {
                padding: 2rem;
                margin: 1rem;
            }
            
            .logo-rotating {
                width: 80px;
                height: 80px;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .login-title {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background Elements -->
    <div class="floating-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    
    <div class="smoke-effect">
        <div class="smoke smoke-1"></div>
        <div class="smoke smoke-2"></div>
        <div class="smoke smoke-3"></div>
    </div>
    
    <div class="login-container">
        <div class="logo-container">
            <div class="logo-rotating">
                <img src="images/logo.jpg" alt="Baker Best Logo">
            </div>
            <div class="logo-text">Baker Best Bakery</div>
        </div>
        
        <div class="login-title">Admin Dashboard Login</div>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">USERNAME</label>
                <div class="input-with-icon">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="username" name="username" class="form-input" placeholder="Enter your username" 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">PASSWORD</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required>
                    <button type="button" class="password-toggle" id="passwordToggle">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="btn-primary">
                <i class="fas fa-sign-in-alt"></i> Access Dashboard
            </button>
        </form>
    </div>

    <script>
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });

        // Create additional floating particles dynamically
        function createParticles() {
            const container = document.querySelector('.floating-particles');
            for (let i = 0; i < 6; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.width = `${Math.random() * 60 + 30}px`;
                particle.style.height = particle.style.width;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.animationDelay = `${Math.random() * 6}s`;
                particle.style.background = `rgba(255, 255, 255, ${Math.random() * 0.03 + 0.02})`;
                container.appendChild(particle);
            }
        }

        // Initialize particles on load
        document.addEventListener('DOMContentLoaded', createParticles);

        // Add focus animation to form inputs
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Add typing effect to the login title
        const loginTitle = document.querySelector('.login-title');
        const originalText = loginTitle.textContent;
        loginTitle.textContent = '';
        
        let i = 0;
        const typeWriter = () => {
            if (i < originalText.length) {
                loginTitle.textContent += originalText.charAt(i);
                i++;
                setTimeout(typeWriter, 50);
            }
        };
        
        // Start typing effect after a short delay
        setTimeout(typeWriter, 1000);
    </script>
</body>
</html>