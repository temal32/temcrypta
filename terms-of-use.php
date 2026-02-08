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
    <title>Terms of Use - Temcrypta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="landing.css">
    <style>
        .terms-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .terms-container h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .terms-container h2 {
            color: #2c3e50;
            margin-top: 30px;
        }
        .terms-container p, .terms-container li {
            line-height: 1.7;
            color: #555;
        }
        .terms-container ul {
            margin-left: 20px;
            margin-bottom: 20px;
        }
        .terms-container .updated-date {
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

    <div class="terms-container">
        <h1>Terms of Use</h1>
        
        <p>These Terms of Use ("Terms") govern your use of the Temcrypta messaging service ("Service"). By using Temcrypta, you agree to these Terms.</p>
        
        <h2>1. Acceptance of Terms</h2>
        <p>By accessing or using our Service, you agree to be bound by these Terms. If you disagree with any part of the Terms, you may not access the Service.</p>
        
        <h2>2. Description of Service</h2>
        <p>Temcrypta is an end-to-end encrypted messaging platform that allows secure communication between users. The Service includes:</p>
        <ul>
            <li>End-to-end encrypted individual and group messaging</li>
            <li>Key management tools for security</li>
            <li>Account management features</li>
        </ul>
        
        <h2>3. User Registration and Account Security</h2>
        <p>To use Temcrypta, you must:</p>
        <ul>
            <li>Register with a username and password</li>
            <li>Keep your login credentials and private encryption keys secure</li>
            <li>Take responsibility for all activities that occur under your account</li>
            <li>Notify us immediately of any unauthorized use of your account</li>
        </ul>
        <p>We strongly recommend exporting and safely storing your private keys, as we cannot recover your encrypted messages if you lose access to your keys.</p>
        
        <h2>4. User Obligations</h2>
        <p>When using Temcrypta, you agree to:</p>
        <ul>
            <li>Comply with all applicable laws and regulations</li>
            <li>Not use the Service for illegal purposes or to promote illegal activities</li>
            <li>Not attempt to gain unauthorized access to the Service or other users' accounts</li>
            <li>Not interfere with or disrupt the Service or servers</li>
            <li>Not harvest or collect user information without consent</li>
        </ul>
        
        <h2>5. Content and Conduct</h2>
        <p>You are solely responsible for the content of your communications through our Service. While we cannot access the content of your encrypted messages, you agree not to use our Service for:</p>
        <ul>
            <li>Unlawful, harmful, threatening, abusive, or harassing activities</li>
            <li>Distribution of malware or harmful code</li>
            <li>Fraudulent, deceptive, or misleading activities</li>
            <li>Content that infringes on intellectual property rights</li>
            <li>Content that violates any person's rights or privacy</li>
        </ul>
        
        <h2>6. Intellectual Property Rights</h2>
        <p>Temcrypta is open source software. The code is available on GitHub under the applicable open source license. You may review, contribute to, or fork the code according to that license.</p>
        <p>The Temcrypta name, logo, and design elements are proprietary and may not be used without permission.</p>
        
        <h2>7. Privacy and Data Protection</h2>
        <p>Our handling of your personal data is governed by our <a href="privacy-policy.php">Privacy Policy</a>. By using Temcrypta, you consent to our privacy practices as outlined in that policy.</p>
        
        <h2>8. Termination</h2>
        <p>We may terminate or suspend your account and access to the Service immediately, without prior notice or liability, for any reason, including but not limited to a breach of the Terms.</p>
        <p>You may delete your account at any time through your profile settings. Upon deletion, your personal data and messages will be permanently removed from our systems.</p>
        
        <h2>9. Limitation of Liability</h2>
        <p>To the maximum extent permitted by law:</p>
        <ul>
            <li>The Service is provided on an "AS IS" and "AS AVAILABLE" basis without warranties of any kind</li>
            <li>We shall not be liable for any indirect, incidental, special, consequential or punitive damages resulting from your use of or inability to use the Service</li>
            <li>We shall not be responsible for any loss of data, including encryption keys that you have not properly backed up</li>
        </ul>
        
        <h2>10. Changes to Terms</h2>
        <p>We reserve the right to modify or replace these Terms at any time. We will provide notice of significant changes through the Service or by other means. By continuing to use the Service after such changes, you agree to be bound by the updated Terms.</p>
        
        <h2>11. Governing Law</h2>
        <p>These Terms shall be governed by and construed in accordance with the laws of the European Union and your country of residence, without regard to its conflict of law provisions.</p>
        
        <h2>12. Contact Information</h2>
        <p>For questions about these Terms, please contact us through our GitHub repository at <a href="https://github.com/temal32/temcrypta">https://github.com/temal32/temcrypta</a>.</p>
        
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
