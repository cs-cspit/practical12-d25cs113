<?php
$conn = new mysqli('localhost', 'root', '', 'event_db');
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

$message = '';

if (isset($_POST['save'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $date = $conn->real_escape_string($_POST['event_date']);
    $status = $conn->real_escape_string($_POST['status']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        $sql = "UPDATE events SET title='$title', event_date='$date', status='$status' WHERE id=$id";
        $message = $conn->query($sql) ? "Event updated successfully." : "Error updating event.";
    } else {
        $sql = "INSERT INTO events (title, event_date, status) VALUES ('$title', '$date', '$status')";
        $message = $conn->query($sql) ? "Event added successfully." : "Error adding event.";
    }
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM events WHERE id=$id";
    $message = $conn->query($sql) ? "Event deleted successfully." : "Error deleting event.";
}

$edit_event = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM events WHERE id=$id");
    $edit_event = $res->fetch_assoc();
}

$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Event Manager</title>
<style>
  body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: #fdfdfd;
    color: #333;
}

h2 {
    margin-bottom: 10px;
    color: #444;
}

form {
    background: #fff;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    max-width: 600px;
    margin-bottom: 20px;
}

input, select, button {
    padding: 6px 8px;
    margin: 6px 0;
    border: 1px solid #bbb;
    border-radius: 3px;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
}

button {
    background: #007BFF;
    color: #fff;
    border: none;
    cursor: pointer;
    width: auto;
}

button:hover {
    background: #0056b3;
}

a.button {
    padding: 4px 8px;
    background: #28a745;
    color: #fff !important;
    border-radius: 3px;
    font-size: 13px;
    text-decoration: none;
}

a.button.edit {
    background: #ffc107;
    color: #000 !important;
}

table {
    border-collapse: collapse;
    width: 100%;
    max-width: 700px;
    background: #fff;
    border: 1px solid #ddd;
}

th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
    font-size: 14px;
}

th {
    background: #f2f2f2;
    font-weight: bold;
}

tr:nth-child(even) {
    background: #fafafa;
}

.msg {
    padding: 8px;
    margin-bottom: 12px;
    border-radius: 3px;
    font-size: 14px;
}

.msg.success {
    background: #e6f4ea;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.msg.error {
    background: #fcebea;
    color: #c53030;
    border: 1px solid #f5c2c0;
}

</style>

</head>
<body>

<h2><?php echo $edit_event ? 'Edit Event' : 'Add Event'; ?></h2>

<?php if ($message): ?>
    <div class="msg <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <input type="hidden" name="id" value="<?php echo $edit_event['id'] ?? ''; ?>">
    <label>Title</label>
    <input type="text" name="title" required value="<?php echo htmlspecialchars($edit_event['title'] ?? ''); ?>" />
    <label>Date</label>
    <input type="date" name="event_date" required value="<?php echo $edit_event['event_date'] ?? ''; ?>" />
    <label>Status</label>
    <select name="status" required>
        <option value="open" <?php if (($edit_event['status'] ?? '') == 'open') echo 'selected'; ?>>Open</option>
        <option value="closed" <?php if (($edit_event['status'] ?? '') == 'closed') echo 'selected'; ?>>Closed</option>
    </select>
    <button type="submit" name="save"><?php echo $edit_event ? 'Update' : 'Add'; ?></button>
    <?php if ($edit_event): ?>
        <a href="events.php" style="margin-left: 10px;">Cancel</a>
    <?php endif; ?>
</form>

<h2>Events List</h2>
<table>
    <tr>
        <th>ID</th><th>Title</th><th>Date</th><th>Status</th><th>Actions</th>
    </tr>
    <?php if ($events->num_rows > 0): ?>
        <?php while ($event = $events->fetch_assoc()): ?>
            <tr>
                <td><?php echo $event['id']; ?></td>
                <td><?php echo htmlspecialchars($event['title']); ?></td>
                <td><?php echo $event['event_date']; ?></td>
                <td><?php echo ucfirst($event['status']); ?></td>
                <td>
                    <a class="button edit" href="?edit=<?php echo $event['id']; ?>">Edit</a>
                    <a class="button" href="?delete=<?php echo $event['id']; ?>" onclick="return confirm('Delete this event?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">No events found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>

<?php
$conn->close();
?>
