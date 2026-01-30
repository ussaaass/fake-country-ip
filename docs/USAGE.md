# FakeCountryIp Usage Guide / FakeCountryIp 使用指南

## Overview / 概述

FakeCountryIp is a PHP library to generate fake IP addresses (IPv4 and IPv6) based on country codes.

FakeCountryIp 是一个 PHP 库，用于根据国家代码生成虚拟 IP 地址（IPv4 和 IPv6）。

## Installation / 安装

```bash
composer require ussaaass/fake-country-ip
```

## Basic Usage / 基本使用

### Initialize / 初始化

```php
use Ussaaass\FakeCountryIp\FakeCountryIp;

$faker = new FakeCountryIp();
```

### Generate IPv4 Address / 生成 IPv4 地址

```php
// Get a random IPv4 address for Australia
// 获取澳大利亚的随机 IPv4 地址
$ipv4 = $faker->getFakeV4IpByCountryCode('au');
echo $ipv4;  // 203.28.156.147

// Get a random IPv4 address for USA
// 获取美国的随机 IPv4 地址
$ipv4_us = $faker->getFakeV4IpByCountryCode('us');
echo $ipv4_us;  // 75.45.123.89
```

### Generate IPv6 Address / 生成 IPv6 地址

```php
// Get a random IPv6 address for Australia
// 获取澳大利亚的随机 IPv6 地址
$ipv6 = $faker->getFakeV6IpByCountryCode('au');
echo $ipv6;  // 2001:360:5a0:1c0::1

// Get a random IPv6 address for Japan
// 获取日本的随机 IPv6 地址
$ipv6_jp = $faker->getFakeV6IpByCountryCode('jp');
echo $ipv6_jp;  // 2001:200:dff:fff1::1
```

### Validate Country Code / 验证国家代码

```php
// Check if country has IPv4 data
// 检查国家是否有 IPv4 数据
if ($faker->isValidCountryCode('au')) {
    echo "Australia has IPv4 data";
    $ip = $faker->getFakeV4IpByCountryCode('au');
}

// Check if country has IPv6 data
// 检查国家是否有 IPv6 数据
if ($faker->isValidCountryCode('au', true)) {
    echo "Australia has IPv6 data";
    $ip = $faker->getFakeV6IpByCountryCode('au');
}

// Check if country code is invalid
// 检查无效的国家代码
if (!$faker->isValidCountryCode('invalid')) {
    echo "Country not found";
}
```

## Error Handling / 错误处理

All methods return null on failure.

所有方法在失败时返回 null。

```php
$ip = $faker->getFakeV4IpByCountryCode('invalid');

if ($ip === null) {
    echo "Unable to generate IP for this country";
    // 无法为该国家生成 IP 地址
} else {
    echo "Generated IP: " . $ip;
    // 生成的 IP: ...
}
```

## Supported Countries / 支持的国家

- **IPv4:** 239 countries/regions
- **IPv4:** 239 个国家/地区

- **IPv6:** 232 countries/regions  
- **IPv6:** 232 个国家/地区

Example country codes / 示例国家代码:
- `au` - Australia / 澳大利亚
- `us` - United States / 美国
- `gb` - United Kingdom / 英国
- `ca` - Canada / 加拿大
- `de` - Germany / 德国
- `fr` - France / 法国
- `jp` - Japan / 日本
- `cn` - China / 中国
- `in` - India / 印度
- `br` - Brazil / 巴西

## Case Insensitivity / 大小写不敏感

Country codes are case-insensitive / 国家代码不区分大小写:

```php
$faker->getFakeV4IpByCountryCode('au');   // ✓ Correct / 正确
$faker->getFakeV4IpByCountryCode('AU');   // ✓ Correct / 正确
$faker->getFakeV4IpByCountryCode('Au');   // ✓ Correct / 正确
```

## Examples / 示例

### Generate Test Data / 生成测试数据

```php
$faker = new FakeCountryIp();

// Generate IPs for multiple countries
// 为多个国家生成 IP 地址
$countries = ['au', 'us', 'gb', 'ca', 'de', 'fr', 'jp', 'cn', 'in', 'br'];

foreach ($countries as $country) {
    $ipv4 = $faker->getFakeV4IpByCountryCode($country);
    $ipv6 = $faker->getFakeV6IpByCountryCode($country);
    
    echo "Country: $country, IPv4: $ipv4, IPv6: $ipv6\n";
}
```

### Unit Testing / 单元测试

```php
use PHPUnit\Framework\TestCase;
use Ussaaass\FakeCountryIp\FakeCountryIp;

class MyTest extends TestCase
{
    private FakeCountryIp $faker;
    
    protected function setUp(): void
    {
        $this->faker = new FakeCountryIp();
    }
    
    public function testWithAustralianIP()
    {
        $ip = $this->faker->getFakeV4IpByCountryCode('au');
        $this->assertNotNull($ip);
        $this->assertIsString($ip);
    }
}
```

## Public Methods / 公共方法

### getFakeV4IpByCountryCode(string $countryCode): ?string

Get a random IPv4 address for a specific country.

获取指定国家的随机 IPv4 地址。

**Parameters / 参数:**
- `$countryCode` - Country code (e.g., 'au') / 国家代码（例如 'au'）

**Returns / 返回:**
- IPv4 address string or null if country not found / IPv4 地址字符串，如果国家不存在则返回 null

### getFakeV6IpByCountryCode(string $countryCode): ?string

Get a random IPv6 address for a specific country.

获取指定国家的随机 IPv6 地址。

**Parameters / 参数:**
- `$countryCode` - Country code / 国家代码

**Returns / 返回:**
- IPv6 address string or null if country not found / IPv6 地址字符串，如果国家不存在则返回 null

### isValidCountryCode(string $countryCode, bool $ipv6 = false): bool

Validate if a country code is supported.

验证国家代码是否受支持。

**Parameters / 参数:**
- `$countryCode` - Country code / 国家代码
- `$ipv6` - Check IPv6 data (default: false, checks IPv4) / 检查 IPv6 数据（默认：false，检查 IPv4）

**Returns / 返回:**
- true if country has the specified data type, false otherwise / 如果国家有指定的数据类型返回 true，否则返回 false
