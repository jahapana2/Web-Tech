<?php
session_start();
require_once "../model/reportModel.php";

// Edit mode?
$edit = null;
if (isset($_GET["edit"])) {
    $edit = getReportById((int)$_GET["edit"]);
}

// Lost na Found tab?
$type = $_GET["type"] ?? "Lost";
if ($edit) {
    $type = $edit["report_type"];
}
if ($type !== "Lost" && $type !== "Found") {
    $type = "Lost";
}

$reports = getReports($type);

$categories = ["Electronics", "Books", "ID Card", "Bag", "Others"];
$times = ["Morning", "Afternoon", "Evening", "Night"];
$cat = $edit["category"] ?? "";
$time = $edit["report_time"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Lost and Found Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="navbar">
        <h2 class="logo">Campus Lost &amp; Found Hub</h2>
        <nav>
            <a href="#">Home</a>
            <a href="#">Lost Items</a>
            <a href="#">Found Items</a>
            <a href="#">Report Item</a>
            <a href="#">My Reports</a>
            <a href="#">Profile</a>
        </nav>
        <span>User Name</span>
    </header>

    <main class="container">

        <!-- Tabs -->
        <div class="tabs">
            <a href="report_page.php?type=Lost" class="tab <?php if ($type === 'Lost') echo 'active'; ?>">Lost Item</a>
            <a href="report_page.php?type=Found" class="tab <?php if ($type === 'Found') echo 'active'; ?>">Found Item</a>
        </div>

        <div class="card">
            <h2><?php echo $edit ? "Update" : "Report"; ?> <?php echo $type; ?> Item</h2>

            <?php
            if (isset($_SESSION["errors"])) {
                foreach ($_SESSION["errors"] as $error) {
                    echo "<p class='error'>" . htmlspecialchars($error) . "</p>";
                }
                unset($_SESSION["errors"]);
            }
            if (isset($_SESSION["success"])) {
                echo "<p class='success'>" . htmlspecialchars($_SESSION["success"]) . "</p>";
                unset($_SESSION["success"]);
            }
            ?>

            <form action="../controller/reportController.php" method="POST">
                <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
                <input type="hidden" name="type" value="<?php echo $type; ?>">
                <?php if ($edit): ?>
                    <input type="hidden" name="id" value="<?php echo (int)$edit['id']; ?>">
                <?php endif; ?>

                <label>Item Name</label>
                <input type="text" name="item_name" value="<?php echo htmlspecialchars($edit['item_name'] ?? ''); ?>">

                <label>Category</label>
                <select name="category">
                    <option value="">Select a Category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo $c; ?>" <?php if ($cat === $c) echo 'selected'; ?>><?php echo $c; ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Description</label>
                <textarea name="description" rows="3"><?php echo htmlspecialchars($edit['description'] ?? ''); ?></textarea>

                <label><?php echo $type; ?> Location</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($edit['location'] ?? ''); ?>">

                <?php if ($type === "Found"): ?>
                    <label>Where is the item currently kept?</label>
                    <input type="text" name="kept_at" value="<?php echo htmlspecialchars($edit['kept_at'] ?? ''); ?>">
                <?php endif; ?>

                <label><?php echo $type; ?> Date</label>
                <input type="date" name="report_date" value="<?php echo htmlspecialchars($edit['report_date'] ?? date('Y-m-d')); ?>">

                <label>Approximate Time</label>
                <select name="report_time">
                    <option value="">Time</option>
                    <?php foreach ($times as $t): ?>
                        <option value="<?php echo $t; ?>" <?php if ($time === $t) echo 'selected'; ?>><?php echo $t; ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Additional Information</label>
                <textarea name="info" rows="2"><?php echo htmlspecialchars($edit['info'] ?? ''); ?></textarea>

                <button type="submit" class="submit"><?php echo $edit ? "Update Report" : "Submit Report"; ?></button>
                <?php if ($edit): ?>
                    <a href="report_page.php?type=<?php echo $type; ?>">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- All reports -->
        <h3>All <?php echo $type; ?> Items</h3>
        <table>
            <tr>
                <th>Item</th><th>Category</th><th>Location</th><th>Date</th><th>Action</th>
            </tr>
            <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r["item_name"]); ?></td>
                    <td><?php echo htmlspecialchars($r["category"]); ?></td>
                    <td><?php echo htmlspecialchars($r["location"]); ?></td>
                    <td><?php echo htmlspecialchars($r["report_date"]); ?></td>
                    <td>
                        <a href="report_page.php?edit=<?php echo (int)$r['id']; ?>">Edit</a>
                        <form action="../controller/reportController.php" method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this report?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="type" value="<?php echo $type; ?>">
                            <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    </main>
</body>
</html>
