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
    // Contact people on the Kontakt page. PRIMJER: placeholder names, numbers and addresses
    // until the real ones are entered.
    'team' => [
        ['name' => 'Ivan Horvat', 'degree' => 'mag. ing. mech.', 'mobile' => '091 000 0001', 'mobile_href' => '+385910000001', 'email' => 'ivan.horvat@rijekaprojekt-energetika.hr'],
        ['name' => 'Marko Kovačević', 'degree' => 'mag. ing. mech.', 'mobile' => '091 000 0002', 'mobile_href' => '+385910000002', 'email' => 'marko.kovacevic@rijekaprojekt-energetika.hr'],
        ['name' => 'Ana Babić', 'degree' => 'mag. ing. mech.', 'mobile' => '091 000 0003', 'mobile_href' => '+385910000003', 'email' => 'ana.babic@rijekaprojekt-energetika.hr'],
        ['name' => 'Petra Marić', 'degree' => 'mag. ing. mech.', 'mobile' => '091 000 0004', 'mobile_href' => '+385910000004', 'email' => 'petra.maric@rijekaprojekt-energetika.hr'],
        ['name' => 'Luka Novak', 'degree' => 'mag. ing. mech.', 'mobile' => '091 000 0005', 'mobile_href' => '+385910000005', 'email' => 'luka.novak@rijekaprojekt-energetika.hr'],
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
            'image_alt' => 'Kotlovnica s bojlerima, bakrenim cijevima, crpkama i razvodnim ormarom',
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
            'image_alt' => 'Presjek suvremenog pročelja s toplinskom izolacijom i tihim unutarnjim prostorom',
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
            'image_alt' => 'Pročelje stambene zgrade u termovizijskim bojama koje pokazuju gubitak topline',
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
            'image' => 'assets/images/services/nadzor.jpg',
            'image_alt' => 'Nadzor ugradnje ventilacijskih kanala i cijevi na gradilištu',
            'lead' => 'Nudimo profesionalne usluge stručnog nadzora nad izvođenjem strojarskih instalacija,s naglaskom na usklađenost izvedenih radova s glavnim i izvedbenim projektima i trenutno važećim tehničkim propisima. Kroz sustavan nadzor osiguravamo kvalitetu, funkcionalnost i pouzdanost sustava, uz pravovremeno otkrivanje i otklanjanje mogućih nepravilnosti tijekom izvođenja radova. Specijalizirani smo za planiranje, praćenje i kontrolu radova kako bismo osigurali vrhunsku kvalitetu, sigurnost i energetsku učinkovitost svakog projekta.',
            'paragraphs' => [],
        ],
        [
            'slug' => 'dimnjaci',
            'title' => 'Dimnjaci',
            'image' => 'assets/images/services/dimnjaci.jpg',
            'image_alt' => 'Nehrđajući dimnjaci na krovu zidane kotlovnice',
            'lead' => 'Izračun uzgona dimnjaka omogućuje pravilno dimenzioniranje i planiranje dimnjaka kako bi se osigurao učinkovit izlaz dimnih plinova, čime se jamči optimalan rad i sprječava povrat dima u prostorije. Osim projektiranja novih, važna je i provjera postojećih dimnjaka radi sigurnosti, ispravnog rada sustava grijanja i zaštite zdravlja korisnika.',
            'paragraphs' => [],
        ],
    ],
];
