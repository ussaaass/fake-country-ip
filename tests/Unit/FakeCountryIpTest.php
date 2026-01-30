<?php

declare(strict_types=1);

namespace Ussaaass\FakeCountryIp\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Ussaaass\FakeCountryIp\FakeCountryIp;

class FakeCountryIpTest extends TestCase
{
    private FakeCountryIp $faker;

    protected function setUp(): void
    {
        $this->faker = new FakeCountryIp();
    }

    /**
     * Test generating a valid IPv4 address for Australia
     */
    public function testGenerateValidIPv4AddressForAustralia(): void
    {
        $ip = $this->faker->getFakeV4IpByCountryCode('au');

        $this->assertNotNull($ip);
        $this->assertIsString($ip);
        $this->assertTrue(filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false);
    }

    /**
     * Test generating a valid IPv4 address for USA
     */
    public function testGenerateValidIPv4AddressForUSA(): void
    {
        $ip = $this->faker->getFakeV4IpByCountryCode('us');

        $this->assertNotNull($ip);
        $this->assertIsString($ip);
        $this->assertTrue(filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false);
    }

    /**
     * Test generating a valid IPv6 address for Australia
     */
    public function testGenerateValidIPv6AddressForAustralia(): void
    {
        $ip = $this->faker->getFakeV6IpByCountryCode('au');

        $this->assertNotNull($ip);
        $this->assertIsString($ip);
        $this->assertTrue(filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false);
    }

    /**
     * Test generating a valid IPv6 address for Japan
     */
    public function testGenerateValidIPv6AddressForJapan(): void
    {
        $ip = $this->faker->getFakeV6IpByCountryCode('jp');

        $this->assertNotNull($ip);
        $this->assertIsString($ip);
        $this->assertTrue(filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false);
    }

    /**
     * Test that multiple calls generate different IPs
     */
    public function testMultipleCallsGenerateDifferentIPs(): void
    {
        $ips = [];
        for ($i = 0; $i < 5; $i++) {
            $ip = $this->faker->getFakeV4IpByCountryCode('au');
            $ips[] = $ip;
        }

        $uniqueIps = count(array_unique($ips));
        $this->assertGreaterThan(1, $uniqueIps, 'Should generate different IPs');
    }

    /**
     * Test that invalid country code returns null
     */
    public function testInvalidCountryCodeReturnsNull(): void
    {
        $ip = $this->faker->getFakeV4IpByCountryCode('invalid');
        $this->assertNull($ip);
    }

    /**
     * Test that invalid country code for IPv6 returns null
     */
    public function testInvalidCountryCodeIPv6ReturnsNull(): void
    {
        $ip = $this->faker->getFakeV6IpByCountryCode('invalid');
        $this->assertNull($ip);
    }

    /**
     * Test validating existing country code for IPv4
     */
    public function testIsValidCountryCodeIPv4(): void
    {
        $this->assertTrue($this->faker->isValidCountryCode('au'));
        $this->assertTrue($this->faker->isValidCountryCode('us'));
        $this->assertTrue($this->faker->isValidCountryCode('gb'));
        $this->assertTrue($this->faker->isValidCountryCode('cn'));
    }

    /**
     * Test validating existing country code for IPv6
     */
    public function testIsValidCountryCodeIPv6(): void
    {
        $this->assertTrue($this->faker->isValidCountryCode('au', true));
        $this->assertTrue($this->faker->isValidCountryCode('us', true));
        $this->assertTrue($this->faker->isValidCountryCode('jp', true));
    }

    /**
     * Test validating invalid country code
     */
    public function testIsInvalidCountryCode(): void
    {
        $this->assertFalse($this->faker->isValidCountryCode('invalid'));
        $this->assertFalse($this->faker->isValidCountryCode('invalid', true));
    }

    /**
     * Test case insensitivity for country codes
     */
    public function testCountryCodeCaseInsensitive(): void
    {
        $ipLower = $this->faker->getFakeV4IpByCountryCode('au');
        $ipUpper = $this->faker->getFakeV4IpByCountryCode('AU');
        $ipMixed = $this->faker->getFakeV4IpByCountryCode('Au');

        $this->assertNotNull($ipLower);
        $this->assertNotNull($ipUpper);
        $this->assertNotNull($ipMixed);
    }

    /**
     * Test that both IPv4 and IPv6 can be generated for the same country
     */
    public function testBothIPv4AndIPv6ForSameCountry(): void
    {
        $ipv4 = $this->faker->getFakeV4IpByCountryCode('au');
        $ipv6 = $this->faker->getFakeV6IpByCountryCode('au');

        $this->assertNotNull($ipv4);
        $this->assertNotNull($ipv6);
        $this->assertTrue(filter_var($ipv4, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false);
        $this->assertTrue(filter_var($ipv6, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false);
    }

    /**
     * Test that generated IPv4 addresses are valid for multiple countries
     */
    public function testGeneratedIPv4AddressesAreValid(): void
    {
        $countries = ['au', 'us', 'gb', 'ca', 'de', 'fr', 'jp', 'cn'];

        foreach ($countries as $country) {
            $ip = $this->faker->getFakeV4IpByCountryCode($country);
            $this->assertNotNull($ip, "Failed to generate IPv4 for $country");
            $this->assertTrue(
                filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false,
                "Invalid IPv4 generated for $country: $ip"
            );
        }
    }

    /**
     * Test that generated IPv6 addresses are valid for multiple countries
     */
    public function testGeneratedIPv6AddressesAreValid(): void
    {
        $countries = ['au', 'us', 'gb', 'ca', 'de', 'fr', 'jp', 'cn'];

        foreach ($countries as $country) {
            $ip = $this->faker->getFakeV6IpByCountryCode($country);
            if ($ip !== null) {
                $this->assertTrue(
                    filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false,
                    "Invalid IPv6 generated for $country: $ip"
                );
            }
        }
    }

    /**
     * Test supported countries
     */
    public function testSupportedCountriesIPv4(): void
    {
        $supportedCountries = ['au', 'us', 'gb', 'ca', 'de', 'fr', 'jp', 'cn', 'in', 'br'];

        foreach ($supportedCountries as $country) {
            $this->assertTrue(
                $this->faker->isValidCountryCode($country),
                "Country $country should be supported for IPv4"
            );
        }
    }

    /**
     * Test country validation accuracy
     */
    public function testCountryValidationAccuracy(): void
    {
        $this->assertTrue($this->faker->isValidCountryCode('au'));
        $this->assertTrue($this->faker->isValidCountryCode('us'));
        $this->assertFalse($this->faker->isValidCountryCode('xx'));
        $this->assertFalse($this->faker->isValidCountryCode(''));
    }
}
