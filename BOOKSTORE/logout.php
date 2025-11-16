<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<?php
session_start();
session_destroy();
header("Location: index.php");
exit();
?>