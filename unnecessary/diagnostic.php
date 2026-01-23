<?php
// Quick test to check if everything is working

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== KGVS SITE DIAGNOSTIC TEST ===\n\n";

// Test 1: PHP is working
echo "✓ PHP is working\n";

// Test 2: Check config/db.php
echo "\nChecking database configuration...\n";
try {
    include('config/db.php');
    echo "✓ Database config loaded\n";
    echo "  - Base URL: " . BASE_URL . "\n";
    
    // Test 3: Test database connection
    echo "\nTesting database connection...\n";
    $result = $pdo->query("SELECT 1");
    echo "✓ Database connection successful\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 4: Check functions library
echo "\nChecking functions library...\n";
try {
    include('includes/functions.php');
    echo "✓ Functions library loaded\n";
    
    // Test CSRF function
    $token = generateCSRFToken();
    echo "✓ CSRF token generation working\n";
    echo "  - Token created: " . substr($token, 0, 10) . "...\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test 5: Check file permissions
echo "\nChecking file permissions...\n";
$dirs = [
    'uploads/members/',
    'uploads/news/',
    'uploads/projects/',
    'config/',
    'includes/'
];

foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        echo "✓ " . $dir . " exists\n";
    } else {
        echo "✗ " . $dir . " missing\n";
    }
}

echo "\n=== DIAGNOSTIC COMPLETE ===\n";
?>
