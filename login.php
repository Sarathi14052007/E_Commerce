<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
initAuth();

$redirect = safeRedirectPath($_GET['redirect'] ?? $_POST['redirect'] ?? ($_SESSION['redirect_after_login'] ?? ''));
if ($redirect !== 'index.php') {
    $_SESSION['redirect_after_login'] = $redirect;
}
$redirectParam = $redirect !== 'index.php' ? 'redirect=' . urlencode($redirect) : '';
$loginAction = 'login.php' . ($redirectParam ? '?' . $redirectParam : '');
$registerAction = 'login.php?mode=register' . ($redirectParam ? '&' . $redirectParam : '');
$registerLink = 'login.php?mode=register' . ($redirectParam ? '&' . $redirectParam : '');
$signInLink = 'login.php' . ($redirectParam ? '?' . $redirectParam : '');
$notice = $redirect === 'checkout.php' ? 'Please sign in to continue to checkout.' : '';

if (isLoggedIn()) {
    unset($_SESSION['redirect_after_login']);
    header('Location: ' . ($redirect !== 'index.php' ? $redirect : (isAdmin() ? 'admin.php' : 'index.php')));
    exit;
}

$mode = ($_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($mode === 'register') {
        $error = registerUser(
            trim($_POST['username'] ?? ''),
            trim($_POST['email'] ?? ''),
            $_POST['password'] ?? ''
        );
        if (!$error) {
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . ($redirect !== 'index.php' ? $redirect : 'index.php'));
            exit;
        }
    } else {
        $error = loginUser(
            trim($_POST['username'] ?? ''),
            $_POST['password'] ?? ''
        );
        if (!$error) {
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . ($redirect !== 'index.php' ? $redirect : (isAdmin() ? 'admin.php' : 'index.php')));
            exit;
        }
    }
}

$pageTitle = $mode === 'register' ? 'Create Account' : 'Sign In';
require_once 'includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <div class="ornament-line"><span>⚜</span></div>
        <h1><?= $mode === 'register' ? 'Create Account' : 'Sign In' ?></h1>
        <p><?= $mode === 'register' ? 'Join the Heritage family' : 'Welcome back to Heritage Footwear' ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="auth-wrap">
            <div class="auth-card">
                <?php if ($notice): ?>
                <div class="alert alert-info"><?= htmlspecialchars($notice) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($mode === 'register'): ?>
                <form method="POST" action="<?= htmlspecialchars($registerAction) ?>">
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Choose a username">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="Your email address">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Create a password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                    <p class="auth-switch">Already have an account? <a href="<?= htmlspecialchars($signInLink) ?>">Sign In</a></p>
                </form>
                <?php else: ?>
                <form method="POST" action="<?= htmlspecialchars($loginAction) ?>">
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Enter your username">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                    <p class="auth-switch">Don't have an account? <a href="<?= htmlspecialchars($registerLink) ?>">Create Account</a></p>
                </form>
                <div class="auth-demo">
                    <p><strong>Demo Admin:</strong> admin / admin123</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
