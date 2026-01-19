<?php

header('Content-Type: text/html; charset=utf-8');


$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$newsletter = isset($_POST['newsletter']) ? 'Áno' : 'Nie';
$favorite_pony_interest = isset($_POST['favorite_pony']) ? 'Áno' : 'Nie';
$pony_choice = isset($_POST['pony_choice']) ? trim($_POST['pony_choice']) : 'Nevybrané';
$agree = isset($_POST['agree']) ? true : false;


$errors = [];

if (empty($name)) {
    $errors[] = "Meno je povinné pole.";
}

if (empty($email)) {
    $errors[] = "Email je povinné pole.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email adresa nie je platná.";
}

if (empty($subject)) {
    $errors[] = "Predmet je povinné pole.";
}

if (empty($category)) {
    $errors[] = "Kategória je povinné pole.";
}

if (empty($message)) {
    $errors[] = "Správa je povinné pole.";
}

if (!$agree) {
    $errors[] = "Musíte súhlasiť s kontaktovaním.";
}


$category_names = [
    'question' => '❓ Otázka',
    'feedback' => '💭 Spätná väzba',
    'suggestion' => '💡 Návrh',
    'friendship' => '💖 Priateľstvo',
    'magic' => '✨ Pomoc s mágiou',
    'other' => '🌟 Iné'
];

$category_text = isset($category_names[$category]) ? $category_names[$category] : $category;


$pony_names = [
    'twilight' => '⭐ Twilight Sparkle',
    'rainbow' => '🌈 Rainbow Dash',
    'pinkie' => '🎉 Pinkie Pie',
    'rarity' => '💎 Rarity',
    'applejack' => '🍎 Applejack',
    'fluttershy' => '🌸 Fluttershy'
];

$pony_text = isset($pony_names[$pony_choice]) ? $pony_names[$pony_choice] : 'Nevybrané';

?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Výsledok Odoslania - My Little Pony</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="top-navigation">
        <div class="nav-logo">
            <img src="logo.png" alt="MLP Logo" class="pony-logo">
            <span class="site-name">My Little Pony</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.html">Domov</a></li>
            <li><a href="ponies.html">Poníky</a></li>
            <li><a href="locations.html">Lokality</a></li>
            <li><a href="magic.html">Mágia</a></li>
            <li><a href="tasks.html">Úlohy</a></li>
            <li><a href="contact.html" class="active">Kontakt</a></li>
        </ul>
    </nav>

    <main class="result-main">
        <div class="container">
            
            <?php if (count($errors) > 0): ?>

                <div class="result-box result-error">
                    <div class="result-icon">❌</div>
                    <h1>Ups! Nastala chyba</h1>
                    <p class="result-message">Vaša správa nebola odoslaná kvôli nasledujúcim chybám:</p>
                    
                    <div class="error-list">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="result-actions">
                        <a href="contact.html" class="btn-back">← Späť na formulár</a>
                        <a href="index.html" class="btn-home">🏠 Domov</a>
                    </div>
                </div>

            <?php else: ?>

                <?php

                $to = "prietelstvo@equestria.com"; 
                $email_subject = "Nová správa od: " . $name;
                
                $email_body = "═══════════════════════════════════════\n";
                $email_body .= "  NOVÁ SPRÁVA Z MY LITTLE PONY WORLD  \n";
                $email_body .= "═══════════════════════════════════════\n\n";
                
                $email_body .= "📋 OSOBNÉ INFORMÁCIE:\n";
                $email_body .= "────────────────────────────────────\n";
                $email_body .= "Meno: " . $name . "\n";
                $email_body .= "Email: " . $email . "\n";
                $email_body .= "Telefón: " . ($phone ? $phone : 'Neuvedené') . "\n\n";
                
                $email_body .= "💬 SPRÁVA:\n";
                $email_body .= "────────────────────────────────────\n";
                $email_body .= "Predmet: " . $subject . "\n";
                $email_body .= "Kategória: " . $category_text . "\n";
                $email_body .= "Obsah:\n" . $message . "\n\n";
                
                $email_body .= "⚙️ NASTAVENIA:\n";
                $email_body .= "────────────────────────────────────\n";
                $email_body .= "Newsletter: " . $newsletter . "\n";
                $email_body .= "Záujem o obľúbeného poníka: " . $favorite_pony_interest . "\n";
                $email_body .= "Obľúbený poník: " . $pony_text . "\n\n";
                
                $email_body .= "📅 TECHNICKÉ INFORMÁCIE:\n";
                $email_body .= "────────────────────────────────────\n";
                $email_body .= "Čas odoslania: " . date('d.m.Y H:i:s') . "\n";
                $email_body .= "IP adresa: " . $_SERVER['REMOTE_ADDR'] . "\n";
                
                $email_body .= "\n═══════════════════════════════════════\n";
                
                $headers = "From: " . $email . "\r\n";
                $headers .= "Reply-To: " . $email . "\r\n";
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
                

                ?>

                <div class="result-box result-success">
                    <div class="result-icon">✨</div>
                    <h1>Správa úspešne odoslaná!</h1>
                    <p class="result-message">Ďakujeme, že ste nás kontaktovali! Vaša správa bola úspešne odoslaná do Equestrie. Twilight Sparkle a jej priatelia ju čoskoro prečítajú a odpovedia vám.</p>
                    
                    <div class="result-summary">
                        <h3>📋 Zhrnutie vašej správy:</h3>
                        
                        <div class="summary-section">
                            <h4>👤 Osobné Informácie:</h4>
                            <div class="summary-grid">
                                <div class="summary-item">
                                    <span class="summary-label">Meno:</span>
                                    <span class="summary-value"><?php echo htmlspecialchars($name); ?></span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Email:</span>
                                    <span class="summary-value"><?php echo htmlspecialchars($email); ?></span>
                                </div>
                                <?php if (!empty($phone)): ?>
                                <div class="summary-item">
                                    <span class="summary-label">Telefón:</span>
                                    <span class="summary-value"><?php echo htmlspecialchars($phone); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="summary-section">
                            <h4>💬 Správa:</h4>
                            <div class="summary-grid">
                                <div class="summary-item">
                                    <span class="summary-label">Predmet:</span>
                                    <span class="summary-value"><?php echo htmlspecialchars($subject); ?></span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Kategória:</span>
                                    <span class="summary-value"><?php echo htmlspecialchars($category_text); ?></span>
                                </div>
                                <div class="summary-item summary-item-full">
                                    <span class="summary-label">Obsah:</span>
                                    <span class="summary-value"><?php echo nl2br(htmlspecialchars($message)); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="summary-section">
                            <h4>⚙️ Vaše Nastavenia:</h4>
                            <div class="summary-grid">
                                <div class="summary-item">
                                    <span class="summary-label">Newsletter:</span>
                                    <span class="summary-value"><?php echo $newsletter; ?></span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Obľúbený poník:</span>
                                    <span class="summary-value"><?php echo htmlspecialchars($pony_text); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="success-message-box">
                        <p>💖 <strong>Čo bude ďalej?</strong></p>
                        <p>Náš tím (a poníci!) odpovedia na vašu správu do 24-48 hodín. Ak ste sa prihlásili na newsletter, dostanete od nás pravidelné novinky z Equestrie!</p>
                    </div>

                    <div class="result-actions">
                        <a href="contact.html" class="btn-back">← Poslať ďalšiu správu</a>
                        <a href="index.html" class="btn-home">🏠 Späť na Domov</a>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </main>


    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h4>My Little Pony World</h4>
                    <p>Preskúmajte magický svet Equestrie a objavte silu priateľstva!</p>
                </div>
                <div class="footer-column">
                    <h4>Rýchle Odkazy</h4>
                    <ul>
                        <li><a href="index.html">Domov</a></li>
                        <li><a href="ponies.html">Spoznaj Poníky</a></li>
                        <li><a href="locations.html">Preskúmaj Lokality</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Kontakt</h4>
                    <p>📧 prietelstvo@equestria.com</p>
                    <p>🏰 Ponyville, Equestria</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 My Little Pony World | Vytvorené s 💖 od [Tvoje meno]</p>
            </div>
        </div>
    </footer>
</body>
</html>
