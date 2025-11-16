<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<?php
session_start();
if(!isset($_SESSION['id'])) {
    header("Location: login.php?errcode=2");
    exit();
}

include 'includes/connectDB.php';

try {
    $stmt = $pdo->prepare("SELECT u.UserName, u.Password, c.* FROM Users u 
                          JOIN Customer c ON u.UserID = c.UserID 
                          WHERE u.UserID = ?");
    $stmt->execute([$_SESSION['id']]);
    $user = $stmt->fetch();
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}

$errors = [];
$input = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $errors['name'] = "Please enter your name";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $_POST["name"])) {
        $errors['name'] = "Only letters and white space allowed";
    } else {
        $input['name'] = $_POST['name'];
    }

    if (empty($_POST["uname"])) {
        $errors['uname'] = "Please enter your Username";
    } else {
        $input['uname'] = $_POST['uname'];
    }

    if (empty($_POST["upassword"])) {
        $errors['upassword'] = "Please enter your Password";
    } elseif (!preg_match("/^(?=.*[0-9])(?=.*[!@#$%^&*()_+\-=\[\]{};':\"\\|,.<>\/?])[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};':\"\\|,.<>\/?]{8,}$/", $_POST["upassword"])) {
        $errors['upassword'] = "Password must be at least 8 characters long and contain at least 1 number and 1 special character";
    } else {
        $input['upassword'] = $_POST['upassword'];
    }

    if (empty($_POST["ic"])) {
        $errors['ic'] = "Please enter your IC number";
    } elseif (!preg_match("/^[0-9]{6}-[0-9]{2}-[0-9]{4}$/", $_POST["ic"])) {
        $errors['ic'] = "Please enter a valid IC number format: xxxxxx-xx-xxxx";
    } else {
        $input['ic'] = $_POST['ic'];
    }

    if (empty($_POST["email"])) {
        $errors['email'] = "Please enter your email address";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    } else {
        $input['email'] = $_POST['email'];
    }

    if (empty($_POST["contact"])) {
        $errors['contact'] = "Please enter your phone number";
    } elseif (!preg_match("/^[0-9]{2}-[0-9]{7,8}$/", $_POST["contact"])) {
        $errors['contact'] = "Please enter a valid phone number format: xx-xxxxxxx (e.g., 03-004378425)";
    } else {
        $input['contact'] = $_POST['contact'];
    }

    if (empty($_POST["gender"])) {
        $errors['gender'] = "Gender is required!";
    } else {
        $input['gender'] = $_POST['gender'];
    }

    if (empty($_POST["address"])) {
        $errors['address'] = "Please enter your address";
    } else {
        $input['address'] = $_POST['address'];
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Update user
            $stmt = $pdo->prepare("UPDATE Users SET UserName = ?, Password = ? WHERE UserID = ?");
            $stmt->execute([$input['uname'], $input['upassword'], $_SESSION['id']]);
            
            // Update customer
            $stmt = $pdo->prepare("UPDATE Customer SET 
                CustomerName = ?,
                CustomerPhone = ?,
                CustomerIC = ?,
                CustomerEmail = ?,
                CustomerAddress = ?,
                CustomerGender = ?
                WHERE UserID = ?");
            $stmt->execute([
                $input['name'],
                $input['contact'],
                $input['ic'],
                $input['email'],
                $input['address'],
                $input['gender'],
                $_SESSION['id']
            ]);
            
            $pdo->commit();
            $_SESSION['name'] = $input['name'];
            header("Location: index.php");
            exit();
        } catch(PDOException $e) {
            $pdo->rollBack();
            $errors['database'] = "Update failed: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" id="editForm">
        <h1>Edit Profile</h1>
        
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?= isset($input['name']) ? $input['name'] : $user['CustomerName'] ?>" required>
            <?php if(isset($errors['name'])): ?>
                <span class="error"><?= $errors['name'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="uname">Username:</label>
            <input type="text" id="uname" name="uname" class="form-control" 
                   value="<?= isset($input['uname']) ? $input['uname'] : $user['UserName'] ?>" required>
            <?php if(isset($errors['uname'])): ?>
                <span class="error"><?= $errors['uname'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="upassword">Password:</label>
            <div class="password-wrapper">
                <input type="password" id="upassword" name="upassword" class="form-control" 
                       value="<?= isset($input['upassword']) ? $input['upassword'] : $user['Password'] ?>" required>
                <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="password-requirements" id="passwordRequirements">
                <small>Password requirements:</small>
                <ul>
                    <li id="req-length" class="requirement-item">✓ At least 8 characters</li>
                    <li id="req-number" class="requirement-item">✓ At least 1 number (0-9)</li>
                    <li id="req-special" class="requirement-item">✓ At least 1 special character</li>
                </ul>
            </div>
            <div class="password-strength">
                <div class="strength-bar" id="strength-bar"></div>
            </div>
            <?php if(isset($errors['upassword'])): ?>
                <span class="error"><?= $errors['upassword'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="ic">IC Number:</label>
            <input type="text" id="ic" name="ic" class="form-control" 
                   value="<?= isset($input['ic']) ? $input['ic'] : $user['CustomerIC'] ?>" placeholder="xxxxxx-xx-xxxx" required>
            <?php if(isset($errors['ic'])): ?>
                <span class="error"><?= $errors['ic'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?= isset($input['email']) ? $input['email'] : $user['CustomerEmail'] ?>" placeholder="example@email.com" required>
            <?php if(isset($errors['email'])): ?>
                <span class="error"><?= $errors['email'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="contact">Mobile Number:</label>
            <input type="tel" id="contact" name="contact" class="form-control" 
                   value="<?= isset($input['contact']) ? $input['contact'] : $user['CustomerPhone'] ?>" placeholder="03-004378425" required>
            <?php if(isset($errors['contact'])): ?>
                <span class="error"><?= $errors['contact'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label>Gender:</label>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" id="male" name="gender" value="Male" <?= ((isset($input['gender']) && $input['gender'] == "Male") || (!isset($input['gender']) && $user['CustomerGender'] == "Male")) ? "checked" : "" ?> required>
                    <label for="male" class="radio-label">Male</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="female" name="gender" value="Female" <?= ((isset($input['gender']) && $input['gender'] == "Female") || (!isset($input['gender']) && $user['CustomerGender'] == "Female")) ? "checked" : "" ?>>
                    <label for="female" class="radio-label">Female</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="other" name="gender" value="Other" <?= ((isset($input['gender']) && $input['gender'] == "Other") || (!isset($input['gender']) && $user['CustomerGender'] == "Other")) ? "checked" : "" ?>>
                    <label for="other" class="radio-label">Other</label>
                </div>
            </div>
            <?php if(isset($errors['gender'])): ?>
                <span class="error"><?= $errors['gender'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="address">Address:</label>
            <textarea id="address" name="address" cols="50" rows="5" class="form-control" required><?= isset($input['address']) ? $input['address'] : $user['CustomerAddress'] ?></textarea>
            <?php if(isset($errors['address'])): ?>
                <span class="error"><?= $errors['address'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="button">Save Changes</button>
            <a href="index.php" class="button cbtn">Cancel</a>
        </div>
        
        <?php if(isset($errors['database'])): ?>
            <div class="error"><?= $errors['database'] ?></div>
        <?php endif; ?>
    </form>
</div>

<style>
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

.password-requirements {
    margin-top: 8px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 5px;
    font-size: 0.9em;
    transition: all 0.3s ease;
    opacity: 1;
    max-height: 100px;
    overflow: hidden;
}

.password-requirements.hidden {
    opacity: 0;
    max-height: 0;
    padding-top: 0;
    padding-bottom: 0;
    margin-top: 0;
    margin-bottom: 0;
}

.password-requirements ul {
    margin: 5px 0 0 0;
    padding-left: 20px;
}

.requirement-item {
    margin-bottom: 3px;
    transition: all 0.3s ease;
    font-size: 0.85em;
    opacity: 1;
    max-height: 20px;
    overflow: hidden;
}

.requirement-item.valid {
    color: #28a745;
    font-weight: 500;
    opacity: 0;
    max-height: 0;
    margin-bottom: 0;
}

.requirement-item.invalid {
    color: #dc3545;
}

.password-strength {
    margin-top: 8px;
    height: 4px;
    border-radius: 2px;
    background: #e9ecef;
    overflow: hidden;
}

.strength-bar {
    height: 100%;
    width: 0%;
    transition: width 0.3s ease, background-color 0.3s ease;
}

.strength-weak { background-color: #dc3545; width: 33%; }
.strength-medium { background-color: #ffc107; width: 66%; }
.strength-strong { background-color: #28a745; width: 100%; }

.radio-group {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
}

.radio-option {
    display: flex;
    align-items: center;
}

.radio-label {
    display: inline-flex;
    align-items: center;
    cursor: pointer;
    padding: 10px 16px;
    border-radius: 8px;
    transition: all 0.3s ease;
    background: white;
    font-size: 14px;
    margin: 0;
    border: 1px solid #e0e0e0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    color: #000000 !important;
}

.radio-label:hover {
    background-color: #f8f9fa;
    box-shadow: 0 4px 8px rgba(0, 51, 102, 0.15);
    transform: translateY(-1px);
}

input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

input[type="radio"]:focus + .radio-label {
    box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.2);
}

input[type="radio"]:checked + .radio-label {
    background-color: #003366;
    color: white !important;
    border-color: #003366;
    box-shadow: 0 4px 12px rgba(0, 51, 102, 0.25);
}

.error {
    color: #dc3545;
    font-size: 0.9em;
    margin-top: 5px;
    display: block;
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

input:-webkit-autofill,
input:-webkit-autofill:hover, 
input:-webkit-autofill:focus, 
input:-webkit-autofill:active,
textarea:-webkit-autofill,
textarea:-webkit-autofill:hover, 
textarea:-webkit-autofill:focus, 
textarea:-webkit-autofill:active {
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
    color: #fff !important;
}

.button:hover {
    background: linear-gradient(135deg, #4fc3f7 0%, #00e1ff 100%);
    color: #212529 !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 225, 255, 0.4);
    border-color: #003366;
}

.cbtn {
    background: linear-gradient(135deg, #b31217 0%, #e52d27 100%);
    color: #fff !important;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.cbtn:hover {
    background: linear-gradient(135deg, #ff1e2d 0%, #ff4d4d 100%);
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 22px rgba(255, 30, 45, 0.55);
    border-color: #ff1e2d;
}

.container {
    color: #000000 !important;
}

h1 {
    color: #000000 !important;
}

label {
    color: #000000 !important;
}

small {
    color: #000000 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('upassword');
    const passwordToggle = document.querySelector('.password-toggle');
    const passwordRequirements = document.getElementById('passwordRequirements');
    const reqLength = document.getElementById('req-length');
    const reqNumber = document.getElementById('req-number');
    const reqSpecial = document.getElementById('req-special');
    const strengthBar = document.getElementById('strength-bar');
    const editForm = document.getElementById('editForm');

    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    passwordInput.addEventListener('focus', function() {
        passwordRequirements.classList.remove('hidden');
        [reqLength, reqNumber, reqSpecial].forEach(req => {
            req.classList.remove('valid');
        });
    });

    passwordInput.addEventListener('blur', function() {
        const password = this.value;
        const allRequirementsMet = password.length >= 8 && 
                                 /[0-9]/.test(password) && 
                                 /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
        
        if (allRequirementsMet) {
            setTimeout(() => {
                passwordRequirements.classList.add('hidden');
            }, 300);
        }
    });

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        
        const hasMinLength = password.length >= 8;
        const hasNumber = /[0-9]/.test(password);
        const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
        
        updateRequirement(reqLength, hasMinLength);
        updateRequirement(reqNumber, hasNumber);
        updateRequirement(reqSpecial, hasSpecial);
        
        updatePasswordStrength(password);
        
        const allRequirementsMet = hasMinLength && hasNumber && hasSpecial;
        if (allRequirementsMet) {
            passwordRequirements.style.opacity = '0.7';
        } else {
            passwordRequirements.style.opacity = '1';
        }
    });

    function updateRequirement(element, isValid) {
        if (isValid) {
            element.classList.add('valid');
            element.classList.remove('invalid');
        } else {
            element.classList.add('invalid');
            element.classList.remove('valid');
        }
    }

    function updatePasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 8) strength += 1;
        if (password.length >= 12) strength += 1;
        if (/[0-9]/.test(password)) strength += 1;
        if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength += 1;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 1;
        
        strengthBar.className = 'strength-bar';
        if (password.length === 0) {
            strengthBar.style.width = '0%';
        } else if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
        } else if (strength <= 4) {
            strengthBar.classList.add('strength-medium');
        } else {
            strengthBar.classList.add('strength-strong');
        }
    }

    editForm.addEventListener('submit', function(e) {
        const password = passwordInput.value;
        
        if (!validatePassword(password)) {
            e.preventDefault();
            passwordRequirements.classList.remove('hidden');
            [reqLength, reqNumber, reqSpecial].forEach(req => {
                req.classList.remove('valid');
            });
            passwordInput.focus();
        }
    });

    function validatePassword(password) {
        const hasMinLength = password.length >= 8;
        const hasNumber = /[0-9]/.test(password);
        const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
        
        return hasMinLength && hasNumber && hasSpecial;
    }

    const icInput = document.getElementById('ic');
    if (icInput) {
        icInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d-]/g, '');
            
            if (!value.includes('-') && value.length > 6) {
                value = value.substring(0, 6) + '-' + value.substring(6);
            }
            if (value.length > 9 && value.charAt(9) !== '-') {
                value = value.substring(0, 9) + '-' + value.substring(9);
            }
            
            if (value.length > 14) {
                value = value.substring(0, 14);
            }
            
            e.target.value = value;
        });
        
        icInput.addEventListener('blur', function() {
            const value = this.value;
            if (value && !/^\d{6}-\d{2}-\d{4}$/.test(value)) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '';
            }
        });
    }

    const phoneInput = document.getElementById('contact');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d-]/g, '');
            if (!value.includes('-') && value.length > 2) {
                value = value.substring(0, 2) + '-' + value.substring(2);
            }
            if (value.length > 11) {
                value = value.substring(0, 11);
            }
            
            e.target.value = value;
        });
        
        phoneInput.addEventListener('blur', function() {
            const value = this.value;
            if (value && !/^\d{2}-\d{7,8}$/.test(value)) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '';
            }
        });
    }

    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const value = this.value;
            if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '';
            }
        });
    }
});
</script>
<?php include 'includes/footer.php'; ?>