<?php
require_once "config.php";
$pageTitle = "Event Details";
require "includes/header.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$event) {
        echo "<h1>Event not found</h1>";
    } else {
        ?>
        <h1><?php echo htmlspecialchars($event["name"]); ?></h1>
        <p>Join us at <?php echo htmlspecialchars($event["location"]); ?>!</p>
        <ul>
          <li><strong>Date:</strong> <?php echo htmlspecialchars($event["date"]); ?></li>
          <li><strong>Location:</strong> <?php echo htmlspecialchars($event["location"]); ?></li>
        </ul>
        <?php if (!empty($event["banner"])): ?>
          <p><img src="uploads/<?php echo htmlspecialchars($event["banner"]); ?>" alt="Event banner" style="max-width:300px;"></p>
        <?php endif; ?>
        <p>
          <a href="register.php?event=<?php echo urlencode($event["id"]); ?>">Register Now</a> |
          <a href="event-details.php">See All Event Details</a> |
          <a href="events.php">Back to Events</a>
        </p>
        <?php
    }
} else {
    ?>
    <h1>All Event Details</h1>
    <p>Pick an event to see full details.</p>
    <section id="detailsList">
      <?php
      $res = $conn->query("SELECT * FROM events ORDER BY date ASC");
      while ($e = $res->fetch_assoc()):
      ?>
        <article>
          <h2><?php echo htmlspecialchars($e["name"]); ?></h2>
          <ul>
            <li><strong>Date:</strong> <?php echo htmlspecialchars($e["date"]); ?></li>
            <li><strong>Location:</strong> <?php echo htmlspecialchars($e["location"]); ?></li>
          </ul>
          <p>
            <a href="event-details.php?id=<?php echo urlencode($e["id"]); ?>">View Full Details</a> |
            <a href="register.php?event=<?php echo urlencode($e["id"]); ?>">Register</a>
          </p>
        </article>
      <?php endwhile; ?>
    </section>
    <?php
}
require "includes/footer.php";
?>