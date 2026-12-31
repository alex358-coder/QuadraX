<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$alreadyIn = !empty($_SESSION['officer_id']);
if ($alreadyIn) {
    header('Location: pages/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobile = trim($_POST['mobile_number'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($mobile === '' || $password === '') {
        $error = 'Please enter mobile number and password.';
    } else {
        require_once __DIR__ . '/../config/bootstrap.php';
        try {
            $pdo = Database::pdo();
            $stmt = $pdo->prepare(
                "SELECT id, department_id, full_name, designation, role,
                        mobile_number, email, password_plain, district, taluka,
                        is_active, can_override_department, can_manage_officers
                 FROM officers
                 WHERE mobile_number = :m
                 LIMIT 1"
            );
            $stmt->execute([':m' => $mobile]);
            $officer = $stmt->fetch();

            if (!$officer || !$officer['password_plain'] || $officer['password_plain'] !== $password) {
                $error = 'Invalid mobile number or password.';
            } elseif ((int)$officer['is_active'] !== 1) {
                $error = 'This officer account is not active.';
            } else {
                session_regenerate_id(true);
                $_SESSION['officer_id']      = (int)$officer['id'];
                $_SESSION['officer_name']    = $officer['full_name'];
                $_SESSION['officer_role']    = $officer['role'] ?? 'department';
                $_SESSION['officer_dept_id'] = (int)$officer['department_id'];
                $_SESSION['officer_district']= $officer['district'];
                $_SESSION['login_at']        = time();

                $pdo->prepare("UPDATE officers SET last_login_at = NOW() WHERE id = :id")
                    ->execute([':id' => $officer['id']]);

                header('Location: pages/dashboard.php');
                exit;
            }
        } catch (Throwable $e) {
            $error = 'Server error. Please try again.';
            error_log('[Loksetu admin login] ' . $e->getMessage());
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Loksetu Admin · Login</title>
<link rel="stylesheet" href="assets/css/tokens.css">
<link rel="stylesheet" href="assets/css/components.css">
<style>
  body {
    background: linear-gradient(135deg, #061C46 0%, #0B3A86 60%, #0755B5 100%);
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 24px;
  }
  .login-card {
    width: 100%;
    max-width: 420px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 24px 80px rgba(0,0,0,.35);
    padding: 40px 36px 36px;
  }
  .login-brand {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 26px;
  }
  .login-brand__mark {
    width: 56px; height: 56px;
    border-radius: 16px;
    background: linear-gradient(135deg, #092C68, #0755B5);
    display: grid;
    place-items: center;
    color: #fff;
    font-weight: 800;
    font-size: 22px;
    letter-spacing: .05em;
    margin-bottom: 12px;
  }
  .login-brand__name {
    font-size: 18px;
    font-weight: 800;
    color: #092C68;
    letter-spacing: .06em;
  }
  .login-brand__sub {
    font-size: 12px;
    color: #52647A;
    letter-spacing: .14em;
    text-transform: uppercase;
    margin-top: 4px;
  }
  .login-error {
    background: #FEE2E2;
    color: #B91C1C;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 16px;
    border: 1px solid #FECACA;
  }
  .login-hint {
    font-size: 12px;
    color: #52647A;
    text-align: center;
    margin-top: 18px;
  }
</style>
</head>
<body>

<form class="login-card" method="post" autocomplete="off">
  <div class="login-brand">
    <div class="login-brand__mark">L</div>
    <div class="login-brand__name">LOKSETU</div>
    <div class="login-brand__sub">Admin Panel</div>
  </div>

  <?php if ($error !== ''): ?>
    <div class="login-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="field">
    <label class="field__label" for="mobile">Mobile number</label>
    <input class="input" id="mobile" name="mobile_number" type="tel"
           maxlength="10" required value="<?= htmlspecialchars($_POST['mobile_number'] ?? '') ?>"
           placeholder="10-digit mobile number">
  </div>

  <div class="field">
    <label class="field__label" for="password">Password</label>
    <input class="input" id="password" name="password" type="password"
           required placeholder="Enter your password">
  </div>

  <button class="btn btn--primary btn--full" type="submit" style="margin-top:8px">
    Sign in
  </button>

  <div class="login-hint">Use the credentials provided by the Head Officer.</div>
</form>

</body>
</html>