<?php
function clean($data) {
    return trim(htmlspecialchars($data));
}

function showMessage($msg, $type = "green") {
    echo "<p style='color:$type;font-weight:bold;'>$msg</p>";
}

function redirect($page) {
    header("Location: $page");
    exit();
}

?>