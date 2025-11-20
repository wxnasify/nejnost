// assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    // Анимация появления элементов
    document.querySelectorAll('.product-card, .form-container').forEach(function(el, i) {
        el.style.animationDelay = (i * 100) + 'ms';
        el.classList.add('fade-in');
    });
    
    // Обработка форм добавления в корзину
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('/cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Обновляем счетчик корзины
                updateCartCounter();
                
                // Показываем уведомление
                showNotification('Товар добавлен в корзину!');
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка при добавлении товара', 'error');
            });
        });
    });
    
    // Функция обновления счетчика корзины
    function updateCartCounter() {
        // Здесь можно добавить AJAX запрос для получения актуального количества
        // Пока просто перезагружаем страницу для простоты
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }
    
    // Функция показа уведомлений
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'success' ? '#db8ebc' : '#df8fc7'};
            color: white;
            border-radius: 4px;
            z-index: 1000;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
    
    // Анимация для уведомлений
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease both;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
});