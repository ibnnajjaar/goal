<?php

declare(strict_types=1);

function getUserInput(string $prompt, bool $required = true): string
{
    do {
        echo $prompt . ": ";
        $input = trim(fgets(STDIN));

        if (! $required || strlen($input) > 0) {
            return $input;
        }

        echo "This field is required. Please try again.\n";
    } while (true);
}

function updateReadmeContent(string $content, array $replacements): string
{
    foreach ($replacements as $placeholder => $value) {
        $content = str_replace($placeholder, $value, $content);
    }
    return $content;
}

// Read the README.md file
$readmePath = __DIR__ . '/README.md';
$content = file_get_contents($readmePath);

if ($content === false) {
    die("Error: Unable to read README.md file\n");
}

// Collect user input
$replacements = [
    '[Project Name]'        => getUserInput('Enter project name'),
    '[Project Description]' => getUserInput('Enter project description'),
    '[Repository Name]' => getUserInput('Enter repository name'),
];

// Update content
$updatedContent = updateReadmeContent($content, $replacements);

// Save the updated content
if (file_put_contents($readmePath, $updatedContent) === false) {
    die("Error: Unable to write to README.md file\n");
}

echo "README.md has been updated successfully!\n";

// Register signal handler for CTRL+C
pcntl_signal(SIGINT, function () {
    echo "\nAborted. File will not be deleted.\n";
    exit(0);
});

echo "This file will be deleted in:\n";
for ($i = 3; $i > 0; $i--) {
    echo "$i...\n";
    sleep(1);
    pcntl_signal_dispatch();
}

if (unlink(__FILE__)) {
    echo "Configuration file has been deleted successfully.\n";
} else {
    echo "Failed to delete configuration file.\n";
}
