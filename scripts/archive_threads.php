<?php
/**
 * Archive Inactive Threads Script
 * Run this periodically via cron job to archive old threads
 * 
 * Example cron (run daily at 3am):
 * 0 3 * * * php /path/to/blaccat/scripts/archive_threads.php
 */

require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/src/Database.php';
require_once dirname($_SERVER['DOCUMENT_ROOT']) . '/src/Thread.php';

// Configuration
$daysInactive = 7; // Archive threads inactive for 7 days

echo "Starting archive process...\n";
echo "Archiving threads inactive for more than {$daysInactive} days\n\n";

try {
    $archivedCount = Thread::archiveInactiveThreads($daysInactive);
    
    echo "Successfully archived {$archivedCount} thread(s)\n";
    
    // Log the action
    error_log("Archive script: Archived {$archivedCount} threads");
    
} catch (Exception $e) {
    echo "Error during archiving: " . $e->getMessage() . "\n";
    error_log("Archive script error: " . $e->getMessage());
    exit(1);
}

echo "Archive process complete.\n";
exit(0);
?>
