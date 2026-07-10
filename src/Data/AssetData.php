<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

final class AssetData
{
    public function __construct(
        public string $silkId,
        public string $silkCreated,
        public string $silkUpdated,
        public ?string $firstSeen,
        /** @var string[] */
        public array $sources,
        public string $assetType,
        /** @var \Xternalsoft\LararmisVipr\Data\LabelData[] */
        public array $labels,
        public bool $isActive,
        /** @var array<int, mixed> */
        public array $assetLinks,
        /** @var array<string, mixed> */
        public array $assetMetadata,
        public float $assetScore,
        /** @var string[] */
        public array $openTaskCves,
        /** @var array<int, mixed> */
        public array $exposureFactors,
        public int $exposureScore,
        /** @var string[] */
        public array $impactFactors,
        public int $impactScore,
        public float $priority,
        public int $riskScore,
        public int $openFindingsCount,
        public float $totalLabelScore,
        public OwnershipData $ownership,
        public PossibleOwnersData $possibleOwners,
        public IgnoredInfoData $ignoredInfo,
        /** @var array<int, mixed> */
        public array $environments,
        public string $externalId,
        public string $name,
        /** @var string[] */
        public array $resourceTypes,
        public string $accountId,
        public string $region,
        public string $platformName,
        /** @var string[] */
        public array $resourceIds,
        /** @var string[] */
        public array $serviceNames,
        public ?string $macAddresses,
        public ?string $machineDomains,
        /** @var string[] */
        public array $hostnames,
        public ?string $localIpAddresses,
        public ?string $externalIpAddresses,
        public ?string $gatewayIp,
        public ?bool $isExternalFacing,
        public ?string $osVersions,
        public ?string $hostPlatformName,
        public ?string $hostPlatformType,
        public ?string $platformModels,
        public ?string $platformManufacturers,
        /** @var int[] */
        public array $ports,
        /** @var array<string, mixed> */
        public array $customMetadata
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $labels = array_map(
            fn(array $label) => LabelData::fromArray($label),
            $data['labels'] ?? []
        );

        return new self(
            silkId: $data['silk_id'],
            silkCreated: $data['silk_created'],
            silkUpdated: $data['silk_updated'],
            firstSeen: $data['first_seen'] ?? null,
            sources: $data['sources'] ?? [],
            assetType: $data['asset_type'] ?? '',
            labels: $labels,
            isActive: (bool) ($data['is_active'] ?? false),
            assetLinks: $data['asset_links'] ?? [],
            assetMetadata: $data['asset_metadata'] ?? [],
            assetScore: (float) ($data['asset_score'] ?? 0.0),
            openTaskCves: $data['open_task_cves'] ?? [],
            exposureFactors: $data['exposure_factors'] ?? [],
            exposureScore: (int) ($data['exposure_score'] ?? 0),
            impactFactors: $data['impact_factors'] ?? [],
            impactScore: (int) ($data['impact_score'] ?? 0),
            priority: (float) ($data['priority'] ?? 0.0),
            riskScore: (int) ($data['risk_score'] ?? 0),
            openFindingsCount: (int) ($data['open_findings_count'] ?? 0),
            totalLabelScore: (float) ($data['total_label_score'] ?? 0.0),
            ownership: OwnershipData::fromArray($data['ownership'] ?? []),
            possibleOwners: PossibleOwnersData::fromArray($data['possible_owners'] ?? []),
            ignoredInfo: IgnoredInfoData::fromArray($data['ignored_info'] ?? []),
            environments: $data['environments'] ?? [],
            externalId: $data['external_id'] ?? '',
            name: $data['name'] ?? '',
            resourceTypes: $data['resource_types'] ?? [],
            accountId: $data['account_id'] ?? '',
            region: $data['region'] ?? '',
            platformName: $data['platform_name'] ?? '',
            resourceIds: $data['resource_ids'] ?? [],
            serviceNames: $data['service_names'] ?? [],
            macAddresses: $data['mac_addresses'] ?? null,
            machineDomains: $data['machine_domains'] ?? null,
            hostnames: $data['hostnames'] ?? [],
            localIpAddresses: $data['local_ip_addresses'] ?? null,
            externalIpAddresses: $data['external_ip_addresses'] ?? null,
            gatewayIp: $data['gateway_ip'] ?? null,
            isExternalFacing: $data['is_external_facing'] ?? null,
            osVersions: $data['os_versions'] ?? null,
            hostPlatformName: $data['host_platform_name'] ?? null,
            hostPlatformType: $data['host_platform_type'] ?? null,
            platformModels: $data['platform_models'] ?? null,
            platformManufacturers: $data['platform_manufacturers'] ?? null,
            ports: $data['ports'] ?? [],
            customMetadata: $data['custom_metadata'] ?? []
        );
    }
}
