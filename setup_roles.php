<?php
/**
 * Setup Roles Script
 * 
 * This script runs both the role update and database schema update to fully
 * implement the new two-role system.
 */

echo "Setting up new two-role system...\n";
echo "==================================\n\n";

// Run the role update script
echo "1. Updating existing user roles...\n";
echo "----------------------------------\n";
include 'update_roles.php';

echo "\n";

// Run the database schema update script
echo "2. Updating database schema...\n";
echo "------------------------------\n";
include 'update_database_schema.php';

echo "\nSetup complete! Your system now uses only two roles: 'admin' and 'forest_ranger'.\n";
?>