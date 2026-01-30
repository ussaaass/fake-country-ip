<?php

declare(strict_types=1);

namespace Ussaaass\FakeCountryIp;

class FakeCountryIp
{
    protected ?array $v4_data = null;
    protected ?array $v6_data = null;

    protected string $v4_file;
    protected string $v6_file;

    public function __construct()
    {
        $this->v4_file = __DIR__ . '/../resources/zone-json/ipv4-zones.json';
        $this->v6_file = __DIR__ . '/../resources/zone-json/ipv6-zones.json';

        if (!file_exists($this->v4_file)) {
            throw new \RuntimeException("IPv4 zones file not found: {$this->v4_file}");
        }
        if (!file_exists($this->v6_file)) {
            throw new \RuntimeException("IPv6 zones file not found: {$this->v6_file}");
        }
    }

    /**
     * 获取 IPv4 数据
     * 使用懒加载模式，只在第一次使用时加载整个 JSON 文件
     */
    protected function getV4Data(): array
    {
        if ($this->v4_data === null) {
            $this->v4_data = json_decode(file_get_contents($this->v4_file), true, 512, JSON_THROW_ON_ERROR);
        }
        return $this->v4_data;
    }

    /**
     * 获取 IPv6 数据
     * 使用懒加载模式，只在第一次使用时加载整个 JSON 文件
     */
    protected function getV6Data(): array
    {
        if ($this->v6_data === null) {
            $this->v6_data = json_decode(file_get_contents($this->v6_file), true, 512, JSON_THROW_ON_ERROR);
        }
        return $this->v6_data;
    }

    /**
     * 获取指定国家的 IPv4 CIDR 范围列表
     *
     * @param string $countryCode 国家代码（如 'au', 'us', 'cn'）
     * @return array|null CIDR 范围数组，如果国家不存在则返回 null
     */
    protected function getV4CidrsByCountry(string $countryCode): ?array
    {
        try {
            $v4 = $this->getV4Data();

            if (!isset($v4[$countryCode])) {
                return null;
            }

            $ranges = $v4[$countryCode];

            if (!is_array($ranges) || count($ranges) === 0) {
                return null;
            }

            return $ranges;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * 获取指定国家的 IPv6 CIDR 范围列表
     *
     * @param string $countryCode 国家代码
     * @return array|null CIDR 范围数组，如果国家不存在则返回 null
     */
    protected function getV6CidrsByCountry(string $countryCode): ?array
    {
        try {
            $v6 = $this->getV6Data();

            if (!isset($v6[$countryCode])) {
                return null;
            }

            $ranges = $v6[$countryCode];

            if (!is_array($ranges) || count($ranges) === 0) {
                return null;
            }

            return $ranges;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * 将 CIDR 记号转换为 IP 范围（最小和最大 IP）
     *
     * @param string $cidr CIDR 格式的 IP 范围，如 "192.168.1.0/24"
     * @return array|null 包含 'min' 和 'max' 的数组，包含起始和结束 IP（整数形式）
     */
    protected function cidrToRange(string $cidr): ?array
    {
        list($ip, $mask) = explode('/', $cidr, 2);

        $ip_long = ip2long($ip);
        if ($ip_long === false) {
            return null;
        }

        $mask = (int)$mask;
        if ($mask < 0 || $mask > 32) {
            return null;
        }

        // 计算网络掩码
        $maskbits = str_repeat('1', $mask) . str_repeat('0', 32 - $mask);
        $mask_long = bindec($maskbits);

        // 计算范围
        $min = $ip_long & $mask_long;
        $max = $min + (pow(2, 32 - $mask) - 1);

        return [
            'min' => $min,
            'max' => $max,
        ];
    }

    /**
     * 将 CIDR 记号转换为 IPv6 范围
     *
     * @param string $cidr IPv6 CIDR 格式，如 "2001:db8::/32"
     * @return array|null 包含 'min' 和 'max' 的数组（作为二进制字符串）
     */
    protected function cidrToRangeV6(string $cidr): ?array
    {
        list($ip, $mask) = explode('/', $cidr, 2);

        $mask = (int)$mask;
        if ($mask < 0 || $mask > 128) {
            return null;
        }

        // 将 IPv6 地址转换为二进制字符串
        $ip_binary = inet_pton($ip);
        if ($ip_binary === false) {
            return null;
        }

        // 转换为二进制字符串用于位操作
        $ip_bits = '';
        for ($i = 0; $i < 16; $i++) {
            $ip_bits .= str_pad(decbin(ord($ip_binary[$i])), 8, '0', STR_PAD_LEFT);
        }

        // 创建掩码
        $maskbits = str_repeat('1', $mask) . str_repeat('0', 128 - $mask);

        // 应用掩码获取最小值
        $min_bits = '';
        for ($i = 0; $i < 128; $i++) {
            $min_bits .= ($ip_bits[$i] === '1' && $maskbits[$i] === '1') ? '1' : '0';
        }

        // 获取最大值（所有主机位设置为1）
        $max_bits = '';
        for ($i = 0; $i < 128; $i++) {
            if ($i < $mask) {
                $max_bits .= $min_bits[$i];
            } else {
                $max_bits .= '1';
            }
        }

        return [
            'min' => $min_bits,
            'max' => $max_bits,
        ];
    }

    /**
     * 从指定范围内生成随机 IPv4 地址
     *
     * @param int $min 最小 IP（整数形式）
     * @param int $max 最大 IP（整数形式）
     * @return string 随机 IPv4 地址
     */
    protected function generateRandomIpV4(int $min, int $max): string
    {
        $random_long = random_int($min, $max);
        return long2ip($random_long);
    }

    /**
     * 从指定范围内生成随机 IPv6 地址
     *
     * @param string $min_bits 最小值（二进制字符串）
     * @param string $max_bits 最大值（二进制字符串）
     * @return string 随机 IPv6 地址
     */
    protected function generateRandomIpV6(string $min_bits, string $max_bits): string
    {
        // 简化实现：在范围内随机选择比特位
        $result_bits = '';
        for ($i = 0; $i < 128; $i++) {
            if ($min_bits[$i] === $max_bits[$i]) {
                // 如果最小值和最大值相同，使用该位
                $result_bits .= $min_bits[$i];
            } else {
                // 否则随机选择
                $result_bits .= random_int(0, 1) ? '1' : '0';
            }
        }

        // 将二进制字符串转换回 IPv6 地址
        $binary = '';
        for ($i = 0; $i < 16; $i++) {
            $byte = substr($result_bits, $i * 8, 8);
            $binary .= chr(bindec($byte));
        }

        return inet_ntop($binary);
    }

    /**
     * 获取指定国家的随机 IPv4 地址
     *
     * @param string $countryCode 国家代码（如 'au', 'us', 'cn'）
     * @return string|null 随机 IPv4 地址，如果国家不存在或获取失败则返回 null
     */
    public function getFakeV4IpByCountryCode(string $countryCode): ?string
    {
        $countryCode = strtolower($countryCode);
        $cidrs = $this->getV4CidrsByCountry($countryCode);

        if ($cidrs === null || count($cidrs) === 0) {
            return null;
        }

        // 随机选择一个 CIDR 范围
        $cidr = $cidrs[array_rand($cidrs)];

        // 将 CIDR 转换为范围
        $range = $this->cidrToRange($cidr);
        if ($range === null) {
            return null;
        }

        // 生成随机 IP
        return $this->generateRandomIpV4($range['min'], $range['max']);
    }

    /**
     * 获取指定国家的随机 IPv6 地址
     *
     * @param string $countryCode 国家代码
     * @return string|null 随机 IPv6 地址，如果国家不存在或获取失败则返回 null
     */
    public function getFakeV6IpByCountryCode(string $countryCode): ?string
    {
        $countryCode = strtolower($countryCode);
        $cidrs = $this->getV6CidrsByCountry($countryCode);

        if ($cidrs === null || count($cidrs) === 0) {
            return null;
        }

        // 随机选择一个 CIDR 范围
        $cidr = $cidrs[array_rand($cidrs)];

        // 将 CIDR 转换为范围
        $range = $this->cidrToRangeV6($cidr);
        if ($range === null) {
            return null;
        }

        // 生成随机 IP
        return $this->generateRandomIpV6($range['min'], $range['max']);
    }

    /**
     * 验证国家代码是否存在
     *
     * @param string $countryCode 国家代码
     * @param bool $ipv6 是否检查 IPv6（默认检查 IPv4）
     * @return bool 国家是否存在
     */
    public function isValidCountryCode(string $countryCode, bool $ipv6 = false): bool
    {
        $countryCode = strtolower($countryCode);
        $cidrs = $ipv6
            ? $this->getV6CidrsByCountry($countryCode)
            : $this->getV4CidrsByCountry($countryCode);

        return $cidrs !== null && count($cidrs) > 0;
    }
}