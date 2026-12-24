<?php
require_once "config.php";
$pageTitle = "Home";
require "includes/header.php";

$res = $conn->query("SELECT * FROM events ORDER BY date ASC LIMIT 3");
?>
<h1>Upcoming Events</h1>
<p><a href="events.php">View All Events</a></p>

<section id="featuredList">
  <h2>Featured Events</h2>
  <?php while ($e = $res->fetch_assoc()): ?>
    <article>
      <h3><?php echo htmlspecialchars($e["name"]); ?></h3>
      <p>Date: <?php echo htmlspecialchars($e["date"]); ?> | Location: <?php echo htmlspecialchars($e["location"]); ?></p>
      <p><a href="event-details.php?id=<?php echo urlencode($e["id"]); ?>">View Details</a></p>
    </article>
  <?php endwhile; ?>
</section>
<?php require "includes/footer.php"; ?>