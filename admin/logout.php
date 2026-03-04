<?php
session_start();
session_destroy();
header("Location: ../registration-form.php?success=Admin logged out successfully.");
exit();
