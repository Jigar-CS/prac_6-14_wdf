<?php
session_start();
require_once 'config.php';
require_once 'EventManager.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

$eventManager = new EventManager($db);

// Get latest 5 events for dashboard
$latestEvents = $eventManager->getLatestEvents(5);
$stats = $eventManager->getEventStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management Portal - Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Event Management Portal</h1>
                <p>Professional event management system with MySQL integration for seamless data handling</p>
            </div>
        </div>
    </div>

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

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_events']; ?></div>
                <div class="stat-label">Total Events</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="stat-number"><?php echo $stats['active_events']; ?></div>
                <div class="stat-label">Active Events</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_registrations']; ?></div>
                <div class="stat-label">Total Registrations</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <div class="stat-number"><?php echo $stats['events_this_month']; ?></div>
                <div class="stat-label">Events This Month</div>
            </div>
        </div>

        <!-- Latest Events Section -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Latest Events</h2>
                <a href="events.php" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> View All Events
                </a>
            </div>

            <?php if ($latestEvents && count($latestEvents) > 0): ?>
                <div class="events-grid">
                    <?php foreach ($latestEvents as $event): ?>
                        <div class="event-card" data-event-id="<?php echo $event['id']; ?>">
                            <div class="event-date">
                                <?php echo date('M j, Y', strtotime($event['event_date'])); ?>
                            </div>
                            
                            <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            
                            <div class="event-description">
                                <?php echo htmlspecialchars(substr($event['description'], 0, 150)); ?>
                                <?php if (strlen($event['description']) > 150) echo '...'; ?>
                            </div>
                            
                            <div class="event-meta">
                                <div class="event-meta-item">
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                                </div>
                                <div class="event-meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo htmlspecialchars($event['location']); ?>
                                </div>
                                <div class="event-meta-item">
                                    <i class="fas fa-users"></i>
                                    <?php echo ($event['registered_count'] ?? 0); ?>/<?php echo $event['capacity']; ?>
                                </div>
                            </div>
                            
                            <div class="event-actions">
                                <a href="view_event.php?id=<?php echo $event['id']; ?>" class="btn btn-outline">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: var(--text-tertiary);">
                    <i class="fas fa-calendar-times" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <h3>No Events Available</h3>
                    <p>There are currently no events in the system. Create your first event to get started!</p>
                    <a href="create_event.php" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-plus"></i> Create First Event
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div style="text-align: center; margin-top: 3rem;">
            <a href="create_event.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Event
            </a>
            <a href="events.php" class="btn btn-secondary">
                <i class="fas fa-list"></i> Manage All Events
            </a>
            <a href="test_connection.php" class="btn btn-success">
                <i class="fas fa-database"></i> Test Database
            </a>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="js/script.js"></script>
</body>
</html>