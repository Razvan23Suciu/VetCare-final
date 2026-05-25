<?php
session_start();
session_destroy();
?>
<script>
localStorage.removeItem("logged_in");
localStorage.removeItem("username");
localStorage.removeItem("user_id");
window.location.href = "index.html";
</script>