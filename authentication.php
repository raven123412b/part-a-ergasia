<!DOCTYPE html> 
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register & Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="stylesheet" href="assets/css/library.css?v=10">
    <script defer src="assets/js/library-nav.js"></script>
</head>
<body class="auth-page site-page">
    <?php require __DIR__ . '/includes/navbar.php'; ?>
    <main class="library-auth">
        <div class="auth-view" id="signUp" hidden>
            <article class="message auth-message" id="register-message" tabindex="-1" hidden
                aria-labelledby="register-message-title" aria-describedby="register-message-body">
                <div class="message-header">
                    <p id="register-message-title"></p>
                    <button type="button" class="delete" aria-label="Dismiss message"></button>
                </div>
                <div class="message-body" id="register-message-body"></div>
            </article>
            <div class="auth-card">
                <h1 class="form-title">Register</h1>
                 <form method="post" action="register.php">
                     <div class="input-group">
                        <label for="signup-username">Username</label>
                        <div class="field-control">
                            <i class="fa-solid fa-user field-icon" aria-hidden="true"></i>
                            <input type="text" name="username" id="signup-username" autocomplete="username" maxlength="50" placeholder="Enter username" aria-describedby="signup-username-error" required>
                        </div>
                        <p id="signup-username-error" class="help is-danger" hidden></p>
                     </div>
                     <div class="input-group">
                        <label for="signup-email">Email</label>
                        <div class="field-control">
                            <i class="fa-solid fa-envelope field-icon" aria-hidden="true"></i>
                            <input type="email" name="email" id="signup-email" autocomplete="email" maxlength="255" placeholder="Enter your email" aria-describedby="signup-email-error" required>
                        </div>
                        <p id="signup-email-error" class="help is-danger" hidden></p>
                     </div>
                     <div class="input-group">
                         <label for="signup-password">Password</label>
                         <div class="field-control password-control">
                             <i class="fa-solid fa-lock field-icon" aria-hidden="true"></i>
                             <input type="password" name="password" id="signup-password" autocomplete="new-password"
                                 pattern="(?=.*\p{Nd})(?=.*[\p{P}\p{S}]).{9,72}" placeholder="Create your password" aria-describedby="signup-password-help signup-password-error" required>
                             <button type="button" class="password-toggle" aria-label="Show password" aria-controls="signup-password">
                                 <i class="fa-solid fa-eye" aria-hidden="true"></i>
                             </button>
                         </div>
                         <p id="signup-password-error" class="help is-danger" hidden></p>
                         <p id="signup-password-help" class="help">Use at least 9 characters with a digit and a special character, such as ! or #. Maximum 72 bytes.</p>
                     </div>
                     <div class="input-group">
                         <label for="signup-password-confirmation">Confirm Password</label>
                         <div class="field-control password-control">
                             <i class="fa-solid fa-lock field-icon" aria-hidden="true"></i>
                             <input type="password" name="password_confirmation" id="signup-password-confirmation" autocomplete="new-password"
                                 placeholder="Re-enter your password" aria-describedby="signup-password-confirmation-error" required>
                             <button type="button" class="password-toggle" aria-label="Show password confirmation"
                                 aria-controls="signup-password-confirmation" data-visibility-label="password confirmation">
                                 <i class="fa-solid fa-eye" aria-hidden="true"></i>
                             </button>
                         </div>
                         <p id="signup-password-confirmation-error" class="help is-danger" hidden></p>
                     </div>
                     <fieldset class="role-selection">
                         <legend>Select Your Role</legend>
                         <div class="role-options">
                             <label class="role-option">
                                 <input type="radio" name="role" value="member" checked>
                                 <span><i class="fa-solid fa-user" aria-hidden="true"></i> Member</span>
                             </label>
                             <label class="role-option">
                                 <input type="radio" name="role" value="librarian">
                                 <span><i class="fa-solid fa-book-open" aria-hidden="true"></i> Librarian</span>
                             </label>
                         </div>
                     </fieldset>
                     <div class="input-group">
                         <label for="registration-code">Registration Code</label>
                         <div class="field-control password-control">
                             <i class="fa-solid fa-key field-icon" aria-hidden="true"></i>
                             <input type="password" name="registrationCode" id="registration-code" placeholder="Enter registration code" aria-describedby="registration-code-error" required>
                             <button type="button" class="password-toggle" aria-label="Show registration code" aria-controls="registration-code" data-visibility-label="registration code">
                                 <i class="fa-solid fa-eye" aria-hidden="true"></i>
                             </button>
                         </div>
                         <p id="registration-code-error" class="help is-danger" hidden></p>
                     </div>
                     <input type="submit" class="btn" value="Sign Up" name="signUp">
                 </form>
                 <div class="links">
                    <p>Already have account ?</p>
                    <a href="#signIn">Sign In</a>
                 </div>
            </div>
        </div>

        <div class="auth-view" id="signIn">
            <article class="message auth-message" id="login-message" tabindex="-1" hidden
                aria-labelledby="login-message-title" aria-describedby="login-message-body">
                <div class="message-header">
                    <p id="login-message-title"></p>
                    <button type="button" class="delete" aria-label="Dismiss message"></button>
                </div>
                <div class="message-body" id="login-message-body"></div>
            </article>
            <div class="auth-card">
                <h1 class="form-title">Sign In</h1>
                 <form method="post" action="login.php">
                     <div class="input-group">
                        <label for="signin-email">Email</label>
                        <div class="field-control">
                            <i class="fa-solid fa-envelope field-icon" aria-hidden="true"></i>
                            <input type="email" name="email" id="signin-email" autocomplete="username" maxlength="255" placeholder="Enter your email" aria-describedby="signin-email-error" required>
                        </div>
                        <p id="signin-email-error" class="help is-danger" hidden></p>
                     </div>
                     <div class="input-group">
                         <label for="signin-password">Password</label>
                         <div class="field-control password-control">
                             <i class="fa-solid fa-lock field-icon" aria-hidden="true"></i>
                             <input type="password" name="password" id="signin-password" autocomplete="current-password" placeholder="Enter your password" aria-describedby="signin-password-error" required>
                             <button type="button" class="password-toggle" aria-label="Show password" aria-controls="signin-password">
                                 <i class="fa-solid fa-eye" aria-hidden="true"></i>
                             </button>
                         </div>
                         <p id="signin-password-error" class="help is-danger" hidden></p>
                     </div>
                     <p class="recover">
                       <a href="#">Recover Password</a>
                     </p>
                     <input type="submit" class="btn" value="Sign In" name="signIn">
                 </form>
                 <div class="links">
                    <p>Don't have account yet?</p>
                    <a href="#signUp">Sign Up</a>
                 </div>
            </div>
        </div>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/auth.js"></script>
</body>
</html>
