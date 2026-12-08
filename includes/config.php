<?php

declare(strict_types=1);

/**
 * Company data for Rijekaprojekt Energetika that is the same in every language: names,
 * address, numbers and registry data. Pages read it through site_config(). All text that
 * changes with the language is in lang/tekstovi.json and is read through t().
 */
return [
    'name' => 'Rijekaprojekt Energetika',
    'legal_name' => 'RIJEKAPROJEKT - ENERGETIKA d.o.o.',
    'address' => 'Moše Albaharija 10a',
    'city' => '51000 Rijeka',
    'map_lat' => 45.331599,
    'map_lon' => 14.436386,
    'phone' => '051 344 262',
    'phone_href' => '+38551344262',
    'fax' => '051 344 009',
    'email' => 'info@rijekaprojekt-energetika.hr',
    'mbs' => '040051010',
    'oib' => '96541170357',
    'iban' => 'HR2324020061100393901',
    // Contact people on the Kontakt page.
    'team' => [
        ['name' => 'Luka Raspor', 'degree' => 'mag. ing. mech.', 'mobile' => '091 563 5588', 'mobile_href' => '+385915635588', 'email' => 'luka@rijekaprojekt-energetika.hr'],
        ['name' => 'Olgica Vuković', 'degree' => 'dipl. ing. stroj.', 'mobile' => '091 344 2623', 'mobile_href' => '+385913442623', 'email' => 'olgica@rijekaprojekt-energetika.hr'],
        ['name' => 'Maik Tolić', 'degree' => 'mag. ing. mech.', 'mobile' => '091 344 2629', 'mobile_href' => '+385913442629', 'email' => 'maik@rijekaprojekt-energetika.hr'],
        ['name' => 'Matija Pandur', 'degree' => 'mag. ing. mech.', 'mobile' => '099 344 3448', 'mobile_href' => '+385993443448', 'email' => 'matija@rijekaprojekt-energetika.hr'],
        ['name' => 'Patrik Kozlovič', 'degree' => 'mag. ing. mech.', 'mobile' => '099 344 2640', 'mobile_href' => '+385993442640', 'email' => 'patrik@rijekaprojekt-energetika.hr'],
    ],
    // Page menu; the labels are in lang/tekstovi.json under "nav".
    'nav' => [
        ['page' => 'home', 'href' => 'index.php'],
        ['page' => 'about', 'href' => 'o-nama.php'],
        ['page' => 'services', 'href' => 'djelatnosti.php'],
        ['page' => 'contact', 'href' => 'kontakt.php'],
    ],
    // Services in display order; their titles and text are in lang/tekstovi.json under
    // "services", keyed by slug.
    'services' => [
        ['slug' => 'strojarski-projekt', 'image' => 'assets/images/services/strojarski-projekt.jpg'],
        ['slug' => 'fizika-zgrade', 'image' => 'assets/images/services/fizika-zgrade.jpg'],
        ['slug' => 'energetsko-certificiranje', 'image' => 'assets/images/services/energetsko-certificiranje.jpg'],
        ['slug' => 'blower-door-ispitivanje', 'image' => 'assets/images/services/blower-door.jpg'],
        // nadzor.jpg stays in the folder: the "70 godina" badge on the home page uses it.
        ['slug' => 'nadzor', 'image' => 'assets/images/services/nadzor-instalacija.jpg'],
        ['slug' => 'dimnjaci', 'image' => 'assets/images/services/dimnjaci.jpg'],
    ],
];
