<?php
session_start();
session_destroy();
header("Location: ../rider-form.php?success=You have logged out successfully.");
exit();
