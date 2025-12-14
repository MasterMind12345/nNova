<?php
session_start();
$conn = new mysqli("localhost", "root", "", "ticket_system");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketMaster - Vente de tickets en ligne</title>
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
                    <li><a href="#" class="active">Accueil</a></li>
                    <li><a href="#events">Événements</a></li>
                    <li><a href="#about">À propos</a></li>
                    <li><a href="#contact">Contact</a></li>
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

    <section class="hero">
        <div class="container">
            <h1>Vos événements préférés à portée de main</h1>
            <p>Achetez des tickets pour les meilleurs concerts, spectacles et événements sportifs</p>
            <a href="#events" class="btn btn-large">Voir les événements</a>
        </div>
    </section>

    <section id="events" class="events-section">
        <div class="container">
            <h2>Événements à venir</h2>
            <div class="filter-controls">
                <select id="category-filter">
                    <option value="all">Toutes catégories</option>
                    <option value="concert">Concerts</option>
                    <option value="sport">Sports</option>
                    <option value="theater">Théâtre</option>
                    <option value="festival">Festivals</option>
                </select>
                <input type="text" id="search-events" placeholder="Rechercher un événement...">
            </div>
            <div class="events-grid" id="events-container">
                <?php
                $sql = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 6";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="event-card" data-category="'.$row['category'].'">
                            <div class="event-image" style="background-image: url('.$row['image_url'].')"></div>
                            <div class="event-info">
                                <h3>'.$row['name'].'</h3>
                                <div class="event-meta">
                                    <span><i class="fas fa-calendar-alt"></i> '.date('d/m/Y', strtotime($row['event_date'])).'</span>
                                    <span><i class="fas fa-map-marker-alt"></i> '.$row['location'].'</span>
                                </div>
                                <p>'.substr($row['description'], 0, 100).'...</p>
                                <div class="event-footer">
                                    <span class="price">'.$row['price'].' €</span>
                                    <button class="btn btn-small add-to-cart" data-event-id="'.$row['id'].'">Ajouter au panier</button>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<p>Aucun événement à venir pour le moment.</p>';
                }
                ?>
            </div>
            <div class="text-center">
                <a href="events.php" class="btn">Voir tous les événements</a>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="feature-box">
                <i class="fas fa-ticket-alt"></i>
                <h3>Tickets instantanés</h3>
                <p>Recevez vos tickets immédiatement après paiement</p>
            </div>
            <div class="feature-box">
                <i class="fas fa-shield-alt"></i>
                <h3>Paiement sécurisé</h3>
                <p>Transactions 100% sécurisées avec cryptage SSL</p>
            </div>
            <div class="feature-box">
                <i class="fas fa-headset"></i>
                <h3>Support 24/7</h3>
                <p>Notre équipe est disponible pour vous aider</p>
            </div>
        </div>
    </section>

    <section id="about" class="about-section">
        <div class="container">
            <div class="about-content">
                <h2>À propos de TicketMaster</h2>
                <p>TicketMaster est la plateforme de référence pour l'achat de tickets en ligne. Nous proposons une large sélection d'événements à travers tout le pays, avec un processus d'achat simple et sécurisé.</p>
                <p>Notre mission est de connecter les passionnés aux artistes, équipes et organisateurs qu'ils aiment, en offrant une expérience d'achat fluide et agréable.</p>
                <div class="stats">
                    <div class="stat-item">
                        <span class="stat-number">50,000+</span>
                        <span class="stat-label">Tickets vendus</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">1,000+</span>
                        <span class="stat-label">Événements</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">98%</span>
                        <span class="stat-label">Clients satisfaits</span>
                    </div>
                </div>
            </div>
            <div class="about-image"></div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="container">
            <h2>Contactez-nous</h2>
            <div class="contact-container">
                <div class="contact-info">
                    <h3>Informations de contact</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Rue des Tickets, Douala</p>
                    <p><i class="fas fa-phone"></i> +237 1 23 45 67 89</p>
                    <p><i class="fas fa-envelope"></i> contact@ticketmaster.com</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <form class="contact-form" id="contact-form">
                    <div class="form-group">
                        <input type="text" id="name" placeholder="Votre nom" required>
                    </div>
                    <div class="form-group">
                        <input type="email" id="email" placeholder="Votre email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" id="subject" placeholder="Sujet" required>
                    </div>
                    <div class="form-group">
                        <textarea id="message" placeholder="Votre message" required></textarea>
                    </div>
                    <button type="submit" class="btn">Envoyer le message</button>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-column">
                <h3>TicketMaster</h3>
                <p>La plateforme de référence pour l'achat de tickets en ligne pour tous vos événements préférés.</p>
            </div>
            <div class="footer-column">
                <h3>Liens rapides</h3>
                <ul>
                    <li><a href="#">Accueil</a></li>
                    <li><a href="#events">Événements</a></li>
                    <li><a href="#about">À propos</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Catégories</h3>
                <ul>
                    <li><a href="events.php?category=concert">Concerts</a></li>
                    <li><a href="events.php?category=sport">Sports</a></li>
                    <li><a href="events.php?category=theater">Théâtre</a></li>
                    <li><a href="events.php?category=festival">Festivals</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Newsletter</h3>
                <p>Abonnez-vous pour recevoir nos offres spéciales</p>
                <form id="newsletter-form">
                    <input type="email" placeholder="Votre email" required>
                    <button type="submit" class="btn">S'abonner</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; 2023 TicketMaster. Tous droits réservés.</p>
                <div class="footer-links">
                    <a href="#">Conditions générales</a>
                    <a href="#">Politique de confidentialité</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>

<?php $conn->close(); ?>