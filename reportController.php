<?php
session_start();
require_once "../model/reportModel.php";

// Lost na Found? (thik na hole Lost dhori)
$type = $_POST["type"] ?? "Lost";
if ($type !== "Lost" && $type !== "Found") {
    $type = "Lost";
}
$redirect = "../view/report_page.php?type=" . $type;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    // ---------- DELETE ----------
    if ($action === "delete") {
        $id = (int)($_POST["id"] ?? 0);
        if ($id > 0 && deleteReport($id)) {
            $_SESSION["success"] = "Report deleted successfully!";
        } else {
            $_SESSION["errors"] = ["Could not delete the report."];
        }
    }

    // ---------- ADD or UPDATE ----------
    elseif ($action === "add" || $action === "update") {

        $report = [
            "id" => (int)($_POST["id"] ?? 0),
            "report_type" => $type,
            "item_name" => trim($_POST["item_name"] ?? ""),
            "category" => trim($_POST["category"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "location" => trim($_POST["location"] ?? ""),
            "report_date" => trim($_POST["report_date"] ?? ""),
            "report_time" => trim($_POST["report_time"] ?? ""),
            "kept_at" => trim($_POST["kept_at"] ?? ""),
            "info" => trim($_POST["info"] ?? "")
        ];

        $errors = [];

        if ($report["item_name"] === "") {
            $errors[] = "Item name cannot be empty.";
        }
        if (!in_array($report["category"], ["Electronics", "Books", "ID Card", "Bag", "Others"])) {
            $errors[] = "Please select a category.";
        }
        if ($report["location"] === "") {
            $errors[] = $type . " location cannot be empty.";
        }
        if ($report["report_date"] === "") {
            $errors[] = $type . " date cannot be empty.";
        }
        if ($type === "Found" && $report["kept_at"] === "") {
            $errors[] = "Please write where the item is currently kept.";
        }
        if ($action === "update" && $report["id"] <= 0) {
            $errors[] = "Invalid report id.";
        }

        if (!empty($errors)) {
            $_SESSION["errors"] = $errors;
            if ($action === "update") {
                $redirect = "../view/report_page.php?type=" . $type . "&edit=" . $report["id"];
            }
        } elseif ($action === "add") {
            if (addReport($report)) {
                $_SESSION["success"] = "Report submitted successfully!";
            } else {
                $_SESSION["errors"] = ["Could not save the report."];
            }
        } else {
            if (updateReport($report)) {
                $_SESSION["success"] = "Report updated successfully!";
            } else {
                $_SESSION["errors"] = ["Could not update the report."];
            }
        }
    }
}

header("Location: " . $redirect);
exit();
?>
