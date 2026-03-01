<?php
// Your cronjob script

// Set the timezone to your desired timezone
date_default_timezone_set('Your/Timezone');

// Add your script logic here
// ...

// Example: Log the execution time
$timestamp = date('Y-m-d H:i:s');
$logMessage = "Cron job executed at $timestamp";
file_put_contents('/path/to/log/file.log', $logMessage . PHP_EOL, FILE_APPEND);
?>