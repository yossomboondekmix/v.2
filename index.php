
<?php
$conn = new mysqli("mysql", "webuser", "web1234", "webdb");

if ($conn->connect_error) {
    die("Database Error: " . $conn->connect_error);
}

$conn->set_charset("utf8");

$conn->query("
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8
");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["add"])) {
        $task = trim($_POST["task"]);

        if ($task != "") {
            $stmt = $conn->prepare(
                "INSERT INTO tasks (task_name) VALUES (?)"
            );
            $stmt->bind_param("s", $task);
            $stmt->execute();
            $stmt->close();
        }
    }

    if (isset($_POST["delete"])) {
        $id = (int)$_POST["delete"];

        $stmt = $conn->prepare(
            "DELETE FROM tasks WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit;
}

$result = $conn->query(
    "SELECT * FROM tasks ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>My Task Manager</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.container {
    max-width: 750px;
    margin: 60px auto;
    padding: 20px;
}

.header {
    background: #2563eb;
    color: white;
    padding: 30px;
    border-radius: 15px 15px 0 0;
}

.header h1 {
    margin: 0 0 10px;
}

.content {
    background: white;
    padding: 25px;
    border-radius: 0 0 15px 15px;
    box-shadow: 0 5px 20px #00000010;
}

.form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
}

input {
    flex: 1;
    min-width: 0;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 16px;
}

button {
    border: 0;
    padding: 12px 18px;
    border-radius: 8px;
    cursor: pointer;
    color: white;
    background: #2563eb;
    font-size: 15px;
}

.task {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    margin-bottom: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    gap: 10px;
}

.delete {
    background: #ef4444;
}

.empty {
    text-align: center;
    color: #94a3b8;
    padding: 30px;
}

.footer {
    text-align: center;
    color: #94a3b8;
    margin-top: 20px;
    font-size: 13px;
}

@media(max-width: 500px) {
    .container {
        margin: 15px auto;
        padding: 10px;
    }

    .form {
        flex-direction: column;
    }

    .form button {
        width: 100%;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>My Task Manager</h1>
        <p>ระบบจัดการรายการงานของฉัน</p>
    </div>

    <div class="content">

        <h3>+ เพิ่มรายการงานใหม่</h3>

        <form method="POST" class="form">
            <input
                type="text"
                name="task"
                placeholder="กรอกรายการงาน..."
                maxlength="255"
                required
            >
            <button type="submit" name="add">
                เพิ่มรายการ
            </button>
        </form>

        <hr>

        <h3>รายการงานทั้งหมด</h3>

        <?php if ($result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <div class="task">

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $row["task_name"],
                            ENT_QUOTES,
                            "UTF-8"
                        );
                        ?>
                    </span>

                    <form method="POST"
                          onsubmit="return confirm('ยืนยันการลบ?')">
                        <button
                            class="delete"
                            type="submit"
                            name="delete"
                            value="<?php echo (int)$row["id"]; ?>"
                        >
                            ลบ
                        </button>
                    </form>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty">
                ยังไม่มีรายการงาน
            </div>

        <?php } ?>

    </div>

    <div class="footer">
        PHP 5.6 + MySQL 5.7 | Docker Web Application
    </div>

</div>

</body>
</html>
<?php $conn->close(); ?>
