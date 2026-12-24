<?php
require_once "config.php";
$pageTitle = "All Events";
require "includes/header.php";

$res = $conn->query("SELECT * FROM events ORDER BY date ASC");
?>
<h1>All Events</h1>
<section id="eventList">
  <h2>Event List</h2>
  <?php while ($e = $res->fetch_assoc()): ?>
    <article>
      <h3><?php echo htmlspecialchars($e["name"]); ?></h3>
      <p>Date: <?php echo htmlspecialchars($e["date"]); ?> | Location: <?php echo htmlspecialchars($e["location"]); ?></p>
      <p><a href="event-details.php?id=<?php echo urlencode($e["id"]); ?>">View Details</a></p>
    </article>
  <?php endwhile; ?>
</section>
<?php require "includes/footer.php"; ?>