document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', addToCart);
    });
    
    const categoryFilter = document.getElementById('category-filter');
    const searchInput = document.getElementById('search-events');
    const eventCards = document.querySelectorAll('.event-card');
    
    categoryFilter.addEventListener('change', filterEvents);
    searchInput.addEventListener('input', filterEvents);
    
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', handleContactForm);
    }
    
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', handleNewsletter);
    }
});

function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    document.getElementById('cart-count').textContent = cart.reduce((total, item) => total + item.quantity, 0);
}

function addToCart(e) {
    const eventId = e.target.getAttribute('data-event-id');
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    const existingItem = cart.find(item => item.eventId === eventId);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        const eventCard = e.target.closest('.event-card');
        const eventName = eventCard.querySelector('h3').textContent;
        const eventPrice = parseFloat(eventCard.querySelector('.price').textContent);
        const eventImage = eventCard.querySelector('.event-image').style.backgroundImage.slice(5, -2);
        
        cart.push({
            eventId,
            name: eventName,
            price: eventPrice,
            image: eventImage,
            quantity: 1
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    
    showAlert('Ticket ajouté au panier avec succès', 'success');
}

function filterEvents() {
    const category = document.getElementById('category-filter').value;
    const searchTerm = document.getElementById('search-events').value.toLowerCase();
    
    document.querySelectorAll('.event-card').forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        const cardText = card.textContent.toLowerCase();
        
        const categoryMatch = category === 'all' || cardCategory === category;
        const searchMatch = cardText.includes(searchTerm);
        
        if (categoryMatch && searchMatch) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function handleContactForm(e) {
    e.preventDefault();
    
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const subject = document.getElementById('subject').value;
    const message = document.getElementById('message').value;
    
    fetch('contact.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ name, email, subject, message }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Message envoyé avec succès!', 'success');
            e.target.reset();
        } else {
            showAlert('Erreur lors de l\'envoi du message', 'error');
        }
    })
    .catch(error => {
        showAlert('Erreur lors de l\'envoi du message', 'error');
    });
}

function handleNewsletter(e) {
    e.preventDefault();
    const email = e.target.querySelector('input[type="email"]').value;
    
    fetch('newsletter.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ email }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Merci pour votre inscription!', 'success');
            e.target.reset();
        } else {
            showAlert(data.message || 'Erreur lors de l\'inscription', 'error');
        }
    })
    .catch(error => {
        showAlert('Erreur lors de l\'inscription', 'error');
    });
}

function showAlert(message, type) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.textContent = message;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.classList.add('show');
    }, 10);
    
    setTimeout(() => {
        alert.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(alert);
        }, 300);
    }, 3000);
}

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('alert')) {
        e.target.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(e.target);
        }, 300);
    }
});

const alertStyles = document.createElement('style');
alertStyles.textContent = `
.alert {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    border-radius: 5px;
    color: white;
    font-weight: 500;
    transform: translateX(200%);
    transition: transform 0.3s ease;
    z-index: 9999;
}

.alert.show {
    transform: translateX(0);
}

.alert-success {
    background-color: var(--success-color);
}

.alert-error {
    background-color: var(--danger-color);
}
`;
document.head.appendChild(alertStyles);