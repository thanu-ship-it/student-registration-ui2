<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit();
}

function get_value($key) {
    return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key])) : '';
}

$first_name = get_value('first_name');
$last_name  = get_value('last_name');
$email      = get_value('email');
$phone      = get_value('phone');
$dob        = get_value('dob');
$course     = get_value('course');
$gender     = get_value('gender');

$full_name = trim($first_name . ' ' . $last_name);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-shell">
        <header class="hero-header">
            <div class="hero-inner">
                <h1 class="hero-title">Registration Successful</h1>
                <p class="hero-subtitle">Thank you for applying<?php echo $full_name ? ', ' . $full_name : ''; ?>!</p>
            </div>
        </header>

        <main class="page-main">
            <section class="result-card">
                <div class="success-tag">
                    <span>✔</span>
                    <span>Application submitted</span>
                </div>
                <p style="font-size:14px; color:#4b5563; margin-bottom:10px;">
                    Please review the details below. You can print this page or submit another application.
                </p>

                <table class="details-table">
                    <tr>
                        <th>Full Name</th>
                        <td><?php echo $full_name ?: '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Email Address</th>
                        <td><?php echo $email ?: '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Phone Number</th>
                        <td><?php echo $phone ?: '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td><?php echo $dob ?: '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Selected Course</th>
                        <td><?php echo $course ?: '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?php echo $gender ?: '-'; ?></td>
                    </tr>
                </table>

                <div class="btn-row">
                    <a href="index.html" class="btn-secondary">New Application</a>
                    <button onclick="window.print()" class="btn-secondary print">Print Page</button>
                </div>
            </section>

            <footer class="page-footer">
                <p>vinayaka-v464.github.io · Demo registration form</p>
            </footer>
        </main>
    </div>
</body>
</html>
