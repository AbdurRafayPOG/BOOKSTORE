<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>

<?php
// bouncing-error.php - Bouncing Error GIF with On/Off Switch
// Features: Rounded rectangle shape, grab & throw functionality, toggle button
?>
<!-- On/Off Switch Button -->
<div class="error-toggle-container">
    <button id="errorToggle" class="error-toggle-btn" title="Toggle Bouncing Error">
        <i class="fas fa-times-circle"></i>
    </button>
</div>

<!-- Bouncing Error GIF -->
<div id="bouncingError" class="bouncing-error">
    <img src="./image/assets/error.gif" alt="Error" draggable="true">
</div>

<style>
/* Bouncing Error Styles */
.bouncing-error {
    position: fixed;
    width: 120px; 
    height: 80px; 
    z-index: 10000;
    cursor: grab;
    user-select: none;
    transition: transform 0.1s ease;
    border-radius: 15px; 
    overflow: hidden;
    box-shadow: 0 0 20px rgba(255, 0, 0, 0.3);
    display: none; 
    border: 3px solid rgba(255, 255, 255, 0.8);
}

.bouncing-error.active {
    display: block;
}

.bouncing-error:active {
    cursor: grabbing;
}

.bouncing-error img {
    width: 100%;
    height: 100%;
    object-fit: cover; 
    display: block; 
    border-radius: 12px; 
}

.bouncing-error.thrown {
    transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.error-toggle-container {
    position: fixed;
    bottom: 20px;
    left: 12px; 
    z-index: 10001;
}

.error-toggle-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #dc3545;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
    z-index: 99;
}

.error-toggle-btn:hover {
    background: #c82333;
    transform: scale(1.1);
}

.error-toggle-btn.active {
    background: #28a745;
}

.error-toggle-btn.active:hover {
    background: #218838;
}

@media (max-width: 600px) {
    .bouncing-error {
        width: 55px; 
        height: 55px;
        border-radius: 12px;
    }
    
    .bouncing-error img {
        border-radius: 9px;
    }
    
    .error-toggle-btn {
        width: 45px;
        height: 45px;
        font-size: 20px;
    }
}

@media (max-width: 360px) {
    .bouncing-error {
        width: 50px; 
        height: 50px;
        border-radius: 10px;
    }
    
    .bouncing-error img {
        border-radius: 7px;
    }
    
    .error-toggle-btn {
        width: 40px;
        height: 40px;
        font-size: 20px;
    }
}
</style>

<script>
// bouncing-error.js - Separate functionality with toggle
document.addEventListener('DOMContentLoaded', function() {
    const bouncingError = document.getElementById('bouncingError');
    const errorToggle = document.getElementById('errorToggle');
    let posX = 50;
    let posY = 50;
    let velocityX = 0.3; 
    let velocityY = 0.3; 
    let isDragging = false;
    let isThrown = false;
    let throwVelocityX = 0;
    let throwVelocityY = 0;
    let isEnabled = false;
    
    function initializeError() {
        posX = Math.random() * 80 + 10;
        posY = Math.random() * 80 + 10;
        velocityX = Math.random() > 0.5 ? 0.3 : -0.3; 
        velocityY = Math.random() > 0.5 ? 0.3 : -0.3; 
        updatePosition();
    }
    
    errorToggle.addEventListener('click', function() {
        isEnabled = !isEnabled;
        
        if (isEnabled) {
            bouncingError.classList.add('active');
            errorToggle.classList.add('active');
            errorToggle.innerHTML = '<i class="fas fa-check-circle"></i>';
            errorToggle.title = "Hide Bouncing Error";
            initializeError();
            animateBounce();
        } else {
            bouncingError.classList.remove('active');
            errorToggle.classList.remove('active');
            errorToggle.innerHTML = '<i class="fas fa-times-circle"></i>';
            errorToggle.title = "Show Bouncing Error";
        }
    });
    
    function animateBounce() {
        if (!isEnabled || isDragging || isThrown) {
            requestAnimationFrame(animateBounce);
            return;
        }
        
        posX += velocityX;
        posY += velocityY;
        
        const errorWidth = 120; 
        const errorHeight = 80;
        const screenWidth = 100;
        const screenHeight = 100;
        
        if (posX <= 0 || posX >= screenWidth) {
            velocityX = -velocityX;
            posX = Math.max(0, Math.min(screenWidth, posX));
        }

        if (posY <= 0 || posY >= screenHeight) {
            velocityY = -velocityY;
            posY = Math.max(0, Math.min(screenHeight, posY));
        }
        
        updatePosition();
        requestAnimationFrame(animateBounce);
    }
    
    function updatePosition() {
        bouncingError.style.left = `calc(${posX}% - 60px)`; 
        bouncingError.style.top = `calc(${posY}% - 40px)`;
    }

    let dragStartX = 0;
    let dragStartY = 0;
    let dragStartTime = 0;
    
    bouncingError.addEventListener('mousedown', startDrag);
    bouncingError.addEventListener('touchstart', startDrag);
    
    function startDrag(e) {
        if (!isEnabled) return;
        
        e.preventDefault();
        isDragging = true;
        isThrown = false;
        bouncingError.style.cursor = 'grabbing';
        
        const clientX = e.type === 'touchstart' ? e.touches[0].clientX : e.clientX;
        const clientY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY;
        
        dragStartX = clientX;
        dragStartY = clientY;
        dragStartTime = Date.now();
        
        document.addEventListener('mousemove', drag);
        document.addEventListener('touchmove', drag);
        document.addEventListener('mouseup', endDrag);
        document.addEventListener('touchend', endDrag);
    }
    
    function drag(e) {
        if (!isEnabled || !isDragging) return;
        
        const clientX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX;
        const clientY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
        
        const deltaX = clientX - dragStartX;
        const deltaY = clientY - dragStartY;
        
        const windowWidth = window.innerWidth;
        const windowHeight = window.innerHeight;
        
        posX += (deltaX / windowWidth) * 100;
        posY += (deltaY / windowHeight) * 100;
        
        posX = Math.max(0, Math.min(100, posX));
        posY = Math.max(0, Math.min(100, posY));
        
        updatePosition();
        
        dragStartX = clientX;
        dragStartY = clientY;
    }
    
    function endDrag(e) {
        if (!isEnabled || !isDragging) return;
        
        isDragging = false;
        bouncingError.style.cursor = 'grab';
        
        const clientX = e.type === 'touchend' ? e.changedTouches[0].clientX : e.clientX;
        const clientY = e.type === 'touchend' ? e.changedTouches[0].clientY : e.clientY;
        
        const dragEndTime = Date.now();
        const dragDuration = dragEndTime - dragStartTime;
        
        const deltaX = clientX - dragStartX;
        const deltaY = clientY - dragStartY;
        
        if (dragDuration > 0) {
            const speedFactor = 0.2; 
            throwVelocityX = (deltaX / dragDuration) * speedFactor;
            throwVelocityY = (deltaY / dragDuration) * speedFactor;
            
            const maxVelocity = 3; 
            throwVelocityX = Math.max(-maxVelocity, Math.min(maxVelocity, throwVelocityX));
            throwVelocityY = Math.max(-maxVelocity, Math.min(maxVelocity, throwVelocityY));
            
            isThrown = true;
            bouncingError.classList.add('thrown');
            animateThrow();
        }
        
        document.removeEventListener('mousemove', drag);
        document.removeEventListener('touchmove', drag);
        document.removeEventListener('mouseup', endDrag);
        document.removeEventListener('touchend', endDrag);
    }
    
    function animateThrow() {
        if (!isEnabled || !isThrown) return;
        
        posX += throwVelocityX;
        posY += throwVelocityY;
        
        // Slow down when thrown
        throwVelocityX *= 0.98;
        throwVelocityY *= 0.98;
        
        // Bounce with reduced energy
        if (posX <= 0 || posX >= 100) {
            throwVelocityX = -throwVelocityX * 0.8;
            posX = Math.max(0, Math.min(100, posX));
        }
        if (posY <= 0 || posY >= 100) {
            throwVelocityY = -throwVelocityY * 0.8;
            posY = Math.max(0, Math.min(100, posY));
        }
        
        // Stop when very slow and return to normal bouncing
        if (Math.abs(throwVelocityX) < 0.05 && Math.abs(throwVelocityY) < 0.05) {
            isThrown = false;
            bouncingError.classList.remove('thrown');
            velocityX = throwVelocityX > 0 ? 0.3 : -0.3; 
            velocityY = throwVelocityY > 0 ? 0.3 : -0.3; 
            animateBounce();
        } else {
            updatePosition();
            requestAnimationFrame(animateThrow);
        }
    }
    initializeError();
});
</script>