<?php
require_once "db.php";

// ADD
function addReport($r)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO reports (report_type, item_name, category, description, location, report_date, report_time, kept_at, info) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssssss", $r["report_type"], $r["item_name"], $r["category"], $r["description"], $r["location"], $r["report_date"], $r["report_time"], $r["kept_at"], $r["info"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// VIEW ALL (Lost or Found)
function getReports($type)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE report_type = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "s", $type);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $reports = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $reports[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $reports;
}

// VIEW ONE (edit form fill korar jonno)
function getReportById($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $report = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $report;
}

// UPDATE (id shobar shesh e)
function updateReport($r)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE reports SET item_name = ?, category = ?, description = ?, location = ?, report_date = ?, report_time = ?, kept_at = ?, info = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssssssi", $r["item_name"], $r["category"], $r["description"], $r["location"], $r["report_date"], $r["report_time"], $r["kept_at"], $r["info"], $r["id"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// DELETE
function deleteReport($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM reports WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}
?>
