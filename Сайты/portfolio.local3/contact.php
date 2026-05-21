<?php
$messageSaved = false;
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        $date = date("Y-m-d H:i:s");
        $logEntry = "[$date] Имя: $name | Email: $email | Сообщение: $message\n";
        
        $file = 'messages.txt';
        
        if (file_put_contents($file, $logEntry, FILE_APPEND | LOCK_EX)) {
            $messageSaved = true;
        } else {
            $errorMsg = "Ошибка сервера.";
        }
    } else {
        $errorMsg = "Заполните все поля.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact — Ivan Nesterenko</title>
    <!-- Подключаем ТОЛЬКО contact.css -->
    <link rel="stylesheet" href="css/contact.css">
     <link rel="stylesheet" href="css/animations.css">
     <link rel="icon" type="image/png" href="img/favicon.png">
</head>
<body>

    <!-- ХЕДЕР -->
    <header class="sticky-header">
        <div class="header-container">
            <a href="index.html" class="header-logo">NESTERENKO</a>
            <nav class="header-nav">
                <a href="index.html#projects">Projects</a>
                <a href="index.html#services">Services</a>
                <a href="index.html#about">About</a>
                <a href="index.html#journal">Journal</a>
                <a href="contact.php" class="header-cta">Let's Talk</a>
            </nav>
        </div>
    </header>

    <!-- КОНТЕНТ -->
    <section class="contact-page-wrapper">
        <div class="contact-container">
            
            <!-- Левая часть: Фото -->
            <div class="contact-image-wrapper">
                <img src="img/IVAN PORTFOLIO BLACK 1.png" alt="Contact Image" class="contact-img">
            </div>

            <!-- Правая часть: Форма -->
            <div class="contact-form-wrapper">
                <h1 class="contact-title">LET'S<br>TALK</h1>

                <?php if ($messageSaved): ?>
                    <p class="success-message">Спасибо! Сообщение отправлено.</p>
                <?php elseif ($errorMsg): ?>
                    <p style="color:red; margin-bottom:20px;"><?php echo $errorMsg; ?></p>
                <?php endif; ?>

                <form action="contact.php" method="POST" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">(Name)</label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="Ivan" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">(Email)</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="Email Address" required>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <textarea id="message" name="message" class="form-textarea" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>

        </div>
    </section>

    <!-- ФУТЕР -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-top">
                <h2 class="footer-logo">IVAN NESTERENKO<span class="logo-symbol">©</span></h2>
                <div class="footer-nav-grid">
                    <div class="nav-column">
                        <span class="nav-title">(Pages)</span>
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li><a href="index.html#services">Service</a></li>
                            <li><a href="index.html#about">About</a></li>
                            <li><a href="contact.php">Contact</a></li>
                        </ul>
                    </div>
                    <div class="nav-column">
                        <span class="nav-title">(CMS)</span>
                        <ul>
                            <li><a href="#">Work</a></li>
                            <li><a href="#">Work Single</a></li>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Blog Single</a></li>
                        </ul>
                    </div>
                    <div class="nav-column">
                        <span class="nav-title">(Utility Pages)</span>
                        <ul>
                            <li><a href="#">404</a></li>
                            <li><a href="#">Licensing</a></li>
                        </ul>
                    </div>
                    <div class="nav-column">
                        <span class="nav-title">(Socials)</span>
                        <ul>
                          <li><a href="https://www.instagram.com/?hl=ru">Instagram</a></li>
                            <li><a href="https://www.instagram.com/?hl=ru">Behance</a></li>
                            <li><a href="https://dribbble.com/">Dribbble</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="copyright">By Nesterenko Ivan Andreevich</p>
                <a href="#" class="back-to-top">Back to Top</a>
            </div>
        </div>
    </footer>

</body>
</html>