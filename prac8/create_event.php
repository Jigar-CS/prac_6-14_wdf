<?php
session_start();
require_once 'config.php';
require_once 'EventManager.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

$eventManager = new EventManager($db);

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => trim($_POST['title']),
        'description' => trim($_POST['description']),
        'event_date' => $_POST['event_date'],
        'event_time' => $_POST['event_time'],
        'location' => trim($_POST['location']),
        'capacity' => (int)$_POST['capacity'],
        'created_by' => 1 // Default to admin user for now
    ];
    
    // Basic validation
    if (empty($data['title']) || empty($data['description']) || empty($data['event_date']) || 
        empty($data['event_time']) || empty($data['location'])) {
        $error_message = "All fields are required!";
    } elseif ($data['capacity'] < 1) {
        $error_message = "Capacity must be at least 1!";
    } elseif (strtotime($data['event_date']) < strtotime('today')) {
        $error_message = "Event date cannot be in the past!";
    } else {
        $result = $eventManager->createEvent($data);
        if ($result) {
            $success_message = "Event created successfully! Event ID: " . $result;
            // Clear form data
            $data = [];
        } else {
            $error_message = "Failed to create event. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management Portal - Create Event</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">


</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <i class="fas fa-calendar-alt"></i>
                Event Portal
            </a>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="events.php"><i class="fas fa-list"></i> All Events</a></li>
                <li><a href="create_event.php"><i class="fas fa-plus"></i> Create Event</a></li>
                <li><a href="login.php"><i class="fas fa-user"></i> Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Create New Event</h1>
            <p>Add a new event to the system</p>
        </div>

        <div class="form-container">
            <!-- Alerts -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <!-- Event Title -->
                <div class="form-group">
                    <label for="title">Event Title <span class="required">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-calendar-check"></i>
                        <input type="text" id="title" name="title" 
                               value="<?php echo isset($data['title']) ? htmlspecialchars($data['title']) : ''; ?>" 
                               required>
                    </div>
                </div>

                <!-- Event Description -->
                <div class="form-group">
                    <label for="description">Description <span class="required">*</span></label>
                    <textarea id="description" name="description" required 
                              placeholder="Provide a detailed description of the event..."><?php echo isset($data['description']) ? htmlspecialchars($data['description']) : ''; ?></textarea>
                    <div class="form-help">Describe the event, its objectives, and what participants can expect.</div>
                </div>

                <!-- Date and Time -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="event_date">Event Date <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-calendar"></i>
                            <input type="date" id="event_date" name="event_date" 
                                   value="<?php echo isset($data['event_date']) ? $data['event_date'] : ''; ?>" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_time">Event Time <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-clock"></i>
                            <input type="time" id="event_time" name="event_time" 
                                   value="<?php echo isset($data['event_time']) ? $data['event_time'] : ''; ?>" 
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="form-group">
                    <label for="location">Location <span class="required">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" id="location" name="location" 
                               value="<?php echo isset($data['location']) ? htmlspecialchars($data['location']) : ''; ?>" 
                               placeholder="e.g., Conference Room A, Auditorium, Online" required>
                    </div>
                </div>

                <!-- Capacity -->
                <div class="form-group">
                    <label for="capacity">Capacity <span class="required">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-users"></i>
                        <input type="number" id="capacity" name="capacity" 
                               value="<?php echo isset($data['capacity']) ? $data['capacity'] : '50'; ?>" 
                               min="1" max="1000" required>
                        </div>
                        <div class="form-help">Maximum number of participants</div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="events.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>