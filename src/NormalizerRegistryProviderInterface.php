<?php

namespace Paysera\Component\Normalization;

interface NormalizerRegistryProviderInterface
{
    public function getDefaultNormalizerRegistry(): NormalizerRegistryInterface;

    /**
     * @param string|null $normalizationGroup Always pass an argument – the `= null` default will be removed
     * @return NormalizerRegistryInterface
     */
    public function getNormalizerRegistryForNormalizationGroup(
        ?string $normalizationGroup = null
    ): NormalizerRegistryInterface;
}
