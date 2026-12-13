<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
include 'db.php';
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $due = $_POST['due_date'];
    $conn->query("INSERT INTO tasks (title, description, due_date) VALUES ('$title', '$desc', '$due')");
    header("Location: index.php");
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id=$id");
    header("Location: index.php");
}
if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $conn->query("UPDATE tasks SET status='done' WHERE id=$id");
    header("Location: index.php");
}
$result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><title>StudyFlow</title>
<style>
body{font-family:Arial;background:#f4f6f8;padding:20px}
.box{background:white;max-width:600px;margin:auto;padding:20px;border-radius:10px}
input,textarea{width:100%;padding:10px;margin:5px 0;border:1px solid #ddd;border-radius:5px}
button{background:#2563eb;color:white;border:none;padding:10px 20px;border-radius:5px;cursor:pointer}
.task{border:1px solid #eee;padding:10px;margin-top:10px;border-radius:8px}
.done{color:green;font-weight:bold}
a{margin-right:10px;text-decoration:none}
</style>
</head>
<body>
<div class="box">
<h1>📚 StudyFlow</h1>
<p>Welcome, <?php echo $_SESSION['user_name']; ?>! | <a href="logout.php">Logout</a></p>
<form method="POST">
<input type="text" name="title" placeholder="Task title" required>
<textarea name="description" placeholder="Maelezo..."></textarea>
<input type="date" name="due_date">
<br><button name="add">Add Task</button>
</form>
<h2>My Tasks</h2>
<?php while($row = $result->fetch_assoc()){ ?>
<div class="task">
<b><?php echo $row['title']; ?></b> - <?php echo $row['due_date']; ?>
<p><?php echo $row['description']; ?></p>
<span class="<?php if($row['status']=='done') echo 'done'; ?>"><?php echo $row['status']; ?></span><br><br>
<a href="?done=<?php echo $row['id']; ?>">✅ Done</a>
<a href="?delete=<?php echo $row['id']; ?>">🗑 Delete</a>
</div>
<?php } ?>
</div>
</body>
</html>