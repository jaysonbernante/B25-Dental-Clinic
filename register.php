<?php
session_start();
include 'component/log_reg_top.php';
include 'action/connection.php';
include 'action/register_action.php';
?>

<div class="auth-wrapper reveal active delay-200"> 
    <div class="register-container">
        <h2>Sign Up</h2>

        <div id="auth-alert-container">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
        </div>

        <form method="POST" action="register.php" id="registerForm">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input
    type="text"
    name="name"
    id="fullname"
    class="form-control"
    placeholder="Juan Dela Cruz"
    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
    required
    minlength="3"
    pattern="^[A-Za-z ]+$"
    title="Letters and spaces only"
    autocomplete="name"
>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
    type="email"
    name="email"
    id="email"
    class="form-control"
    placeholder="example@gmail.com"
    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
    required
>
<div id="emailError" class="alert alert-danger" style="display:none;">
    <i class="fa-solid fa-circle-exclamation"></i>
    Please enter a complete Gmail address (example@gmail.com)
</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                    minlength="8"
                    pattern="^(?=.*[A-Za-z])(?=.*\d).{8,}$"
                    title="At least 8 characters, with letters and numbers">
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <div class="mb-3" style="font-size: 13px; color:#666; margin-top:8px;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <input
                        type="checkbox"
                        name="terms"
                        id="terms"
                        required
                        style="flex-shrink:0; width:16px; height:16px;"
                    >
                    <label for="terms" style="margin:0; line-height:1.5; cursor:pointer; flex:1;">
                        I agree to the
                        <a href="terms.php" target="_blank" style="color:#ff6b9d; text-decoration:none; font-weight:600;">
                            Terms &amp; Conditions
                        </a>
                        and understand how my data may be used by B25 Dental Clinic.
                    </label>
                </div>
            </div>

            <button type="submit" id="registerBtn" class="btn-primary">Sign Up</button>
            
            <div style="text-align: center; margin-top: 20px;">
                <span style="font-size: 13px; color: #777;">Already have an account? </span>
                <a href="login.php" style="color: #ff6b9d; text-decoration: none; font-weight: 600;">Sign In</a>
            </div>
        </form>
    </div>
</div>
<script>

document.addEventListener("DOMContentLoaded", function(){

    const nameInput = document.getElementById("fullname");
    const emailInput = document.getElementById("email");
    const emailError = document.getElementById("emailError");

    // FULL NAME: allow letters and spaces only
    nameInput.addEventListener("input", function(){
        this.value = this.value.replace(/[^A-Za-z ]/g, "");
    });

    // EMAIL: require @gmail.com
    emailInput.addEventListener("blur", function(){

        const value = this.value.toLowerCase();

        if(!value.match(/^[a-zA-Z0-9._%+-]+@gmail\.com$/)){
            emailError.style.display = "block";
        } else {
            emailError.style.display = "none";
        }

    });

    emailInput.addEventListener("input", function(){

        const value = this.value.toLowerCase();

        if(value.match(/^[a-zA-Z0-9._%+-]+@gmail\.com$/)){
            emailError.style.display = "none";
        }

    });

});

</script>
<?php include 'component/index_bottom.php'; ?>