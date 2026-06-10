<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Tests;

use PHPUnit\Framework\TestCase;
use VinDecoderVehicle\Sdk\Model\Engine;
use VinDecoderVehicle\Sdk\Model\FluidCapacity;
use VinDecoderVehicle\Sdk\Model\OemPartGroup;
use VinDecoderVehicle\Sdk\Model\RepairTime;

final class ModelTest extends TestCase
{
    public function testFluidCapacityMapping(): void
    {
        $fluid = FluidCapacity::fromArray([
            'ItemMPText' => 'Engine oil with filter',
            'QualColTextStr' => '',
            'ValueText' => '4,50',
            'ADQuantityTextStr' => 'Liter (s)',
            'AddTextStr' => '',
        ]);

        $this->assertSame('Engine oil with filter', $fluid->item);
        $this->assertSame('4,50', $fluid->value);
    }

    public function testOemPartGroupMapping(): void
    {
        $group = OemPartGroup::fromArray([
            'group' => 'Brake system',
            'shortname' => 'Accessories',
            'name' => 'Accessories, brake pads',
            'parts' => [
                ['manufacturer' => 'RENAULT', 'oe_number' => '440833410R'],
            ],
        ]);

        $this->assertSame('Brake system', $group->group);
        $this->assertCount(1, $group->parts);
        $this->assertSame('440833410R', $group->parts[0]->oeNumber);
    }

    public function testRepairTimeMapping(): void
    {
        $repair = RepairTime::fromArray([
            'workname' => 'Cambiar aceite del motor',
            'partname' => 'Aceite de motor 5W-30',
            'hours' => '1.5',
        ]);

        $this->assertSame('1.5', $repair->hours);
    }

    public function testEngineMapping(): void
    {
        $engine = Engine::fromArray([
            'Brand' => 'FORD',
            'Model' => 'FIESTA VI',
            'Description' => '1.25',
            'kiloWatts' => 44,
            'From' => '2008-06',
            'Until' => '',
            'EngineDetails' => [
                'EngineCode' => 'STJA',
            ],
        ]);

        $this->assertSame('STJA', $engine->getEngineCode());
        $this->assertSame(44, $engine->kiloWatts);
    }
}