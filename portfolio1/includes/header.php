<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Cedrick Isaac — Junior Web Developer portfolio">

    <title><?= htmlspecialchars($pageTitle ?? 'Cedrick Isaac') ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="siteNav">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                <span>&lt;CI/&gt;</span> Cedrick
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav"
                    aria-controls="mainNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#skills">Skills</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#experience">Experience</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-sm btn-primary" href="#contact">
                            Contact me
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <!-- Contact Form Status -->
    <?php if (isset($_GET['status'])): ?>

        <div class="form-notice <?= $_GET['status'] === 'invalid' ? 'notice-error' : '' ?>">

            <?= $_GET['status'] === 'sent'
                ? 'Thanks — your message has been sent.'
                : (
                    $_GET['status'] === 'saved'
                        ? 'Thanks — your message was saved.'
                        : 'Please complete all required fields with a valid email.'
                )
            ?>

        </div>

    <?php endif; ?>