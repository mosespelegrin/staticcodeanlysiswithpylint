<?php
function analyzeCode($filePath) {
    // Run Pylint for readability and maintainability analysis
    $pylintResult = shell_exec("pylint " . escapeshellarg($filePath) . " --disable=all --enable=C,R,W,E 2>&1");
    
    // Run Radon to check maintainability index and complexity
    $maintainabilityScore = shell_exec("radon mi " . escapeshellarg($filePath) . " -j");
    $complexityReport = shell_exec("radon cc " . escapeshellarg($filePath) . " -a -j");

    // Convert JSON results from Radon
    $maintainability = json_decode($maintainabilityScore, true);
    $complexity = json_decode($complexityReport, true);

    return [
        "readability" => nl2br($pylintResult),
        "maintainability" => $maintainability[$filePath] ?? "N/A",
        "performance" => $complexity[$filePath]['complexity'] ?? "N/A"
    ];
}
?>