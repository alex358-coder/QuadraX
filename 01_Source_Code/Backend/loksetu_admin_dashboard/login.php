<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) session_start();

$alreadyIn = !empty($_SESSION['officer_id']);

if ($alreadyIn) {
    header('Location: pages/dashboard.php');
    exit;
}

$error = '';
$departments = [];

// Load departments for the dropdown
require_once __DIR__ . '/../config/bootstrap.php';

try {
    $pdo = Database::pdo();
    $departments = $pdo->query(
        "SELECT id, code, name_en FROM departments WHERE is_active = 1 ORDER BY name_en"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    error_log('[login] departments fetch: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobile = trim($_POST['mobile_number'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $selectedDeptId = isset($_POST['department_id']) ? (int)$_POST['department_id'] : 0;

    if ($mobile === '' || $password === '') {
        $error = 'Please enter mobile number and password.';
    } else {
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

                $_SESSION['officer_id'] = (int)$officer['id'];
                $_SESSION['officer_name'] = $officer['full_name'];
                $_SESSION['officer_role'] = $officer['role'] ?? 'department';
                $_SESSION['officer_dept_id'] = (int)$officer['department_id'];
                $_SESSION['officer_district'] = $officer['district'];
                $_SESSION['login_at'] = time();

                // Save selected department from the login dropdown
                if ($selectedDeptId > 0) {
                    $dStmt = $pdo->prepare("SELECT id, name_en FROM departments WHERE id = :id LIMIT 1");
                    $dStmt->execute([':id' => $selectedDeptId]);
                    $deptRow = $dStmt->fetch(PDO::FETCH_ASSOC);
                    if ($deptRow) {
                        $_SESSION['selected_dept_id']   = (int)$deptRow['id'];
                        $_SESSION['selected_dept_name'] = $deptRow['name_en'];
                    }
                } else {
                    $_SESSION['selected_dept_id']   = 0;
                    $_SESSION['selected_dept_name'] = 'Head Officer';
                }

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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
            font-family: 'Inter', Arial, sans-serif;
            background: #ffffff;
            color: #243746;
        }

        .split {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            background: #ffffff;
        }

        .split__left {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 40px 48px;
            color: #ffffff;
            background-color: #e8eef2;
            background-image: url("assets/img/login-hero.png");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        .split__left::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(0, 0, 0, 0.22) 0%,
                rgba(0, 0, 0, 0.05) 35%,
                rgba(0, 0, 0, 0.20) 60%,
                rgba(0, 0, 0, 0.75) 100%
            );
            pointer-events: none;
            z-index: 1;
        }

        .split__brand,
        .split__hero,
        .split__foot {
            position: relative;
            z-index: 2;
        }

        .split__brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .split__brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.4);
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 23px;
            color: #ffffff;
        }

        .split__brand-name {
            font-weight: 800;
            font-size: 19px;
            letter-spacing: 2px;
            color: #ffffff;
        }

        .split__brand-sub {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #f1f5f9;
        }

        .split__hero {
            max-width: 520px;
            margin-top: auto;
            margin-bottom: 32px;
            padding-top: 40px;
        }

        .split__hero-eyebrow {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #ffffff;
            margin-bottom: 14px;
        }

        .split__hero-title {
            font-size: clamp(30px, 3.1vw, 48px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -1px;
            margin: 0 0 16px;
            color: #ffffff;
        }

        .split__hero-text {
            font-size: 15px;
            line-height: 1.7;
            color: #f1f5f9;
            margin: 0;
        }

        .split__foot {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 12px;
            color: #e2e8f0;
        }

        .split__right {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: 40px 32px;
            background: #ffffff;
        }

        .glass-card {
            width: 100%;
            max-width: 460px;
            padding: 24px 0;
            background: #ffffff;
            color: #243746;
            border: none;
            border-radius: 0;
            box-shadow: none;
        }

        .glass-emblem {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin: 0 auto 24px;
        }

        .glass-emblem img {
            display: block;
            width: 110px;
            height: 110px;
            max-width: 100%;
            object-fit: contain;
            object-position: center;
            filter: none;
        }

        .glass-card__title {
            font-size: clamp(26px, 2.3vw, 34px);
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.8px;
            color: #286783;
            margin: 0 0 8px;
            text-align: center;
        }

        .glass-card__sub {
            font-size: 14px;
            line-height: 1.5;
            color: #64748b;
            margin: 0 0 32px;
            text-align: center;
        }

        .field {
            margin-bottom: 20px;
        }

        .field__label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            color: #243746;
            margin-bottom: 8px;
        }

        .field__wrap {
            position: relative;
            width: 100%;
        }

        .field__wrap svg {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: #8295a5;
            pointer-events: none;
        }

        .field__input,
        .field__select {
            display: block;
            width: 100%;
            height: 58px;
            background: #ffffff;
            border: 1px solid #a6bac7;
            border-radius: 8px;
            color: #172b4d;
            font-family: inherit;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .field__input {
            padding: 0 16px 0 48px;
        }

        .field__select {
            padding: 0 16px;
            cursor: pointer;
        }

        .field__input::placeholder {
            color: #8493a3;
            opacity: 1;
        }

        .field__input:focus,
        .field__select:focus {
            border-color: #286783;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(40, 103, 131, 0.12);
        }

        .btn-submit {
            width: 100%;
            height: 58px;
            margin-top: 12px;
            border-radius: 8px;
            border: none;
            background: #286783;
            color: #ffffff;
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .btn-submit:hover {
            background: #1e526c;
            box-shadow: 0 4px 12px rgba(40, 103, 131, 0.2);
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        .btn-submit svg {
            width: 18px;
            height: 18px;
        }

        .glass-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .glass-error svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .glass-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
            text-align: center;
            line-height: 1.7;
        }

        @media (max-width: 1100px) {
            .split__left {
                padding: 32px;
            }

            .split__right {
                padding: 32px 24px;
            }

            .split__hero-title {
                font-size: 34px;
            }
        }

        @media (max-width: 768px) {
            .split {
                grid-template-columns: minmax(0, 1fr);
            }

            .split__left {
                min-height: 300px;
                padding: 24px;
                background-position: center;
            }

            .split__hero {
                margin-bottom: 0;
                padding-top: 28px;
            }

            .split__hero-title {
                font-size: 28px;
                line-height: 1.2;
            }

            .split__hero-eyebrow {
                font-size: 10px;
                letter-spacing: 1px;
            }

            .split__hero-text {
                font-size: 13px;
            }

            .split__foot {
                display: none;
            }

            .split__right {
                padding: 28px 24px;
            }

            .glass-card {
                padding: 8px 0;
            }

            .glass-emblem {
                margin-bottom: 16px;
            }

            .glass-emblem img {
                width: 65px;
                height: 85px;
            }

            .glass-card__title {
                font-size: 26px;
            }

            .glass-card__sub {
                margin-bottom: 24px;
            }

            .field__input,
            .btn-submit,
            .field__select {
                height: 52px;
            }
        }

        @media (max-width: 400px) {
            .split__left {
                padding: 20px;
            }

            .split__right {
                padding: 24px 18px;
            }

            .split__hero-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="split">

    <aside class="split__left">
        <div class="split__brand">
            <!--<div class="split__brand-mark">L</div>-->
            <div>
                <!--<div class="split__brand-name">LOKSETU</div>-->
                <!--<div class="split__brand-sub">Admin Panel</div>-->
            </div>
        </div>

        <div class="split__hero">
            <div class="split__hero-eyebrow">Government Grievance Redressal</div>
            <h1 class="split__hero-title">Serving citizens<br>faster, one complaint<br>at a time.</h1>
            <p class="split__hero-text">
                Officer workspace for Loksetu — review complaints, assign departments, track resolution and act on escalations.
            </p>
        </div>

        <div class="split__foot">
            <span>Nanded · Maharashtra</span>
            <span>v1.0</span>
        </div>
    </aside>

    <main class="split__right">
        <form class="glass-card" method="post" autocomplete="off">

            <div class="glass-emblem">
                <img src="assets/img/gov-emblem.png" alt="Government Emblem"
                     onerror="this.style.display='none'">
            </div>

            <h2 class="glass-card__title">Login to Your Account</h2>
            <p class="glass-card__sub">Officer workspace · Loksetu</p>

            <?php if ($error !== ''): ?>
                <div class="glass-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4M12 16h.01"/>
                    </svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- NEW: Department Selection -->
            <div class="field">
                <label class="field__label" for="department_id">Select Department</label>
                <div class="field__wrap">
                    <select class="field__select" id="department_id" name="department_id" required>
                        <option value="0" <?= (isset($_POST['department_id']) && (int)$_POST['department_id'] === 0) ? 'selected' : '' ?>>
                            Head Officer
                        </option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= (int)$dept['id'] ?>"
                                <?= (isset($_POST['department_id']) && (int)$_POST['department_id'] === (int)$dept['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['name_en']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="field">
                <label class="field__label" for="mobile">Mobile number</label>
                <div class="field__wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.1 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7 2 2 0 0 1 1.71 2z"/>
                    </svg>

                    <input class="field__input" id="mobile" name="mobile_number" type="tel"
                           maxlength="10" required
                           value="<?= htmlspecialchars($_POST['mobile_number'] ?? '') ?>"
                           placeholder="10-digit mobile number">
                </div>
            </div>

            <div class="field">
                <label class="field__label" for="password">Password</label>
                <div class="field__wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="11" width="16" height="10" rx="2"/>
                        <path d="M8 11V7a4 4 0 1 1 8 0v4"/>
                    </svg>

                    <input class="field__input" id="password" name="password" type="password"
                           required placeholder="Enter your password">
                </div>
            </div>

            <button class="btn-submit" type="submit">
                Sign in
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </button>

            <div class="glass-footer">
                Use the credentials provided by the Head Officer.<br>
                Forgot password? Contact the Head Officer.
            </div>

        </form>
    </main>

</div>

</body>
</html>