<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<?php
session_start();

if(isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container">
    <form action="checklogin.php" method="post" id="loginForm">
        <h1>Login</h1>
        
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" class="form-control" required autocomplete="username">
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="pwd" class="form-control" required autocomplete="current-password">
                <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="button" id="loginButton">Login</button>
            <a href="index.php" class="button cbtn">Cancel</a>
        </div>
        
        <?php if(isset($_GET['errcode'])): ?>
            <div class="error">
                <img src="./image/assets/error.gif" class="error-icon" alt="Error">
                <?php 
                if($_GET['errcode'] == 1) {
                    echo 'Invalid username.';
                } elseif($_GET['errcode'] == 2) {
                    echo 'Invalid password.';
                } elseif($_GET['errcode'] == 3) {
                    echo 'Please login to access this page.';
                } else {
                    echo 'An unknown error occurred.';
                }
                ?>
            </div>
        <?php endif; ?>
    </form>
</div>

<style>
.button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    font-size: 1rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 45px;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    flex-shrink: 0;
    background: linear-gradient(135deg, #003366 0%, #166088 100%);
    color: #fff;
}

.button:hover {
    background: linear-gradient(135deg, #4fc3f7 0%, #00e1ff 100%);
    color: #212529;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 225, 255, 0.4);
    border-color: #003366;
}

.cbtn {
    background: linear-gradient(135deg, #b31217 0%, #e52d27 100%);
    color: #fff;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.cbtn:hover {
    background: linear-gradient(135deg, #ff1e2d 0%, #ff4d4d 100%);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 22px rgba(255, 30, 45, 0.55);
    border-color: #ff1e2d;
}

.password-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.password-toggle {
    position: absolute;
    right: 10px;
    background: none;
    border: none;
    cursor: pointer;
    color: #666;
    padding: 5px;
    z-index: 2;
}

.password-toggle:hover {
    color: #003366;
}

.error {
    color: #dc3545;
    font-size: 0.9em;
    margin-top: 5px;
    display: block;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: 20px;
}

.error-icon {
    width: 45px;
    height: 32px;
    border-radius: 6px; 
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    transition: border-color 0.3s ease;
    background-color: white !important;
    color: #000000 !important;
}

.form-control:focus {
    border-color: #003366;
    outline: none;
    box-shadow: 0 0 0 2px rgba(0, 51, 102, 0.1);
}

/* Fix Chrome autofill styles */
input:-webkit-autofill,
input:-webkit-autofill:hover, 
input:-webkit-autofill:focus, 
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 100px white inset !important;
    -webkit-text-fill-color: #000000 !important;
    background-color: white !important;
    color: #000000 !important;
    caret-color: #000000 !important;
}
input:-webkit-autofill {
    -webkit-text-fill-color: #000000 !important;
    -webkit-box-shadow: 0 0 0 100px white inset !important;
    background-clip: content-box !important;
}
input:-webkit-autofill::first-line {
    color: #000000 !important;
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    display: none;
}

.loading-spinner {
    width: 80px;
    height: 80px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.querySelector('.password-toggle');
    const loginForm = document.getElementById('loginForm');
    const loadingOverlay = document.createElement('div');
    loadingOverlay.className = 'loading-overlay';
    loadingOverlay.innerHTML = '<img src="./image/assets/loading.svg" class="loading-spinner" alt="Loading">';
    document.body.appendChild(loadingOverlay);

    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }
    loginForm.addEventListener('submit', function() {
        loadingOverlay.style.display = 'flex';
    });
});
</script>

<?php include 'includes/footer.php'; ?>