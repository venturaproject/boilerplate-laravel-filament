<?php

declare(strict_types=1);

use Deptrac\Deptrac\Contract\Config\Collector\ClassLikeConfig;
use Deptrac\Deptrac\Contract\Config\DeptracConfig;
use Deptrac\Deptrac\Contract\Config\Layer;
use Deptrac\Deptrac\Contract\Config\Ruleset;

/*
 * Architectural convention
 *
 * - Domain is pure PHP and has no framework dependencies.
 * - Application owns use cases and ports; it must not depend on adapters.
 * - Infrastructure implements adapters for those ports.
 * - Filament is a presentation adapter. It may render Domain values, invoke
 *   Application use cases, and use Eloquent persistence models only as the UI
 *   adapter required by Filament tables and forms. Business writes belong in
 *   Application commands/use cases, never in Resources or Pages.
 */
return static function (DeptracConfig $config): void {
    $config
        ->paths(__DIR__ . '/app')
        ->layers(
            $domain = Layer::withName('Domain')->collectors(
                ClassLikeConfig::create('^App\\Domain\\'),
            ),
            $application = Layer::withName('Application')->collectors(
                ClassLikeConfig::create('^App\\Application\\'),
            ),
            $infrastructure = Layer::withName('Infrastructure')->collectors(
                ClassLikeConfig::create('^App\\Infrastructure\\(?!(?:Filament|Persistence)\\)'),
            ),
            $filament = Layer::withName('Filament')->collectors(
                ClassLikeConfig::create('^App\\Infrastructure\\Filament\\'),
            ),
            $persistence = Layer::withName('Persistence')->collectors(
                ClassLikeConfig::create('^App\\Infrastructure\\Persistence\\(?!(?:Eloquent\\Model)\\)'),
            ),
            $eloquentModels = Layer::withName('EloquentModels')->collectors(
                ClassLikeConfig::create('^App\\Infrastructure\\Persistence\\Eloquent\\Model\\'),
            ),
        )
        ->rulesets(
            Ruleset::forLayer($domain)->accesses($domain),
            Ruleset::forLayer($application)->accesses($domain, $application),
            Ruleset::forLayer($infrastructure)->accesses($domain, $application, $infrastructure, $persistence, $eloquentModels),
            Ruleset::forLayer($filament)->accesses($domain, $application, $filament, $eloquentModels),
            Ruleset::forLayer($persistence)->accesses($domain, $application, $persistence, $eloquentModels),
            Ruleset::forLayer($eloquentModels)->accesses($domain, $persistence, $eloquentModels),
        )
    ;
};
