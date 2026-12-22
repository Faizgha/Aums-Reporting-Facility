<?php
/*
 * CR-03: server-side validation shared by the student forms.
 *
 * Every check_*() function returns an error message, or null when the value
 * is acceptable. The browser checks (HTML5 attributes, js/form-validation.js)
 * only help the user. These functions are the ones that protect the system.
 */

const MAX_IMAGE_BYTES = 5 * 1024 * 1024; // 5 MB
const ALLOWED_IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
const ALLOWED_BUILDINGS = ['PPST', 'ANNEX'];

// Read a text field from $_POST. Missing or non-text input becomes ''.
function post_text($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

// Encode text for storage. The pages print database values directly, so
// HTML must be neutralised before it is saved.
function clean_text($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function check_name($value) {
    if ($value === '') {
        return 'NAME IS REQUIRED';
    }
    // letters, spaces and . ' @ / - (for example "A/L" or "Nur @ Ain")
    if (!preg_match('/^\p{L}[\p{L}\p{M} .\'@\/\-]{1,99}$/u', $value)) {
        return 'NAME MUST BE 2-100 LETTERS';
    }
    return null;
}

function check_email($value) {
    if ($value === '') {
        return 'EMAIL IS REQUIRED';
    }
    if (strlen($value) > 100 || !filter_var($value, FILTER_VALIDATE_EMAIL)
        || !preg_match('/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+$/', $value)) {
        return 'EMAIL ADDRESS IS NOT VALID';
    }
    return null;
}

function check_phone($value) {
    if ($value === '') {
        return 'PHONE NUMBER IS REQUIRED';
    }
    // 9-12 digits, optional leading +, spaces or hyphens between digits.
    // The database column holds 15 characters.
    $digits = preg_replace('/\D/', '', $value);
    if (strlen($value) > 15 || !preg_match('/^\+?[0-9][0-9 \-]*[0-9]$/', $value)
        || strlen($digits) < 9 || strlen($digits) > 12) {
        return 'PHONE NUMBER MUST HAVE 9-12 DIGITS';
    }
    return null;
}

function check_password($password, $confirm) {
    if ($password === '') {
        return 'PASSWORD IS REQUIRED';
    }
    if (strlen($password) < 8 || strlen($password) > 64
        || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        return 'PASSWORD MUST BE 8-64 CHARACTERS WITH LETTERS AND NUMBERS';
    }
    if ($password !== $confirm) {
        return 'THE CONFIRMATION PASSWORD DOES NOT MATCH';
    }
    return null;
}

function check_report_fields($location, $building, $details) {
    if ($location === '') {
        return 'LOCATION IS REQUIRED';
    }
    if (mb_strlen($location, 'UTF-8') > 100 || strlen(clean_text($location)) > 255) {
        return 'LOCATION IS TOO LONG (MAXIMUM 100 CHARACTERS)';
    }
    if (!in_array($building, ALLOWED_BUILDINGS, true)) {
        return 'PLEASE CHOOSE A BUILDING FROM THE LIST';
    }
    if ($details === '') {
        return 'DETAILS ARE REQUIRED';
    }
    if (mb_strlen($details, 'UTF-8') > 1000) {
        return 'DETAILS ARE TOO LONG (MAXIMUM 1000 CHARACTERS)';
    }
    return null;
}

// Look at the file content, not at the name or type sent by the browser.
// Returns 'jpg' or 'png', or null when the file is not an allowed image.
function image_extension($path) {
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        return null;
    }
    $info = @getimagesize($path);
    if ($info === false || $info['mime'] !== $mime) {
        return null;
    }
    return ALLOWED_IMAGE_TYPES[$mime];
}

// The photo is optional, so "no file" is accepted.
function check_image($file) {
    if (!is_array($file) || !isset($file['error']) || is_array($file['error'])) {
        return 'THE IMAGE COULD NOT BE READ';
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
        || $file['size'] > MAX_IMAGE_BYTES) {
        return 'THE IMAGE MUST BE 5 MB OR SMALLER';
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] === 0) {
        return 'THE IMAGE COULD NOT BE UPLOADED, PLEASE TRY AGAIN';
    }
    if (image_extension($file['tmp_name']) === null) {
        return 'ONLY JPG AND PNG IMAGES ARE ALLOWED';
    }
    return null;
}

// Save a checked image under a name chosen by the server.
// Returns the new file name, or null when saving failed.
function save_image($file) {
    $extension = image_extension($file['tmp_name']);
    if ($extension === null) {
        return null;
    }
    $name = 'report_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/../report/image/' . $name) ? $name : null;
}

// Go back to a form with an error message. $old holds the values to show
// again. They stay in the session so they never appear in the URL.
function back_with_error($page, $message, $old = []) {
    $_SESSION['old_input'] = $old;
    $separator = strpos($page, '?') === false ? '?' : '&';
    header('Location: ' . $page . $separator . 'error=' . urlencode($message));
    exit();
}

// Take the values saved by back_with_error(). They are used once.
function take_old_input() {
    $old = $_SESSION['old_input'] ?? [];
    unset($_SESSION['old_input']);
    return $old;
}
