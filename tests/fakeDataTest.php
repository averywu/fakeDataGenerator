<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../fakeData.php';

class fakeDataTest extends TestCase
{
    private \fakeData\fakeData $fakeData;

    protected function setUp(): void
    {
        $this->fakeData = new \fakeData\fakeData();
    }

    // ---------------------------------------------------------------
    // getGender()
    // ---------------------------------------------------------------

    public function testGetGenderReturnsString(): void
    {
        $gender = $this->fakeData->getGender();
        $this->assertIsString($gender);
    }

    public function testGetGenderReturnsOnlyMOrF(): void
    {
        // Run multiple times to cover both branches
        $results = [];
        for ($i = 0; $i < 200; $i++) {
            $results[] = $this->fakeData->getGender();
        }
        $unique = array_unique($results);
        sort($unique);

        // Both M and F should appear over 200 iterations
        $this->assertContains('M', $unique);
        $this->assertContains('F', $unique);
        // Only M and F should ever appear
        $this->assertCount(2, $unique);
    }

    // ---------------------------------------------------------------
    // getAge()
    // ---------------------------------------------------------------

    public function testGetAgeReturnsInt(): void
    {
        $age = $this->fakeData->getAge();
        $this->assertIsInt($age);
    }

    public function testGetAgeWithinRange(): void
    {
        for ($i = 0; $i < 200; $i++) {
            $age = $this->fakeData->getAge();
            $this->assertGreaterThanOrEqual(15, $age);
            $this->assertLessThanOrEqual(85, $age);
        }
    }

    // ---------------------------------------------------------------
    // randFirstName()
    // ---------------------------------------------------------------

    public function testRandFirstNameReturnsNonEmptyString(): void
    {
        $firstName = $this->fakeData->randFirstName();
        $this->assertIsString($firstName);
        $this->assertNotEmpty($firstName);
    }

    public function testRandFirstNameReturnsSingleCharacter(): void
    {
        // Chinese first names from the array are single characters
        $firstName = $this->fakeData->randFirstName();
        $this->assertEquals(1, mb_strlen($firstName, 'UTF-8'));
    }

    public function testRandFirstNameReturnsValidUtf8(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $firstName = $this->fakeData->randFirstName();
            $this->assertTrue(
                mb_check_encoding($firstName, 'UTF-8'),
                'randFirstName() should return valid UTF-8'
            );
        }
    }

    public function testRandFirstNameIsRandom(): void
    {
        $names = [];
        for ($i = 0; $i < 100; $i++) {
            $names[] = $this->fakeData->randFirstName();
        }
        // Over 100 iterations we should get more than 1 unique name
        $this->assertGreaterThan(1, count(array_unique($names)));
    }

    // ---------------------------------------------------------------
    // randLastName()
    // ---------------------------------------------------------------

    public function testRandLastNameReturnsNonEmptyString(): void
    {
        $lastName = $this->fakeData->randLastName();
        $this->assertIsString($lastName);
        $this->assertNotEmpty($lastName);
    }

    public function testRandLastNameReturnsOneOrTwoCharacters(): void
    {
        for ($i = 0; $i < 200; $i++) {
            $lastName = $this->fakeData->randLastName();
            $len = mb_strlen($lastName, 'UTF-8');
            $this->assertGreaterThanOrEqual(1, $len);
            $this->assertLessThanOrEqual(2, $len);
        }
    }

    public function testRandLastNameSetsGenderProperty(): void
    {
        // After calling randLastName, the internal gender should be set
        $this->fakeData->randLastName();

        // Use randName -> getFakeDatas to verify gender is set
        $data = $this->fakeData->getFakeDatas(1);
        $this->assertContains($data->gender, ['M', 'F']);
    }

    public function testRandLastNameSetsAgeProperty(): void
    {
        $this->fakeData->randLastName();
        $data = $this->fakeData->getFakeDatas(1);
        $this->assertGreaterThanOrEqual(15, $data->age);
        $this->assertLessThanOrEqual(85, $data->age);
    }

    public function testRandLastNameReturnsValidUtf8(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $lastName = $this->fakeData->randLastName();
            $this->assertTrue(
                mb_check_encoding($lastName, 'UTF-8'),
                'randLastName() should return valid UTF-8'
            );
        }
    }

    // ---------------------------------------------------------------
    // randName()
    // ---------------------------------------------------------------

    public function testRandNameReturnsNonEmptyString(): void
    {
        $name = $this->fakeData->randName();
        $this->assertIsString($name);
        $this->assertNotEmpty($name);
    }

    public function testRandNameReturnsTwoOrThreeCharacters(): void
    {
        // First name is always 1 char, last name is 1 or 2 chars
        for ($i = 0; $i < 200; $i++) {
            $name = $this->fakeData->randName();
            $len = mb_strlen($name, 'UTF-8');
            $this->assertGreaterThanOrEqual(2, $len);
            $this->assertLessThanOrEqual(3, $len);
        }
    }

    public function testRandNameReturnsValidUtf8(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $name = $this->fakeData->randName();
            $this->assertTrue(
                mb_check_encoding($name, 'UTF-8'),
                'randName() should return valid UTF-8'
            );
        }
    }

    // ---------------------------------------------------------------
    // getFakeDatas() — single record ($count = 1)
    // ---------------------------------------------------------------

    public function testGetFakeDatasSingleReturnsObject(): void
    {
        $data = $this->fakeData->getFakeDatas(1);
        $this->assertIsObject($data);
        $this->assertInstanceOf(\stdClass::class, $data);
    }

    public function testGetFakeDatasSingleHasRequiredProperties(): void
    {
        $data = $this->fakeData->getFakeDatas(1);
        $this->assertTrue(property_exists($data, 'name'));
        $this->assertTrue(property_exists($data, 'age'));
        $this->assertTrue(property_exists($data, 'gender'));
    }

    public function testGetFakeDatasSingleNameIsNonEmptyString(): void
    {
        $data = $this->fakeData->getFakeDatas(1);
        $this->assertIsString($data->name);
        $this->assertNotEmpty($data->name);
    }

    public function testGetFakeDatasSingleGenderIsMOrF(): void
    {
        $data = $this->fakeData->getFakeDatas(1);
        $this->assertContains($data->gender, ['M', 'F']);
    }

    public function testGetFakeDatasSingleAgeInRange(): void
    {
        $data = $this->fakeData->getFakeDatas(1);
        $this->assertIsInt($data->age);
        $this->assertGreaterThanOrEqual(15, $data->age);
        $this->assertLessThanOrEqual(85, $data->age);
    }

    public function testGetFakeDatasDefaultCount(): void
    {
        // Default parameter should produce a single object (not array)
        $data = $this->fakeData->getFakeDatas();
        $this->assertInstanceOf(\stdClass::class, $data);
    }

    // ---------------------------------------------------------------
    // getFakeDatas() — multiple records ($count > 1)
    // ---------------------------------------------------------------

    public function testGetFakeDatasMultipleReturnsArray(): void
    {
        $data = $this->fakeData->getFakeDatas(5);
        $this->assertIsArray($data);
    }

    public function testGetFakeDatasMultipleReturnsCorrectCount(): void
    {
        $count = 10;
        $data = $this->fakeData->getFakeDatas($count);
        $this->assertCount($count, $data);
    }

    public function testGetFakeDatasMultipleEachHasRequiredProperties(): void
    {
        $data = $this->fakeData->getFakeDatas(10);
        foreach ($data as $item) {
            $this->assertInstanceOf(\stdClass::class, $item);
            $this->assertTrue(property_exists($item, 'name'));
            $this->assertTrue(property_exists($item, 'age'));
            $this->assertTrue(property_exists($item, 'gender'));
        }
    }

    public function testGetFakeDatasMultipleValidValues(): void
    {
        $data = $this->fakeData->getFakeDatas(20);
        foreach ($data as $item) {
            $this->assertIsString($item->name);
            $this->assertNotEmpty($item->name);
            $this->assertContains($item->gender, ['M', 'F']);
            $this->assertIsInt($item->age);
            $this->assertGreaterThanOrEqual(15, $item->age);
            $this->assertLessThanOrEqual(85, $item->age);
        }
    }

    public function testGetFakeDatasMultipleHasRandomness(): void
    {
        $data = $this->fakeData->getFakeDatas(50);
        $names = array_map(fn($item) => $item->name, $data);
        // 50 records should have more than 1 unique name
        $this->assertGreaterThan(1, count(array_unique($names)));
    }

    public function testGetFakeDatasCountOfTwo(): void
    {
        // Edge case: count = 2 (smallest count that triggers array path)
        $data = $this->fakeData->getFakeDatas(2);
        $this->assertIsArray($data);
        $this->assertCount(2, $data);
    }

    // ---------------------------------------------------------------
    // Integration / edge cases
    // ---------------------------------------------------------------

    public function testMultipleInstancesAreIndependent(): void
    {
        $a = new \fakeData\fakeData();
        $b = new \fakeData\fakeData();

        $dataA = $a->getFakeDatas(1);
        $dataB = $b->getFakeDatas(1);

        // Both should produce valid results independently
        $this->assertIsString($dataA->name);
        $this->assertIsString($dataB->name);
    }

    public function testConsecutiveCallsProduceValidResults(): void
    {
        // Calling methods multiple times should always produce valid results
        for ($i = 0; $i < 10; $i++) {
            $data = $this->fakeData->getFakeDatas(1);
            $this->assertIsString($data->name);
            $this->assertNotEmpty($data->name);
            $this->assertContains($data->gender, ['M', 'F']);
            $this->assertGreaterThanOrEqual(15, $data->age);
            $this->assertLessThanOrEqual(85, $data->age);
        }
    }

    public function testGetFakeDatasLargeCount(): void
    {
        $data = $this->fakeData->getFakeDatas(100);
        $this->assertIsArray($data);
        $this->assertCount(100, $data);

        // Verify all records are valid
        foreach ($data as $item) {
            $this->assertInstanceOf(\stdClass::class, $item);
            $this->assertNotEmpty($item->name);
            $this->assertContains($item->gender, ['M', 'F']);
            $this->assertGreaterThanOrEqual(15, $item->age);
            $this->assertLessThanOrEqual(85, $item->age);
        }
    }
}
