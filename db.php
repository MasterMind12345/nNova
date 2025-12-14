<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ticket_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function initDatabase($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->query($sql);
    
    $sql = "CREATE TABLE IF NOT EXISTS events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        category VARCHAR(50) NOT NULL,
        event_date DATETIME NOT NULL,
        location VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        image_url VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->query($sql);
    
    $sql = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        status VARCHAR(50) NOT NULL,
        order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    
    $conn->query($sql);
    
    $sql = "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        event_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id),
        FOREIGN KEY (event_id) REFERENCES events(id)
    )";
    
    $conn->query($sql);
    
    $sql = "SELECT COUNT(*) as count FROM events";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        $events = [
            ["Concert de Coldplay", "Concert exceptionnel de Coldplay avec leur nouvelle tournée", "concert", "2023-12-15 20:00:00", "Stade de France, Paris", 89.99, "https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"],
            ["Finale de la Coupe du Monde", "Finale de la Coupe du Monde de Football 2023", "sport", "2023-12-18 19:00:00", "Lusail Stadium, Qatar", 199.99, "https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"],
            ["Le Roi Lion", "Spectacle musical du Roi Lion", "theater", "2023-11-20 20:30:00", "Théâtre Mogador, Paris", 59.99, "https://images.unsplash.com/photo-1531058020387-3be344556be6?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"],
            ["Festival de Cannes", "Projection des films en compétition", "festival", "2024-05-15 18:00:00", "Palais des Festivals, Cannes", 79.99, "https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"],
            ["Concert de Dua Lipa", "Concert de Dua Lipa avec invités surprises", "concert", "2023-10-25 21:00:00", "Accor Arena, Paris", 75.50, "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"],
            ["Tournoi de Roland Garros", "Finale simple messieurs", "sport", "2024-06-09 15:00:00", "Stade Roland Garros, Paris", 129.99, "https://images.unsplash.com/photo-1547347298-4074fc3086f0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"]
        ];
        
        $stmt = $conn->prepare("INSERT INTO events (name, description, category, event_date, location, price, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($events as $event) {
            $stmt->bind_param("sssssds", ...$event);
            $stmt->execute();
        }
    }
}

initDatabase($conn);
?>