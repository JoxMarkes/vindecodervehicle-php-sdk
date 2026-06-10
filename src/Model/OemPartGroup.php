<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Model;

final class OemPartGroup
{
    /**
     * @param OemPart[] $parts
     */
    public function __construct(
        public readonly string $group,
        public readonly string $shortname,
        public readonly string $name,
        public readonly array $parts,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $parts = array_map(
            static fn (array $part): OemPart => OemPart::fromArray($part),
            $data['parts'] ?? [],
        );

        return new self(
            group: (string) ($data['group'] ?? ''),
            shortname: (string) ($data['shortname'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            parts: $parts,
        );
    }
}