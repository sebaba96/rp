<?php

declare(strict_types=1);

/**
 * Site-wide content for Rijekaprojekt Energetika.
 * Pages read this through site_config() so names, copy, and registry data stay in one place.
 */
return [
    'name' => 'Rijekaprojekt Energetika',
    'legal_name' => 'RIJEKAPROJEKT - ENERGETIKA d.o.o.',
    'legal_note' => 'za projektiranje, nadzor i izvođenje',
    'address' => 'Moše Albaharija 10a',
    'city' => '51000 Rijeka',
    'map_lat' => 45.331599,
    'map_lon' => 14.436386,
    'phone' => '051 344 262',
    'phone_href' => '+38551344262',
    'fax' => '051 344 009',
    'email' => 'info@rijekaprojekt-energetika.hr',
    'hours' => 'Radnim danom 8–16 h',
    'mbs' => '040051010',
    'oib' => '96541170357',
    'iban' => 'HR2324020061100393901',
    // Contact people on the Kontakt page.
    'team' => [
        ['name' => 'Luka Raspor', 'degree' => 'mag. ing. mech.', 'mobile' => '091 563 5588', 'mobile_href' => '+385915635588', 'email' => 'luka@rijekaprojekt-energetika.hr'],
        ['name' => 'Maik Tolić', 'degree' => 'mag. ing. mech.', 'mobile' => '091 344 2629', 'mobile_href' => '+385913442629', 'email' => 'maik@rijekaprojekt-energetika.hr'],
        ['name' => 'Matija Pandur', 'degree' => 'mag. ing. mech.', 'mobile' => '099 344 3448', 'mobile_href' => '+385993443448', 'email' => 'matija@rijekaprojekt-energetika.hr'],
        ['name' => 'Patrik Kozlovič', 'degree' => 'mag. ing. mech.', 'mobile' => '099 344 2640', 'mobile_href' => '+385993442640', 'email' => 'patrik@rijekaprojekt-energetika.hr'],
        ['name' => 'Olgica Vuković', 'degree' => 'dipl. ing. stroj.', 'mobile' => '091 344 2623', 'mobile_href' => '+385913442623', 'email' => 'olgica@rijekaprojekt-energetika.hr'],
    ],
    'hero' => [
        'title_lead' => 'Tradicija i',
        'title_mark' => 'Inovacija',
        'text' => 'S tradicijom duljom od 70 godina, specijalizirani smo za strojarske projekte, projektiranje toplinske zaštite zgrada, zaštite od buke i prostorne akustike, energetske certifikate, blower door ispitivanja i nadzor nad izvođenjem strojarskih instalacija. Naša tradicija i iskustvo garantiraju kvalitetu, uštedu energije i zaštitu okoliša.',
    ],
    'nav' => [
        ['page' => 'home', 'href' => 'index.php', 'label' => 'Početna'],
        ['page' => 'about', 'href' => 'o-nama.php', 'label' => 'O nama'],
        ['page' => 'services', 'href' => 'djelatnosti.php', 'label' => 'Djelatnosti'],
        ['page' => 'contact', 'href' => 'kontakt.php', 'label' => 'Kontakt'],
    ],
    'services' => [
        [
            'slug' => 'strojarski-projekt',
            'title' => 'Strojarski projekt',
            'image' => 'assets/images/services/strojarski-projekt.jpg',
            'image_alt' => 'Ispisane sheme strojarskih instalacija podnog grijanja na stolu, uz trobridno ravnalo, kemijsku olovku i olovku',
            'lead' => 'Pružamo cjelovite usluge projektiranja i stručnog nadzora u području instalacija grijanja, hlađenja, ventilacije i klimatizacije, osiguravajući pouzdana, učinkovita i kvalitetno projektirana rješenja za svaki objekt.',
            'paragraphs' => [
                'Bavimo se projektiranjem strojarskih instalacija, s naglaskom na izradu glavnih i izvedbenih projekata usklađenih s važećim tehničkim propisima, standardima i normama struke.',
                'Naši projekti osiguravaju optimalnu funkcionalnost, energetsku učinkovitost i pouzdanost sustava, uz precizno planiranje i tehničku kvalitetu svakog rješenja.',
            ],
        ],
        [
            'slug' => 'fizika-zgrade',
            'title' => 'Fizika zgrade',
            'image' => 'assets/images/services/fizika-zgrade.jpg',
            'image_alt' => 'Zvučna barijera od perforiranih metalnih panela na čeličnoj konstrukciji oko strojarske opreme na krovu',
            'lead' => '',
            'paragraphs' => [],
            'sections' => [
                [
                    'title' => 'Projektiranje toplinske zaštite',
                    'text' => 'Projektiramo toplinsku zaštitu zgrada kako bi se smanjili gubici energije, troškovi grijanja i hlađenja te osigurala stabilna unutarnja temperatura tijekom cijele godine.',
                ],
                [
                    'title' => 'Projektiranje zaštite od buke i prostorne akustike',
                    'text' => 'Projektiramo rješenja koja smanjuju prodor buke izvana i između prostorija, čime se povećava privatnost i osigurava mirniji i ugodniji boravak. Prostornom akustikom osiguravamo dobru razumljivost govora i ugodan zvuk u prostorijama.',
                ],
                [
                    'title' => 'Kombinirano projektiranje toplinske zaštite, zaštite od buke i prostorne akustike',
                    'text' => 'Kombiniranim pristupom toplinskoj zaštiti, zaštiti od buke i prostornoj akustici osiguravamo energetsku učinkovitost, akustičku udobnost i usklađenost sa zakonskim propisima.',
                ],
            ],
        ],
        [
            'slug' => 'energetsko-certificiranje',
            'title' => 'Energetsko certificiranje',
            'image' => 'assets/images/services/energetsko-certificiranje.jpg',
            'image_alt' => 'Energetski certifikati zgrada, tlocrt i presjeci kuće te elaborat s proračunom toplinskih gubitaka na stolu, uz rokovnik, ravnalo i olovku',
            'lead' => 'Pružamo stručne usluge energetskog certificiranja i energetskih pregleda zgrada s jednostavnim i složenim tehničkim sustavom, analizu potrošnje energenata, savjetovanja o poboljšanju energetske učinkovitosti zgrada te pripremu i izdavanje zakonski propisane dokumentacije.',
            'paragraphs' => [],
        ],
        [
            'slug' => 'blower-door-ispitivanje',
            'title' => 'Blower door ispitivanje',
            'image' => 'assets/images/services/blower-door.jpg',
            'image_alt' => 'Ventilator za ispitivanje zrakopropusnosti ugrađen u vrata kuće',
            'lead' => 'Blower door test je precizna dijagnostička metoda kojom mjerimo zrakopropusnost zgrada. Omogućuje otkrivanje svih mjesta kroz koja zrak može neplanirano ulaziti ili izlaziti iz prostora — spojeva zidova, vrata i prozora, prodora instalacija i pukotina.',
            'paragraphs' => [
                'Ispitivanjem se provjerava kvaliteta brtvljenja zgrade, a zadovoljavanjem propisanih standarda utječe se na povećanje energetske učinkovitosti, smanjenje troškova grijanja i hlađenja te poboljšanje udobnosti unutarnjeg prostora.',
            ],
        ],
        [
            'slug' => 'nadzor',
            'title' => 'Nadzor',
            // nadzor.jpg stays in the folder: the "70 godina" badge on the home page uses it.
            'image' => 'assets/images/services/nadzor-instalacija.jpg',
            'image_alt' => 'Strojarnica s izoliranim cijevima, razdjelnicima, zapornim ventilima i crpkom',
            'lead' => 'Nudimo profesionalne usluge stručnog nadzora nad izvođenjem strojarskih instalacija, s naglaskom na usklađenost izvedenih radova s glavnim i izvedbenim projektima i trenutno važećim tehničkim propisima. Kroz sustavan nadzor osiguravamo kvalitetu, funkcionalnost i pouzdanost sustava, uz pravovremeno otkrivanje i otklanjanje mogućih nepravilnosti tijekom izvođenja radova. Specijalizirani smo za planiranje, praćenje i kontrolu radova kako bismo osigurali vrhunsku kvalitetu, sigurnost i energetsku učinkovitost svakog projekta.',
            'paragraphs' => [],
        ],
        [
            'slug' => 'dimnjaci',
            'title' => 'Dimnjaci',
            'image' => 'assets/images/services/dimnjaci.jpg',
            'image_alt' => 'Pogled odozdo na nehrđajuće dimnjake i ventilacijski kanal uz zid zgrade, pored penjalica sa zaštitnom košarom',
            'lead' => 'Izračun uzgona dimnjaka omogućuje pravilno dimenzioniranje i planiranje dimnjaka kako bi se osigurao učinkovit izlaz dimnih plinova, čime se jamči optimalan rad i sprječava povrat dima u prostorije. Osim projektiranja novih, važna je i provjera postojećih dimnjaka radi sigurnosti, ispravnog rada sustava grijanja i zaštite zdravlja korisnika.',
            'paragraphs' => [],
        ],
    ],
];
