<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte - TicketMaster</title>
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

    <section class="profile-section">
        <div class="container">
            <div class="profile-sidebar">
                <div class="profile-info">
                    <div class="profile-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($user_name); ?></h3>
                </div>
                <nav class="profile-nav">
                    <ul>
                        <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Mon profil</a></li>
                        <li><a href="orders.php"><i class="fas fa-ticket-alt"></i> Mes commandes</a></li>
                        <li><a href="settings.php"><i class="fas fa-cog"></i> Paramètres</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    </ul>
                </nav>
            </div>
            <div class="profile-content">
                <h2>Mes commandes récentes</h2>
                <?php if ($orders->num_rows > 0): ?>
                    <div class="orders-list">
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <span class="order-id">Commande #<?php echo $order['id']; ?></span>
                                    <span class="order-date"><?php echo date('d/m/Y', strtotime($order['order_date'])); ?></span>
                                    <span class="order-status"><?php echo $order['status']; ?></span>
                                </div>
                                <div class="order-body">
                                    <div class="order-items">
                                        <?php 
                                        $order_items = $conn->query("SELECT oi.*, e.name, e.image_url FROM order_items oi JOIN events e ON oi.event_id = e.id WHERE oi.order_id = ".$order['id']);
                                        while ($item = $order_items->fetch_assoc()): ?>
                                            <div class="order-item">
                                                <div class="item-image" style="background-image: url('<?php echo $item['image_url']; ?>')"></div>
                                                <div class="item-info">
                                                    <h4><?php echo $item['name']; ?></h4>
                                                    <p>Quantité: <?php echo $item['quantity']; ?></p>
                                                </div>
                                                <div class="item-price"><?php echo $item['price']; ?> €</div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                    <div class="order-footer">
                                        <div class="order-total">
                                            Total: <?php echo $order['total_amount']; ?> €
                                        </div>
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-small">Détails</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>Vous n'avez pas encore passé de commande.</p>
                    <a href="index.php#events" class="btn">Voir les événements</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>