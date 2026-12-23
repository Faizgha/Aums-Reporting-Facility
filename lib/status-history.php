<?php
// CR-02 (database v2.0): helpers for the report status history.
// This file only defines functions, it prints nothing when opened directly.

const AUMS_STATUSES = ['not processed yet', 'being processed', 'fixed', 'cancelled'];

// Adds one row to status_history. Returns true on success and false on any
// failure (for example when the v1.0 -> v2.0 migration has not been run yet).
function log_status_change($con, $reportid, $oldStatus, $newStatus, $changedBy)
{
    try {
        date_default_timezone_set('Asia/Kuching');
        $now = date('Y-m-d H:i:s');
        $stmt = mysqli_prepare($con, "INSERT INTO status_history (reportid, old_status, new_status, changed_by, changed_at) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issss", $reportid, $oldStatus, $newStatus, $changedBy, $now);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    } catch (Throwable $e) {
        return false;
    }
}

// Returns the history of one report (newest first) as an array of rows,
// or null when the status_history table is not available.
function get_status_history($con, $reportid)
{
    try {
        $stmt = mysqli_prepare($con, "SELECT old_status, new_status, changed_by, changed_at FROM status_history WHERE reportid = ? ORDER BY changed_at DESC, history_id DESC");
        mysqli_stmt_bind_param($stmt, "i", $reportid);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_stmt_close($stmt);
        return $rows;
    } catch (Throwable $e) {
        return null;
    }
}

// Text shown to students in the "Updated by" column (admin IDs stay private).
function history_actor_label($row)
{
    if ($row['old_status'] === null) {
        return $row['changed_by'] === 'system-migration' ? 'Recorded at system upgrade' : 'Report submitted';
    }
    return 'Admin';
}
