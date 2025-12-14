<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php?redirect=cart');
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $cart = json_decode($_POST['cart'], true);
    $total = 0;
    
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    $conn->begin_transaction();
    
    try {
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'En traitement')");
        $stmt->bind_param("id", $user_id, $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;
        
        foreach ($cart as $item) {
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, event_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $item['eventId'], $item['quantity'], $item['price']);
            $stmt->execute();
        }
        
        $conn->commit();
        localStorage.removeItem('cart');
        header('Location: order-confirmation.php?id='.$order_id);
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Une erreur est survenue lors du traitement de votre commande.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - TicketMaster</title>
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
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="btn">Mon compte</a>
                    <a href="logout.php" class="btn btn-outline">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Connexion</a>
                    <a href="register.php" class="btn btn-outline">Inscription</a>
                <?php endif; ?>
                <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i> <span id="cart-count">0</span></a>
            </div>
        </div>
    </header>

    <section class="cart-section">
        <div class="container">
            <h2>Votre panier</h2>
            <div id="cart-container">
                <div class="cart-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Votre panier est vide</p>
                    <a href="index.php#events" class="btn">Voir les événements</a>
                </div>
            </div>
            <div id="cart-summary" style="display: none;">
                <div class="summary-card">
                    <h3>Récapitulatif de la commande</h3>
                    <div class="summary-row">
                        <span>Sous-total</span>
                        <span id="subtotal">0 €</span>
                    </div>
                    <div class="summary-row">
                        <span>Frais de service</span>
                        <span>2.50 €</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="total">0 €</span>
                    </div>
                    <form id="checkout-form" method="POST">
                        <input type="hidden" name="checkout" value="1">
                        <input type="hidden" name="cart" id="cart-data">
                        <button type="submit" class="btn btn-large">Passer la commande</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        updateCartDisplay();
        
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            if (!<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>) {
                e.preventDefault();
                window.location.href = 'login.php?redirect=cart';
            }
        });
    });
    
    function updateCartDisplay() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const cartContainer = document.getElementById('cart-container');
        const cartSummary = document.getElementById('cart-summary');
        
        if (cart.length === 0) {
            cartContainer.innerHTML = `
                <div class="cart-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Votre panier est vide</p>
                    <a href="index.php#events" class="btn">Voir les événements</a>
                </div>
            `;
            cartSummary.style.display = 'none';
            document.getElementById('cart-count').textContent = '0';
            return;
        }
        
        let html = '<div class="cart-items">';
        let subtotal = 0;
        
        cart.forEach((item, index) => {
            subtotal += item.price * item.quantity;
            
            html += `
                <div class="cart-item">
                    <div class="item-image" style="background-image: url('${item.image}')"></div>
                    <div class="item-details">
                        <h3>${item.name}</h3>
                        <div class="item-price">${item.price} €</div>
                        <div class="item-quantity">
                            <button class="quantity-btn" data-index="${index}" data-action="decrease">-</button>
                            <span>${item.quantity}</span>
                            <button class="quantity-btn" data-index="${index}" data-action="increase">+</button>
                        </div>
                    </div>
                    <button class="item-remove" data-index="${index}"><i class="fas fa-trash"></i></button>
                </div>
            `;
        });
        
        html += '</div>';
        cartContainer.innerHTML = html;
        cartSummary.style.display = 'block';
        
        document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' €';
        document.getElementById('total').textContent = (subtotal + 2.5).toFixed(2) + ' €';
        document.getElementById('cart-data').value = JSON.stringify(cart);
        document.getElementById('cart-count').textContent = cart.reduce((total, item) => total + item.quantity, 0);
        
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));
                const action = this.getAttribute('data-action');
                updateCartItem(index, action);
            });
        });
        
        document.querySelectorAll('.item-remove').forEach(button => {
            button.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));
                removeCartItem(index);
            });
        });
    }
    
    function updateCartItem(index, action) {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        if (action === 'increase') {
            cart[index].quantity += 1;
        } else if (action === 'decrease' && cart[index].quantity > 1) {
            cart[index].quantity -= 1;
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartDisplay();
    }
    
    function removeCartItem(index) {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartDisplay();
    }
    </script>
</body>
</html>