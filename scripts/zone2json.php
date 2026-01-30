#!/usr/bin/env php
<?php

declare(strict_types=1);

require_once __DIR__ . "/../vendor/autoload.php";

/**
 * 从 zone 文件读取所有 IP 范围
 *
 * @param string $filePath zone 文件路径
 * @return array IP 范围数组
 */
function readZoneFile(string $filePath): array
{
    $ranges = [];
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if ($lines === false) {
        throw new RuntimeException("Failed to read file: $filePath");
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line)) {
            $ranges[] = $line;
        }
    }

    return $ranges;
}

/**
 * 将 zone 文件转换为 JSON 格式
 *
 * @param string $sourceDir 源目录路径
 * @param string $outputFile 输出 JSON 文件路径
 * @return void
 */
function convertZonesToJson(string $sourceDir, string $outputFile): void
{
    if (!is_dir($sourceDir)) {
        throw new RuntimeException("Directory not found: $sourceDir");
    }

    $zones = [];

    // 读取所有 .zone 文件
    $files = glob("$sourceDir/*.zone");
    if ($files === false) {
        throw new RuntimeException("Failed to glob zone files");
    }

    foreach ($files as $filePath) {
        $filename = basename($filePath);
        // 移除 .zone 后缀
        $countryCode = substr($filename, 0, -5);

        echo "Processing: $countryCode ... ";
        try {
            $ranges = readZoneFile($filePath);
            $zones[$countryCode] = $ranges;
            echo "OK (" . count($ranges) . " ranges)\n";
        } catch (Exception $e) {
            echo "ERROR: " . $e->getMessage() . "\n";
        }
    }

    // 创建输出目录
    $outputDir = dirname($outputFile);
    if (!is_dir($outputDir)) {
        if (!mkdir($outputDir, 0755, true)) {
            throw new RuntimeException("Failed to create directory: $outputDir");
        }
    }

    // 写入 JSON 文件
    $json = json_encode($zones, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException("Failed to encode JSON: " . json_last_error_msg());
    }

    if (file_put_contents($outputFile, $json) === false) {
        throw new RuntimeException("Failed to write file: $outputFile");
    }

    echo "\nSuccessfully wrote to: $outputFile\n";
    echo "Total countries: " . count($zones) . "\n";
}

try {
    $projectRoot = __DIR__ . "/..";

    // 处理 IPv4 zones
    echo "=== Processing IPv4 Zones ===\n";
    convertZonesToJson(
        "$projectRoot/resources/ipv4-all-zones",
        "$projectRoot/resources/zone-json/ipv4-zones.json"
    );

    echo "\n=== Processing IPv6 Zones ===\n";
    // 处理 IPv6 zones
    convertZonesToJson(
        "$projectRoot/resources/ipv6-all-zones",
        "$projectRoot/resources/zone-json/ipv6-zones.json"
    );

    echo "\n✓ All conversions completed successfully!\n";
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
