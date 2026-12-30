<?php

// AI-TRANSLATED: verify against original OGame text
return [
    'space_dock' => [
        'name' => 'Dock spatial',
        'description' => 'Les épaves peuvent être réparées au dock spatial.',
        'description_long' => 'Le dock spatial offre la possibilité de réparer les vaisseaux détruits au combat et qui ont laissé des épaves. Le temps de réparation dure au maximum 12 heures, mais il faut au moins 30 minutes jusqu\'à ce que les vaisseaux puissent être remis en service.

Puisque le dock spatial flotte en orbite, il ne nécessite pas de champ planétaire.',
        'requirements' => 'Nécessite le chantier spatial au niveau 2',
        'field_consumption' => 'N\'occupe aucune case de la planète (en orbite)',
        'wreck_field_section' => 'Champ d\'épaves',
        'no_wreck_field' => 'Aucun champ d\'épaves à cet endroit.',
        'wreck_field_info' => 'Un champ d\'épaves contenant des vaisseaux réparables est disponible.',
        'ships_available' => 'Vaisseaux disponibles pour réparation : {count}',
        'repair_capacity' => 'Capacité de réparation basée sur le niveau du dock spatial {level}',
        'start_repair' => 'Lancer la réparation du champ d\'épaves',
        'repair_in_progress' => 'Réparations en cours',
        'repair_completed' => 'Réparations terminées',
        'deploy_ships' => 'Remettre les vaisseaux réparés en service',
        'burn_wreck_field' => 'Brûler le champ d\'épaves',
        'repair_time' => 'Temps de réparation estimé : {time}',
        'repair_progress' => 'Progression de la réparation : {progress} %',
        'completion_time' => 'Fin : {time}',
        'auto_deploy_warning' => 'Les vaisseaux seront automatiquement remis en service {hours} heures après la fin de la réparation.',
        'level_effects' => [
            'repair_speed' => 'Vitesse de réparation augmentée de {bonus} %',
            'capacity_increase' => 'Le nombre maximum de vaisseaux réparables augmente',
        ],
        'status' => [
            'no_dock' => 'Dock spatial requis pour réparer les champs d\'épaves',
            'level_too_low' => 'Dock spatial niveau 1 requis pour réparer les champs d\'épaves',
            'no_wreck_field' => 'Aucun champ d\'épaves disponible',
            'repairing' => 'Réparation du champ d\'épaves en cours',
            'ready_to_deploy' => 'Réparations terminées, vaisseaux prêts à être remis en service',
        ],
    ],
    'actions' => [
        'build' => 'Construire',
        'upgrade' => 'Développer au niveau {level}',
        'downgrade' => 'Réduire au niveau {level}',
        'demolish' => 'Démolir',
        'cancel' => 'Annuler',
    ],
    'requirements' => [
        'met' => 'Conditions remplies',
        'not_met' => 'Conditions non remplies',
        'research' => 'Recherche : {requirement}',
        'building' => 'Bâtiment : {requirement} niveau {level}',
    ],
    'cost' => [
        'metal' => 'Métal : {amount}',
        'crystal' => 'Cristal : {amount}',
        'deuterium' => 'Deutérium : {amount}',
        'energy' => 'Énergie : {amount}',
        'dark_matter' => 'Antimatière : {amount}',
        'total' => 'Coût total : {amount}',
    ],
    'construction_time' => 'Durée de construction : {time}',
    'upgrade_time' => 'Durée du développement : {time}',
];
