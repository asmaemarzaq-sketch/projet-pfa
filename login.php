<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = trim($_POST['pass'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $user['pass'] === $pass) {
        if (
            $user['role'] !== 'Admin' &&
            $user['role'] !== 'Responsable' &&
            $user['role'] !== 'Magasinier'
        ) {
            $error = "Accès refusé !";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom']     = $user['nom'];
            $_SESSION['role']    = $user['role'];

            header("Location: index.php");
            exit;
        }
    } else {
        $error = "Login ou mot de passe incorrect !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - StockManager</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
    height: 100vh;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    background: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
}

body::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(2px);
}

        .login-box {
            width: min(92vw, 420px);
            padding: 38px 34px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.28);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        .logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 12px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            background: linear-gradient(135deg, #ffe0b2, #f4a261);
            box-shadow: 0 8px 20px rgba(244, 162, 97, 0.25);
        }

        h2 {
            margin: 6px 0 4px;
            color: #1f2d3d;
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 700;
        }

        .subtitle {
            margin: 0 0 28px;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .error {
            color: #b42318;
            background: #fef3f2;
            border: 1px solid #fecdca;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #d9dde3;
            border-radius: 12px;
            font-size: 1rem;
            outline: none;
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
        }

        input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.15);
        }

        input::placeholder {
            color: #9aa3af;
        }

        .password-container {
            position: relative;
            width: 100%;
        }

        .password-container input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            display: flex;
            align-items: center;
            color: #6b7280;
            user-select: none;
        }

        button[type="submit"] {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #3498db, #2d7dd2);
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
            box-shadow: 0 10px 18px rgba(52, 152, 219, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        button[type="submit"]:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 14px 22px rgba(52, 152, 219, 0.3);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .roles {
            margin-top: 22px;
            color: #7b8490;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 30px 22px;
                border-radius: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">📦</div>
        <h2>StockManager</h2>
        <p class="subtitle">Gestion des Stocks</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="login" placeholder="Email de connexion" required>

            <div class="password-container">
                <input type="password" id="password" name="pass" placeholder="Mot de passe" required>

                <span class="toggle-password" onclick="togglePassword()">
                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path id="eyeClosed" d="M17.94 17.94A10.94 10.94 0 0 1 12 20C7 20 2.73 16.11 1 12a21.76 21.76 0 0 1 5.06-6.94"/>
                        <path d="M1 1l22 22"/>
                        <path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c5 0 9.27 3.89 11 8a22.3 22.3 0 0 1-4.08 5.94"/>
                    </svg>
                </span>
            </div>

            <button type="submit">Se Connecter</button>
        </form>

        <p class="roles">Rôles disponibles : Admin | Responsable | Magasinier</p>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.innerHTML = `
                    <path d="M1 12S5 4 12 4s11 8 11 8-4 8-11 8S1 12 1 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            } else {
                passwordInput.type = "password";
                eyeIcon.innerHTML = `
                    <path id="eyeClosed" d="M17.94 17.94A10.94 10.94 0 0 1 12 20C7 20 2.73 16.11 1 12a21.76 21.76 0 0 1 5.06-6.94"/>
                    <path d="M1 1l22 22"/>
                    <path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c5 0 9.27 3.89 11 8a22.3 22.3 0 0 1-4.08 5.94"/>
                `;
            }
        }
    </script>
</body>
</html>