<?php 
session_start();

include __DIR__ . '/../config.php';
require_once __DIR__ . "/../lib/status-history.php";

if (isset($_POST['submit']) && isset($_SESSION['reportid'])) {

    $status = $_POST['status'];
    $reportid = (int) $_SESSION['reportid'];
    $changedBy = isset($_SESSION['userid']) ? $_SESSION['userid'] : 'unknown';

    if (!in_array($status, AUMS_STATUSES, true)) {
        header("Location: /aums/admin/manage-report.php?error=invalid status");
        exit();
    }

    // CR-02: the status change and its history row are saved together or not at all
    try {
        mysqli_begin_transaction($con);

        $stmt = mysqli_prepare($con, "SELECT status FROM report WHERE reportid = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "i", $reportid);
        mysqli_stmt_execute($stmt);
        $found = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
        if (!$found) {
            throw new Exception("report not found");
        }
        $oldStatus = ($found['status'] === '') ? 'not processed yet' : $found['status'];

        $stmt = mysqli_prepare($con, "UPDATE report SET status = ? WHERE reportid = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $reportid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($oldStatus !== $status && !log_status_change($con, $reportid, $oldStatus, $status, $changedBy)) {
            throw new Exception("history not saved");
        }

        mysqli_commit($con);
    } catch (Throwable $e) {
        mysqli_rollback($con);
        $message = ($e->getMessage() === "history not saved") ? "status history is not available, run migrations/v1_to_v2.sql" : "unknown error";
        header("Location: /aums/admin/manage-report.php?error=" . urlencode($message));
        exit();
    }

    header("Location: /aums/admin/manage-report.php");
    exit();
}
?>
