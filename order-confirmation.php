<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$order_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT o.*, u.name as user_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: profile.php');
    exit();
}

$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de commande - TicketMaster</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">TicketMaster</div>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="index.php#events">Événements</a></li>
                    <li><a href="index.php#about">À propos</a></li>
                    <li><a href="index.php#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="profile.php" class="btn">Mon compte</a>
                <a href="logout.php" class="btn btn-outline">Déconnexion</a>
                <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i> <span id="cart-count">0</span></a>
            </div>
        </div>
    </header>

    <section class="confirmation-section">
        <div class="container">
            <div class="confirmation-card">
                <div class="confirmation-header">
                    <i class="fas fa-check-circle"></i>
                    <h2>Merci pour votre commande!</h2>
                    <p>Votre commande #<?php echo $order['id']; ?> a été passée avec succès.</p>
                </div>
                <div class="confirmation-details">
                    <div class="detail-row">
                        <span>Date de la commande</span>
                        <span><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span>Montant total</span>
                        <span><?php echo $order['total_amount']; ?> €</span>
                    </div>
                    <div class="detail-row">
                        <span>Statut</span>
                        <span><?php echo $order['status']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span>Email de confirmation</span>
                        <span><?php echo $order['email']; ?></span>
                    </div>
                </div>
                <div class="confirmation-actions">
                    <a href="profile.php" class="btn btn-outline">Voir mes commandes</a>
                    <a href="index.php#events" class="btn">Voir plus d'événements</a>
                </div>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>