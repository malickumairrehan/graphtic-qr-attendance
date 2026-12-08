<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Database Unavailable') ?> | GraphTick Attendance Management System</title>
    <link rel="icon" type="image/png" href="<?= e(public_url('assets/graphtick-icon.png')) ?>">
    <link rel="manifest" href="<?= e(public_url('manifest.webmanifest')) ?>">
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
</head>
<body class="bg-light">
<main class="container py-5"><div class="row justify-content-center"><div class="col-md-7">
    <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
        <div class="text-uppercase small font-weight-bold text-primary mb-2">GraphTick</div>
        <h1 class="h3">Database connection unavailable</h1>
        <p class="text-muted">This installation is already configured, but the application cannot currently reach its database. Check the database service, host, port, credentials, firewall, or hosting connection limits.</p>
        <div class="alert alert-info mb-0">The installation was not restarted and no data or schema was changed. Try again after correcting the connection.</div>
    </div></div>
</div></div></main>
</body>
</html>

