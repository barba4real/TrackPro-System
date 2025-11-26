<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Package - <?= getSiteSetting('site_name', 'CourierPro') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shipping-fast"></i> <?= getSiteSetting('site_name', 'CourierPro') ?>
            </a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>📦 Track Your Package</h3>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="api/tracking.php">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control form-control-lg" name="tracking" 
                                       placeholder="Enter tracking number (e.g., CP20241201001)" required>
                                <button class="btn btn-primary btn-lg" type="submit">
                                    <i class="fas fa-search"></i> Track
                                </button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Enter your tracking number to see real-time package status
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= renderWhatsAppWidget() ?>
</body>
</html>