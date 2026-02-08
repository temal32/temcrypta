<?php
// Start the session
session_start();
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - Temcrypta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="landing.css">
    <style>
        .policy-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .policy-container h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .policy-container h2 {
            color: #2c3e50;
            margin-top: 30px;
        }
        .policy-container p, .policy-container li {
            line-height: 1.7;
            color: #555;
        }
        .policy-container ul {
            margin-left: 20px;
            margin-bottom: 20px;
        }
        .policy-container .updated-date {
            font-style: italic;
            color: #888;
            text-align: center;
            margin-top: 40px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <a href="index.php"><i class="fas fa-lock"></i> Temcrypta</a>
            </div>
            <nav>
                <ul>
                    <?php if ($loggedIn): ?>
                        <li><a href="index.php">Messages</a></li>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="logout.php">Log Out</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Log In</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <div class="policy-container">
        <h1>Privacy Policy</h1>
        
        <p>This Privacy Policy describes how Temcrypta ("we", "our", or "us") collects, uses, and discloses your personal information when you use our end-to-end encrypted messaging service.</p>
        
        <h2>1. Information We Collect</h2>
        <p>We collect minimal information to provide our service:</p>
        <ul>
            <li><strong>Account Information:</strong> When you register, we collect your username and a password hash.</li>
            <li><strong>Public Keys:</strong> We store your public encryption keys to facilitate the encrypted message exchange.</li>
            <li><strong>Message Metadata:</strong> We store encrypted messages, but we cannot access the content as it is encrypted with keys we do not have access to.</li>
            <li><strong>Session Data:</strong> Information about your login sessions for security purposes.</li>
        </ul>
        
        <h2>2. How We Use Your Information</h2>
        <p>We use the collected information solely for the purpose of:</p>
        <ul>
            <li>Providing and maintaining our secure messaging service</li>
            <li>Authenticating users and facilitating message delivery</li>
            <li>Improving and optimizing our service</li>
            <li>Detecting and preventing security incidents</li>
        </ul>
        
        <h2>3. End-to-End Encryption</h2>
        <p>Temcrypta uses RSA-2048 for key exchange and AES-256 for message encryption. All encryption and decryption happen on your device. We do not have access to:</p>
        <ul>
            <li>Your private encryption keys, which remain solely on your device</li>
            <li>The content of your messages</li>
            <li>Your passwords (we only store securely hashed versions)</li>
        </ul>
        
        <h2>4. Data Storage and Protection</h2>
        <p>Your data is stored in a SQLite database with appropriate security measures in place. We employ security protocols to protect against unauthorized access, alteration, or destruction of data.</p>
        
        <h2>5. Your Data Rights</h2>
        <p>Under the GDPR and similar regulations, you have the following rights:</p>
        <ul>
            <li>Access your personal data</li>
            <li>Rectify inaccurate personal data</li>
            <li>Request deletion of your personal data</li>
            <li>Restrict or object to processing of your personal data</li>
            <li>Data portability (export your private keys)</li>
            <li>Withdraw consent</li>
        </ul>
        
        <h2>6. Data Retention</h2>
        <p>We retain your account information and encrypted messages until you choose to delete them or delete your account. When you delete your account, all your personal data and messages will be permanently removed from our systems.</p>
        
        <h2>7. Third-Party Services</h2>
        <p>Temcrypta does not share your data with third parties except as required by law. We do not use third-party analytics or tracking tools.</p>
        
        <h2>8. Cookies and Local Storage</h2>
        <p>We use browser local storage to store your encrypted private keys and maintain your session state. This data never leaves your device unless you explicitly export your keys.</p>
        
        <h2>9. Changes to This Policy</h2>
        <p>We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date.</p>
        
        <h2>10. Contact Us</h2>
        <p>If you have questions or concerns about this Privacy Policy, please contact us through our GitHub repository at <a href="https://github.com/temal32/temcrypta">https://github.com/temal32/temcrypta</a>.</p>
        
        <p class="updated-date">Last Updated: <?php echo date("F j, Y"); ?></p>
        
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <i class="fas fa-lock"></i> Temcrypta
                </div>
                <div class="footer-links">
                    <a href="landing.php#features">Features</a>
                    <a href="landing.php#security">Security</a>
                    <a href="landing.php#about">About</a>
                    <a href="privacy-policy.php">Privacy</a>
                    <a href="terms-of-use.php">Terms</a>
                    <a href="https://github.com/temal32/temcrypta" target="_blank">GitHub</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> Temcrypta. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>