<?php
session_start();
require_once 'config.php';
require_once 'EventManager.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

$eventManager = new EventManager($db);

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 8;

// Handle event deletion
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $event_id = (int)$_GET['id'];
    if ($eventManager->deleteEvent($event_id)) {
        $success_message = "Event deleted successfully!";
    } else {
        $error_message = "Failed to delete event.";
    }
}

// Get events for current page
$events = $eventManager->getAllEvents($page, $limit);
$totalEvents = $eventManager->getTotalEventCount();
$totalPages = ceil($totalEvents / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management Portal - All Events</title>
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
            <h1>All Events</h1>
            <p>Complete event management with CRUD operations</p>
        </div>

        <!-- Alerts -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Events Container -->
        <div class="events-container">
            <div class="events-header">
                <div class="events-count">
                    Showing <?php echo count($events); ?> of <?php echo $totalEvents; ?> events
                </div>
                <a href="create_event.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create New Event
                </a>
            </div>

            <?php if ($events && count($events) > 0): ?>
                <div class="events-grid">
                    <?php foreach ($events as $event): ?>
                        <div class="event-card">
                            <div class="event-title"><?php echo htmlspecialchars($event['title']); ?></div>
                            
                            <div class="event-status status-<?php echo $event['status']; ?>">
                                <?php echo ucfirst($event['status']); ?>
                            </div>
                            
                            <div class="event-meta">
                                <span><i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($event['event_date'])); ?></span>
                                <span><i class="fas fa-clock"></i> <?php echo date('g:i A', strtotime($event['event_time'])); ?></span>
                                <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></span>
                                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($event['creator_name'] ?: 'Unknown'); ?></span>
                            </div>
                            
                            <div class="event-description">
                                <?php echo htmlspecialchars(substr($event['description'], 0, 120)); ?>
                                <?php if (strlen($event['description']) > 120) echo '...'; ?>
                            </div>
                            
                            <div class="event-footer">
                                <div class="event-organizer">
                                    <?php echo htmlspecialchars($event['organizer']); ?>
                                </div>
                                <div class="event-capacity">
                                    <?php echo $event['registered_count']; ?>/<?php echo $event['capacity']; ?> registered
                                </div>
                            </div>
                            
                            <div class="event-actions">
                                <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="events.php?delete=1&id=<?php echo $event['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this event?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="events.php?page=<?php echo $page - 1; ?>">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <a href="events.php?page=<?php echo $i; ?>" 
                               class="<?php echo $i == $page ? 'current' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="events.php?page=<?php echo $page + 1; ?>">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-events">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Events Found</h3>
                    <p>There are currently no events in the system. Create your first event to get started!</p>
                    <a href="create_event.php" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-plus"></i> Create New Event
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>