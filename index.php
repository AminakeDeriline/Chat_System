<?php
// index.php - Landing Page (Dark Mode Only - No Light Mode)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EchoChat • Secure Mature Messaging</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600&display=swap');
        
        :root {
            --primary: #00a884;
        }
        
        /* Original Dark Colors Only */
        body {
            background: #111b21;
            color: #e9edef;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }
        
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 0 20px; 
        }
        
        header {
            padding: 30px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
        }
        
        .nav a {
            color: #8696a0;
            text-decoration: none;
            margin-left: 30px;
            font-weight: 500;
        }
        
        .nav a:hover { 
            color: var(--primary); 
        }
        
        .hero {
            display: flex;
            align-items: center;
            min-height: calc(100vh - 120px);
            gap: 60px;
        }
        
        .hero h1 {
            font-size: 58px;
            line-height: 1.1;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 20px;
            color: #8696a0;
            max-width: 480px;
            margin-bottom: 40px;
        }
        
        .btn {
            display: inline-block;
            padding: 16px 36px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary);
            color: #fff;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
        }
        
        .btn-secondary {
            background: transparent;
            color: #e9edef;
            border: 2px solid #2a3942;
            margin-left: 15px;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 100px;
            padding-bottom: 80px;
        }
        
        .feature-card {
            background: #202c33;
            padding: 32px;
            border-radius: 20px;
            border: 1px solid #2a3942;
        }
        
        .feature-card h3 {
            color: var(--primary);
            margin-bottom: 12px;
        }
        
        footer {
            text-align: center;
            padding: 40px 0;
            color: #8696a0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <a href="#" class="logo">EchoChat</a>
            <div class="nav">
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </div>
        </header>

        <div class="hero">
            <div class="hero-content">
                <h1>Modern. Secure.<br>Mature Messaging.</h1>
                <p>
                    A beautiful WhatsApp-style chat system built with pure HTML, CSS &amp; PHP.<br>
                    All your data stays safe in your local XAMPP database.
                </p>
                
                <div>
                    <a href="register.php" class="btn btn-primary">Create Free Account</a>
                    <a href="login.php" class="btn btn-secondary">Sign In</a>
                </div>
            </div>

            <div style="flex:1; text-align:center;">
                <div style="background:#202c33; border-radius:30px; padding:20px; box-shadow:0 30px 60px rgba(0,0,0,0.5); max-width:380px; margin:0 auto; border:1px solid #2a3942;">
                    <div style="background:#00a884; color:#fff; padding:12px; border-radius:20px 20px 0 0; text-align:center; font-weight:600;">
                        EchoChat
                    </div>
                    <div style="height:380px; background:#0f1721; border-radius:0 0 20px 20px; position:relative;">
                        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center; color:#8696a0;">
                            <div style="font-size:80px; margin-bottom:10px;">💬</div>
                            <div>Secure Chat Experience</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <h3>🔐 Secure Login</h3>
                <p>Only registered users can access. Passwords are securely hashed.</p>
            </div>
            <div class="feature-card">
                <h3>💬 Private Messaging</h3>
                <p>Chat privately with any registered user.</p>
            </div>
            <div class="feature-card">
                <h3>🎨 Beautiful Design</h3>
                <p>Professional dark theme with clean and attractive interface.</p>
            </div>
        </div>
    </div>

    <footer>
        EchoChat © 2026 • Built with HTML, CSS &amp; PHP only
    </footer>
</body>
</html>