<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Trains - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1>Search Trains</h1>
            
            <div class="search-form">
                <form onsubmit="searchTrains(); return false;">
                    <div class="form-group">
                        <label for="from_city">From City:</label>
                        <input type="text" id="from_city" name="from_city" placeholder="e.g., New York" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="to_city">To City:</label>
                        <input type="text" id="to_city" name="to_city" placeholder="e.g., Boston" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="travel_date">Travel Date:</label>
                        <input type="date" id="travel_date" name="travel_date" required>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Search Trains</button>
                        <button type="button" id="voice-search-btn" class="btn btn-secondary" style="margin-left: 10px;">🎤 Voice Search</button>
                    </div>

                    <div class="form-group" style="margin-top:8px;">
                        <input type="text" id="voice-input" readonly placeholder="Voice input will appear here" style="width:100%; padding:0.5rem;" />
                    </div>
                    
                    <div id="voice-status" style="margin-top: 10px; font-weight: bold;">✓ Voice search ready</div>
                </form>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/voice.js"></script>
</body>
</html>
