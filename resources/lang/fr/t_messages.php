<?php

// AI-TRANSLATED: verify against original OGame text
return [
    'welcome_message' => [
        'from' => 'OGameX',
        'subject' => 'Bienvenue sur OGameX !',
        'body' => 'Salutations, empereur :player !

Félicitations pour le début de votre illustre carrière. Je serai là pour vous guider dans vos premiers pas.

À gauche se trouve le menu qui vous permet de superviser et de gouverner votre empire galactique.

Vous connaissez déjà la vue d\'ensemble. Les pages Ressources et Installations vous permettent de construire des bâtiments pour agrandir votre empire. Commencez par une centrale électrique solaire afin d\'alimenter vos mines en énergie.

Développez ensuite votre mine de métal et votre mine de cristal pour produire des ressources vitales. Sinon, explorez par vous-même : vous vous sentirez vite chez vous, j\'en suis sûr.

Vous trouverez de l\'aide, des conseils et des tactiques ici :

Chat Discord : serveur Discord
Forum : forum OGameX
Assistance : support du jeu

Les annonces et les changements du jeu sont publiés uniquement sur les forums.


Vous voilà prêt pour l\'avenir. Bonne chance !

Ce message sera supprimé dans 7 jours.',
    ],
    'return_of_fleet_with_resources' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Retour d\'une flotte',
        'body' => 'Votre flotte revient de :from vers :to et livre sa cargaison :

Métal : :metal
Cristal : :crystal
Deutérium : :deuterium',
    ],
    'return_of_fleet' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Retour d\'une flotte',
        'body' => 'Votre flotte revient de :from vers :to.

La flotte ne transporte aucune ressource.',
    ],
    'fleet_deployment_with_resources' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Retour d\'une flotte',
        'body' => 'Une de vos flottes partie de :from a atteint :to et livre sa cargaison :

Métal : :metal
Cristal : :crystal
Deutérium : :deuterium',
    ],
    'fleet_deployment' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Retour d\'une flotte',
        'body' => 'Une de vos flottes partie de :from a atteint :to. La flotte ne transporte aucune ressource.',
    ],
    'transport_arrived' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Arrivée sur une planète',
        'body' => 'Votre flotte partie de :from atteint :to et livre sa cargaison :
Métal : :metal Cristal : :crystal Deutérium : :deuterium',
    ],
    'transport_received' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Flotte entrante',
        'body' => 'Une flotte venant de :from a atteint votre planète :to et livré sa cargaison :
Métal : :metal Cristal : :crystal Deutérium : :deuterium',
    ],
    'acs_defend_arrival_host' => [
        'from' => 'Surveillance spatiale',
        'subject' => 'La flotte stationne',
        'body' => 'Une flotte est arrivée à :to.',
    ],
    'acs_defend_arrival_sender' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'La flotte stationne',
        'body' => 'Une flotte est arrivée à :to.',
    ],
    'colony_established' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Rapport de colonisation',
        'body' => 'La flotte est arrivée aux coordonnées assignées :coordinates, y a trouvé une nouvelle planète et commence immédiatement à s\'y développer.',
    ],
    'colony_establish_fail_astrophysics' => [
        'from' => 'Colons',
        'subject' => 'Rapport de colonisation',
        'body' => 'La flotte est arrivée aux coordonnées assignées :coordinates et vérifie que la planète est viable pour la colonisation. Peu de temps après avoir commencé à développer la planète, les colons se rendent compte que leurs connaissances en astrophysique ne sont pas suffisantes pour achever la colonisation d\'une nouvelle planète.',
    ],
    'espionage_report' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Rapport d\'espionnage de :planet',
    ],
    'espionage_detected' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Rapport d\'espionnage de la planète :planet',
        'body' => 'Une flotte ennemie de la planète :planet (:attacker_name) a été aperçue à proximité de votre planète
:defender
Probabilité de contre-espionnage : :chance %',
    ],
    'battle_report' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Rapport de combat :planet',
    ],
    'fleet_lost_contact' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Le contact avec la flotte attaquante a été perdu. :coordinates',
        'body' => '(Cela signifie qu\'elle a été détruite dès le premier tour.)',
    ],
    'debris_field_harvest' => [
        'from' => 'Flotte',
        'subject' => 'Rapport d\'exploitation du CDR en :coordinates',
        'body' => 'Vos :ship_name (:ship_amount vaisseaux) ont une capacité de fret totale de :storage_capacity. À la destination :to flottent :metal unités de métal, :crystal de cristal et :deuterium de deutérium. Vous avez collecté :harvested_metal unités de métal, :harvested_crystal de cristal et :harvested_deuterium de deutérium.',
    ],
    'expedition_resources_captured' => ':resource_type :resource_amount ont été capturés.',
    'expedition_dark_matter_captured' => '(:dark_matter_amount antimatière)',
    'expedition_units_captured' => 'Les vaisseaux suivants font désormais partie de la flotte :',
    'expedition_unexplored_statement' => 'Journal de bord de l\'officier des transmissions : cette partie de l\'univers ne semble pas encore avoir été explorée.',
    'expedition_failed' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'En raison d\'une panne des ordinateurs centraux du vaisseau amiral, la mission d\'expédition a dû être interrompue. Malheureusement, à la suite d\'un dysfonctionnement informatique, la flotte rentre chez elle les mains vides.',
            '2' => 'Votre expédition a failli heurter un champ gravitationnel d’étoiles à neutrons et a eu besoin d’un certain temps pour se libérer. À cause de cela, une grande quantité de deutérium a été consommée et la flotte d\'expédition a dû revenir sans aucun résultat.',
            '3' => 'Pour une raison inconnue, le saut de l\'expédition a complètement échoué. Elle a failli atterrir au cœur d\'un soleil. Heureusement, elle est arrivée dans un système connu, mais le retour prendra plus de temps que prévu.',
            '4' => 'Une défaillance du réacteur du vaisseau amiral a failli détruire toute la flotte d\'expédition. Heureusement, les techniciens, plus que compétents, ont évité le pire. Les réparations ont pris du temps et l\'expédition revient sans avoir atteint son objectif.',
            '5' => 'Un être fait d\'énergie pure est monté à bord et a plongé tout l\'équipage dans une étrange transe, les yeux rivés sur les motifs hypnotiques des écrans. Quand la plupart ont enfin repris leurs esprits, il restait trop peu de deutérium et l\'expédition a dû être interrompue.',
            '6' => 'Le nouveau module de navigation a encore des bugs. Le saut a non seulement mené l\'expédition dans la mauvaise direction, mais a aussi consommé tout le deutérium. Heureusement, il l\'a rapprochée de la lune de la planète de départ. Un peu déçue, l\'expédition revient sans propulsion : le retour prendra plus de temps que prévu.',
            '7' => 'Votre expédition a découvert le vaste vide de l\'espace. Il n’y avait même pas un seul petit astéroïde, aucun rayonnement ou particule qui aurait pu rendre cette expédition intéressante.',
            '8' => 'Eh bien, nous savons maintenant que ces anomalies rouges de classe 5 ont non seulement des effets chaotiques sur les systèmes de navigation du vaisseau, mais génèrent également des hallucinations massives chez l\'équipage. L\'expédition n\'a rien rapporté.',
            '9' => 'Votre expédition a pris de superbes photos d\'une super nova. Rien de nouveau n\'a pu être obtenu de l\'expédition, mais au moins il y a de bonnes chances de remporter le concours "Meilleure image de l\'univers" dans le numéro du mois prochain du magazine OGame.',
            '10' => 'Votre flotte d\'expédition a suivi des signaux étranges pendant un certain temps. À la fin, ils ont remarqué que ces signaux étaient envoyés par une vieille sonde envoyée il y a des générations pour saluer les espèces étrangères. La sonde a été sauvée et certains musées de votre planète ont déjà manifesté leur intérêt.',
            '11' => 'Malgré des premiers scans très prometteurs de ce secteur, nous sommes malheureusement revenus bredouille.',
            '12' => 'Hormis quelques petits animaux de compagnie pittoresques venus d’une planète marécageuse inconnue, cette expédition ne rapporte rien d’excitant du voyage.',
            '13' => 'Le vaisseau amiral de l\'expédition est entré en collision avec un vaisseau étranger lorsqu\'il a rejoint la flotte sans aucun avertissement. Le vaisseau étranger a explosé et les dégâts causés au vaisseau amiral ont été importants. L\'expédition ne pouvant continuer dans ces conditions, la flotte commencera donc à repartir une fois les réparations nécessaires effectuées.',
            '14' => 'Notre équipe d’expédition est tombée sur une étrange colonie abandonnée depuis des lustres. Après l\'atterrissage, notre équipage a commencé à souffrir d\'une forte fièvre causée par un virus extraterrestre. On a appris que ce virus avait anéanti toute la civilisation de la planète. Notre équipe d\'expédition rentre chez elle pour soigner les membres de l\'équipage malades. Malheureusement, nous avons dû abandonner la mission et nous rentrons les mains vides.',
            '15' => 'Un étrange virus informatique a attaqué le système de navigation peu après la sortie de notre système. La flotte d\'expédition a tourné en rond. Inutile de dire que l\'expédition n\'a pas été un succès.',
        ],
    ],
    'expedition_gain_resources' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Sur un planétoïde isolé, nous avons trouvé des champs de ressources facilement accessibles et en avons récolté avec succès.',
            '2' => 'Votre expédition a découvert un petit astéroïde à partir duquel certaines ressources pourraient être récoltées.',
            '3' => 'Votre expédition a découvert un ancien convoi de cargos entièrement chargé mais désert. Certaines ressources pourraient être sauvées.',
            '4' => 'Votre flotte d\'expédition rapporte la découverte d\'une épave de vaisseau extraterrestre géant. Ils n\'ont pas pu apprendre de leurs technologies, mais ils ont pu diviser le vaisseau en ses principaux composants et en tirer des ressources utiles.',
            '5' => 'Sur une petite lune dotée de sa propre atmosphère, votre expédition a découvert un énorme réservoir de ressources brutes. L’équipe au sol tente de soulever et de charger ce trésor naturel.',
            '6' => 'Les ceintures minérales autour d’une planète inconnue contenaient d’innombrables ressources. Les vaisseaux d\'expédition reviennent et leurs réserves sont pleines !',
            7 => 'Votre expédition est tombée sur des épaves de vaisseaux issues d\'une ancienne bataille. Certains composants ont pu être récupérés et recyclés.',
            8 => 'Nous avons croisé un petit convoi de vaisseaux civils qui avait un besoin urgent de nourriture et de médicaments. En échange, nous avons reçu une bonne quantité de ressources utiles.',
            9 => 'L\'expédition a trouvé un planétoïde radioactif à l\'atmosphère extrêmement toxique. Plusieurs analyses ont montré qu\'il regorge de ressources. À l\'aide de drones automatiques, nous avons tenté d\'en extraire le plus possible.',
        ],
    ],
    'expedition_gain_dark_matter' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'L\'expédition a suivi des signaux étranges vers un astéroïde. Dans le noyau de l\'astéroïde, une petite quantité d\'antimatière a été trouvée. L\'astéroïde a été pris et les explorateurs tentent d\'en extraire l\'antimatière.',
            '2' => 'L\'expédition a pu capturer et stocker de l\'antimatière.',
            '3' => 'Nous avons rencontré un étrange extraterrestre à bord d\'un petit vaisseau. Il nous a offert une mallette d\'antimatière en échange de quelques calculs mathématiques simples.',
            '4' => 'Nous avons trouvé les restes d\'un vaisseau extraterrestre. Nous avons trouvé un petit conteneur contenant de l\'antimatière sur une étagère dans la soute !',
            '5' => 'Notre expédition a établi un premier contact avec une race singulière. Une créature d\'énergie pure, qui s\'est présentée sous le nom de Legorian, a traversé les vaisseaux puis décidé d\'aider notre espèce sous-développée : une caisse d\'antimatière s\'est matérialisée sur la passerelle !',
            '6' => 'Notre expédition a pris possession d\'un vaisseau fantôme qui transportait une petite quantité d\'antimatière. Nous n\'avons trouvé aucune indication sur ce qui est arrivé à l\'équipage d\'origine du vaisseau, mais nos techniciens ont réussi à sauver l\'antimatière.',
            '7' => 'Notre expédition a accompli une expérience unique. Ils ont pu récolter l\'antimatière d\'une étoile mourante.',
            '8' => 'Notre expédition a trouvé une station spatiale rouillée qui dérivait depuis longtemps. La station elle-même était inutilisable, mais il restait un peu d\'antimatière dans son réacteur. Nos techniciens essaient d\'en récupérer le plus possible.',
            9 => 'Notre expédition signale un phénomène spectaculaire : de l\'antimatière s\'accumule dans les réserves d\'énergie des boucliers des vaisseaux. Nos techniciens tentent d\'en stocker le plus possible tant que le phénomène dure.',
            10 => 'Une déformation spontanée de l\'hyperespace a permis à votre expédition de récolter une grande quantité d\'antimatière !',
        ],
    ],
    'expedition_gain_ships' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Notre expédition a découvert une planète qui a été presque détruite au cours d\'une certaine chaîne de guerres. Différents vaisseaux flottent en orbite. Les techniciens tentent d\'en réparer certains. Peut-être obtiendrons-nous également des informations sur ce qui s’est passé ici.',
            '2' => 'Nous avons trouvé une station de pirates abandonnée. De vieux vaisseaux traînent encore dans le hangar. Nos techniciens vérifient si certains sont encore utilisables.',
            '3' => 'Votre expédition est tombée sur le chantier spatial d\'une colonie abandonnée depuis une éternité. Dans le hangar se trouvent des vaisseaux récupérables. Les techniciens tentent d\'en faire revoler quelques-uns.',
            '4' => 'Nous sommes tombés sur les restes d\'une précédente expédition ! Nos techniciens vont essayer de remettre certains vaisseaux en état de marche.',
            '5' => 'Notre expédition est tombée sur un ancien chantier spatial automatique. Certains vaisseaux y sont encore en production et nos techniciens tentent de réactiver ses générateurs.',
            '6' => 'Nous avons trouvé les restes d\'une armada. Les techniciens se sont directement rendus sur les vaisseaux presque intacts pour tenter de les remettre en marche.',
            '7' => 'Nous avons trouvé la planète d\'une civilisation disparue. Nous pouvons voir une station spatiale géante intacte, en orbite. Certains de vos techniciens et pilotes sont allés à la surface à la recherche de vaisseaux encore utilisables.',
            8 => 'Nous avons trouvé un immense cimetière de vaisseaux. Des techniciens de la flotte d\'expédition ont réussi à en remettre quelques-uns en état de marche.',
        ],
    ],
    'expedition_gain_item' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Une flotte en fuite a laissé un objet derrière elle, afin de nous distraire et de faciliter sa fuite.',
        ],
    ],
    'expedition_failed_and_speedup' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Votre expédition ne signale aucune anomalie dans le secteur exploré. Mais la flotte a été portée par un vent solaire sur le chemin du retour, et rentre un peu plus tôt que prévu.',
            '2' => 'Le nouveau et audacieux commandant a réussi à traverser un trou de ver instable pour raccourcir le vol de retour ! Cependant, l’expédition elle-même n’a rien apporté de nouveau.',
            '3' => 'Un couplage inattendu dans les bobines d\'énergie des moteurs a accéléré le retour de l\'expédition, elle rentre chez elle plus tôt que prévu. Les premiers rapports indiquent qu’il n’y a rien de passionnant à expliquer.',
        ],
    ],
    'expedition_failed_and_delay' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Votre expédition a traversé un secteur balayé par des tempêtes de particules. Les réserves d\'énergie ont été surchargées et la plupart des systèmes principaux sont tombés en panne. Vos mécaniciens ont évité le pire, mais l\'expédition rentrera avec beaucoup de retard.',
            '2' => 'Votre navigateur a commis une grave erreur dans ses calculs qui a entraîné un mauvais calcul du saut des expéditions. Non seulement la flotte a complètement raté son objectif, mais le retour prendra beaucoup plus de temps que prévu initialement.',
            '3' => 'Le vent solaire d\'une géante rouge a ruiné le saut de l\'expédition et il faudra pas mal de temps pour calculer le saut retour. Il n’y avait rien d’autre que le vide de l’espace entre les étoiles dans ce secteur. La flotte reviendra plus tard que prévu.',
        ],
    ],
    'expedition_battle' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Des barbares primitifs nous attaquent avec des engins qui ne méritent même pas le nom de vaisseaux. Si leurs tirs deviennent sérieux, nous serons obligés de riposter.',
            '2' => 'Nous avons dû combattre des pirates, heureusement peu nombreux.',
            '3' => 'Nous avons capté des transmissions radio de pirates ivres. On dirait que nous serons bientôt attaqués.',
            '4' => 'Notre expédition a été attaquée par un petit groupe de vaisseaux inconnus !',
            '5' => 'Des pirates de l\'espace vraiment désespérés ont tenté de capturer notre flotte d\'expédition.',
            '6' => 'Des vaisseaux d\'apparence exotique ont attaqué la flotte d\'expédition sans avertissement !',
            '7' => 'Votre flotte d\'expédition a eu un premier contact hostile avec une espèce inconnue.',
        ],
    ],
    'expedition_battle_pirates' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Des barbares primitifs nous attaquent avec des engins qui ne méritent même pas le nom de vaisseaux. Si leurs tirs deviennent sérieux, nous serons obligés de riposter.',
            '2' => 'Nous avons dû combattre des pirates, heureusement peu nombreux.',
            '3' => 'Nous avons capté des transmissions radio de pirates ivres. On dirait que nous serons bientôt attaqués.',
            '4' => 'Notre expédition a été attaquée par un petit groupe de pirates de l\'espace !',
            '5' => 'Des pirates de l\'espace vraiment désespérés ont tenté de capturer notre flotte d\'expédition.',
            '6' => 'Les pirates ont tendu une embuscade à la flotte d\'expédition sans avertissement !',
            '7' => 'Une flotte hétéroclite de pirates de l\'espace nous a interceptés et a exigé un tribut.',
        ],
    ],
    'expedition_battle_aliens' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Nous avons capté d\'étranges signaux provenant de vaisseaux inconnus. Ils se sont révélés hostiles !',
            '2' => 'Une patrouille extraterrestre a détecté notre flotte d\'expédition et a immédiatement attaqué !',
            '3' => 'Votre flotte d\'expédition a eu un premier contact hostile avec une espèce inconnue.',
            '4' => 'Des vaisseaux d\'apparence exotique ont attaqué la flotte d\'expédition sans avertissement !',
            '5' => 'Une flotte de vaisseaux de guerre extraterrestres a émergé de l\'hyperespace et nous a attaqué !',
            '6' => 'Nous avons rencontré une espèce extraterrestre technologiquement avancée qui n’était pas pacifique.',
            '7' => 'Nos capteurs ont détecté des signatures énergétiques inconnues avant l\'attaque des vaisseaux extraterrestres !',
        ],
    ],
    'expedition_loss_of_fleet' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'La fusion du noyau du vaisseau de tête entraîne une réaction en chaîne qui détruit toute la flotte d\'expédition dans une explosion spectaculaire.',
        ],
    ],
    'expedition_merchant_found' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Résultat de l\'expédition',
        'body' => [
            '1' => 'Votre flotte d\'expédition a pris contact avec une race extraterrestre amicale. Ils ont annoncé qu\'ils enverraient un représentant avec des marchandises à échanger sur vos mondes.',
            '2' => 'Un mystérieux vaisseau marchand s\'est approché de votre expédition. Le marchand a proposé de visiter vos planètes et de fournir des services commerciaux spéciaux.',
            '3' => 'L\'expédition a croisé un convoi marchand intergalactique. L\'un des marchands a accepté de se rendre sur votre planète mère pour vous proposer des échanges.',
        ],
    ],
    'buddy_request_received' => [
        'from' => 'Amis',
        'subject' => 'Demande d\'ami',
        'body' => 'Vous avez reçu une nouvelle demande d\'ami de :sender_name.<span style="display:none;">:buddy_request_id</span>',
    ],
    'buddy_request_accepted' => [
        'from' => 'Amis',
        'subject' => 'Demande de ami acceptée',
        'body' => 'Le joueur :accepter_name vous a ajouté à sa liste d\'amis.',
    ],
    'buddy_removed' => [
        'from' => 'Amis',
        'subject' => 'Vous avez été supprimé d\'une liste d\'amis',
        'body' => 'Le joueur :remover_name vous a supprimé de sa liste d\'amis.',
    ],
    'missile_attack_report' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Attaque de missile sur :target_coords',
        'body' => 'Vos missiles interplanétaires de :origin_planet_name :origin_planet_coords (ID : :origin_planet_id) ont atteint leur cible à :target_planet_name :target_coords (ID : :target_planet_id, Type : :target_type).

Missiles lancés : :missiles_sent
Missiles interceptés : :missiles_intercepted
Missiles touchés : :missiles_hit

Défenses détruites : :defenses_destroyed',
    ],
    'missile_defense_report' => [
        'from' => 'Commandement de la défense',
        'subject' => 'Attaque de missile sur :planet_coords',
        'body' => 'Votre planète :planet_name à :planet_coords (ID : :planet_id) a été attaquée par des missiles interplanétaires de :attacker_name !

Missiles entrants : :missiles_incoming
Missiles interceptés : :missiles_intercepted
Missiles touchés : :missiles_hit

Défenses détruites : :defenses_destroyed',
    ],
    'alliance_broadcast' => [
        'from' => ':sender_name',
        'subject' => '[:alliance_tag] Message collectif de :sender_name',
        'body' => ':message',
    ],
    'alliance_application_received' => [
        'from' => 'Direction de l\'alliance',
        'subject' => 'Nouvelle candidature',
        'body' => 'Le joueur :applicant_name a postulé pour rejoindre votre alliance.

Message de candidature :
:application_message',
    ],
    'planet_relocation_success' => [
        'from' => 'Gérer les colonies',
        'subject' => ':planet_name a été déplacée avec succès',
        'body' => 'La planète :planet_name a été déplacée des coordonnées [coordinates]:old_coordinates[/coordinates] vers [coordinates]:new_coordinates[/coordinates].',
    ],
    'fleet_union_invite' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Invitation à une attaque groupée',
        'body' => ':sender_name vous invite à la mission :union_name contre :target_player en [:target_coords]. Arrivée prévue de la flotte : :arrival_time.

ATTENTION : l\'heure d\'arrivée peut changer si d\'autres flottes se joignent à l\'attaque. Chaque nouvelle flotte peut allonger ce délai de 30 % au maximum, sinon elle n\'est pas autorisée à participer.

REMARQUE : le rapport entre la force totale des participants et celle des défenseurs détermine si le combat est honorable ou non.',
    ],
    'Shipyard is being upgraded.' => 'Le chantier spatial est en cours de développement.',
    'Nanite Factory is being upgraded.' => 'L\'usine de nanites est en cours de développement.',
    'moon_destruction_success' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'La Lune :moon_name [:moon_coords] a été détruite !',
        'body' => 'Avec une probabilité de destruction de :destruction_chance et une probabilité de perte de étoile de la mort de :loss_chance, votre flotte a réussi à détruire la lune :moon_name à :moon_coords.',
    ],
    'moon_destruction_failure' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'La destruction de la lune à :moon_coords a échoué',
        'body' => 'Avec une probabilité de destruction de :destruction_chance et une probabilité de perte de étoile de la mort de :loss_chance, votre flotte n\'a pas réussi à détruire la lune :moon_name à :moon_coords. La flotte revient.',
    ],
    'moon_destruction_catastrophic' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'Perte catastrophique lors de la destruction de la lune à :moon_coords',
        'body' => 'Avec une probabilité de destruction de :destruction_chance et une probabilité de perte de étoile de la mort de :loss_chance, votre flotte n\'a pas réussi à détruire la lune :moon_name à :moon_coords. De plus, toutes les étoiles de la mort ont été perdues dans la tentative. Il n\'y a aucune épave.',
    ],
    'moon_destruction_mission_failed' => [
        'from' => 'Commandement de la flotte',
        'subject' => 'La mission de destruction de la Lune a échoué à :coordinates',
        'body' => 'Votre flotte est arrivée à :coordinates mais aucune lune n\'a été trouvée à l\'emplacement cible. La flotte revient.',
    ],
    'moon_destruction_repelled' => [
        'from' => 'Surveillance spatiale',
        'subject' => 'Tentative de destruction sur la lune :moon_name [:moon_coords] repoussée',
        'body' => ':attacker_name a attaqué votre lune :moon_name à :moon_coords avec une probabilité de destruction de :destruction_chance et une probabilité de perte de étoile de la mort de :loss_chance. Votre lune a survécu à l\'attaque !',
    ],
    'moon_destroyed' => [
        'from' => 'Surveillance spatiale',
        'subject' => 'La Lune :moon_name [:moon_coords] a été détruite !',
        'body' => 'Votre lune :moon_name à :moon_coords a été détruite par une flotte étoile de la mort appartenant à :attacker_name !',
    ],
    'wreck_field_repair_completed' => [
        'from' => 'Message système',
        'subject' => 'Réparation terminée',
        'body' => 'Votre ordre de réparation sur la planète :planet est terminé.
:ship_count vaisseaux ont été remis en service.',
    ],
];
