<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$legalName = (string) site_config('legal_name');
$address = (string) site_config('address') . ', ' . (string) site_config('city');
$email = (string) site_config('email');
$phone = (string) site_config('phone');
$phoneHref = (string) site_config('phone_href');
$oib = (string) site_config('oib');

render_header(
    'Izjava o privatnosti',
    'Kako ' . $legalName . ' obrađuje osobne podatke posjetitelja web stranice i pošiljatelja upita.',
    'privacy'
);
?>
<main id="sadrzaj" class="page-main">
    <header class="page-intro">
        <p class="eyebrow">Izjava o privatnosti</p>
        <h1>Zaštita osobnih podataka</h1>
    </header>

    <div class="policy">
        <p class="policy-date">Vrijedi od 1. prosinca 2026.</p>

        <p>Ovom izjavom obavještavamo posjetitelje web stranice i osobe koje nam se obrate upitom o tome koje osobne podatke prikupljamo, u koju svrhu, koliko ih dugo čuvamo i koja prava imate, u skladu s Općom uredbom o zaštiti podataka (Uredba (EU) 2016/679, „GDPR”) i Zakonom o provedbi Opće uredbe o zaštiti podataka.</p>

        <h2>Voditelj obrade</h2>
        <p>
            <?= e($legalName) ?><br>
            <?= e($address) ?><br>
            OIB: <?= e($oib) ?><br>
            Telefon: <a href="tel:<?= e($phoneHref) ?>"><?= e($phone) ?></a><br>
            E-pošta: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
        </p>
        <p>Za sva pitanja o obradi osobnih podataka i za ostvarivanje svojih prava možete nam se obratiti na navedenu adresu e-pošte ili poštom na adresu sjedišta.</p>

        <h2>Kontaktni obrazac i upiti e-poštom</h2>
        <p>Kada nam pošaljete upit putem obrasca na stranici Kontakt, e-poštom ili telefonom, obrađujemo podatke koje nam sami date: ime i prezime ili naziv tvrtke, adresu e-pošte, broj telefona (nije obavezan) i sadržaj poruke, uz datum i vrijeme slanja.</p>
        <p>Te podatke koristimo isključivo kako bismo odgovorili na vaš upit i, ako to zatražite, pripremili ponudu. Pravna osnova je poduzimanje radnji na vaš zahtjev prije sklapanja ugovora (članak 6. stavak 1. točka (b) GDPR-a) te naš legitimni interes da odgovorimo na zaprimljene upite (članak 6. stavak 1. točka (f) GDPR-a).</p>
        <p>Podatke iz upita čuvamo onoliko dugo koliko je potrebno da se upit riješi, a najdulje dvije godine od posljednjeg kontakta. Ako iz upita nastane ugovorni odnos, podaci se čuvaju u rokovima propisanima za poslovnu dokumentaciju.</p>

        <h2>Posjet web stranici</h2>
        <p>Pri svakom posjetu poslužitelj na kojem se stranica nalazi automatski bilježi tehničke podatke koje šalje vaš preglednik: IP adresu, datum i vrijeme pristupa, otvorenu stranicu, vrstu preglednika i operacijskog sustava. Ti podaci služe za siguran i ispravan rad stranice i ne koristimo ih za utvrđivanje vašeg identiteta.</p>
        <p>Stranica ne koristi kolačiće za analitiku, oglašavanje ni praćenje posjetitelja. Pri slanju kontaktnog obrasca koristi se jedan tehnički nužan kolačić sesije koji štiti obrazac od zlouporabe i briše se zatvaranjem preglednika.</p>

        <h2>Vanjski sadržaji</h2>
        <p>Neki dijelovi stranice učitavaju se s poslužitelja trećih strana. Pritom vaš preglednik tim poslužiteljima izravno šalje svoju IP adresu i tehničke podatke, jer bez toga sadržaj ne može biti prikazan.</p>
        <ul>
            <li><strong>Karta na stranici Kontakt</strong> učitava se s poslužitelja OpenStreetMap Foundation (St John’s Innovation Centre, Cowley Road, Cambridge, CB4 0WS, Ujedinjena Kraljevina). Za Ujedinjenu Kraljevinu Europska komisija donijela je odluku o primjerenoj razini zaštite podataka. Više o tome: <a href="https://osmfoundation.org/wiki/Privacy_Policy" target="_blank" rel="noopener noreferrer">pravila privatnosti OpenStreetMap Foundation</a>.</li>
            <li><strong>Fontovi i 3D prikaz na naslovnoj stranici</strong> učitavaju se s poslužitelja tvrtke Google (Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irska). Više o tome: <a href="https://policies.google.com/privacy?hl=hr" target="_blank" rel="noopener noreferrer">pravila privatnosti tvrtke Google</a>.</li>
            <li><strong>Gumb „Otvorite u Google kartama”</strong> otvara stranicu Google Maps u novoj kartici. Podaci se Googleu šalju tek kada kliknete na gumb, a za tu stranicu vrijede Googleova pravila privatnosti.</li>
        </ul>
        <p>Pravna osnova za učitavanje tih sadržaja je naš legitimni interes za ispravan i pregledan prikaz stranice (članak 6. stavak 1. točka (f) GDPR-a).</p>

        <h2>Primatelji podataka</h2>
        <p>Vaše podatke ne prodajemo i ne ustupamo trećim stranama u marketinške svrhe. Podaci mogu biti dostupni pružateljima usluga koji za nas održavaju web stranicu i e-poštu, i to samo u mjeri potrebnoj za pružanje tih usluga, te tijelima javne vlasti kada to propisuje zakon.</p>

        <h2>Vaša prava</h2>
        <p>U vezi sa svojim osobnim podacima imate pravo:</p>
        <ul>
            <li>na pristup podacima i dobivanje njihove kopije,</li>
            <li>na ispravak netočnih ili nepotpunih podataka,</li>
            <li>na brisanje podataka („pravo na zaborav”),</li>
            <li>na ograničenje obrade,</li>
            <li>na prenosivost podataka,</li>
            <li>na prigovor obradi koja se temelji na legitimnom interesu.</li>
        </ul>
        <p>Zahtjev nam možete poslati na <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>, a odgovorit ćemo najkasnije u roku od mjesec dana. Ako smatrate da obrada vaših podataka nije zakonita, imate pravo podnijeti prigovor Agenciji za zaštitu osobnih podataka (Selska cesta 136, 10000 Zagreb, <a href="https://azop.hr" target="_blank" rel="noopener noreferrer">azop.hr</a>).</p>

        <h2>Izmjene izjave</h2>
        <p>Ovu izjavu možemo povremeno izmijeniti, primjerice kada se promijene usluge na stranici ili propisi. Važeća inačica uvijek je objavljena na ovoj stranici, s datumom od kojega vrijedi.</p>
    </div>
</main>
<?php render_footer(); ?>
