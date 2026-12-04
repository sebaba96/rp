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
        <p>Za sva pitanja o obradi osobnih podataka i za ostvarivanje svojih prava možete nam se obratiti na navedenu adresu e-pošte ili poštom na adresu sjedišta. Službenika za zaštitu osobnih podataka nismo imenovali jer s obzirom na vrstu i opseg obrade za to ne postoji zakonska obveza.</p>

        <h2>Kontaktni obrazac i upiti e-poštom</h2>
        <p>Kada nam pošaljete upit putem obrasca na stranici Kontakt, e-poštom ili telefonom, obrađujemo podatke koje nam sami date: ime i prezime ili naziv tvrtke, adresu e-pošte, broj telefona, područje upita (nije obavezno) i sadržaj poruke, uz datum i vrijeme slanja.</p>
        <p>Te podatke koristimo isključivo kako bismo odgovorili na vaš upit i, ako to zatražite, pripremili ponudu.</p>
        <p>Pravna osnova obrade ovisi o prirodi upita. Kada nam se fizička osoba obraća radi poduzimanja radnji na njezin zahtjev prije sklapanja ugovora, primjerice radi ponude, obrada se temelji na članku 6. stavku 1. točki (b) GDPR-a. U ostalim slučajevima, osobito kada nam se obraćaju zaposlenici ili predstavnici pravnih osoba te kod općih informativnih upita, obrada se temelji na našem legitimnom interesu da zaprimimo poslovne upite i odgovorimo na njih (članak 6. stavak 1. točka (f) GDPR-a).</p>
        <p>Dostava osobnih podataka nije zakonska obveza. Međutim, za slanje upita putem kontaktnog obrasca potrebno je ispuniti obvezna polja: ime i prezime ili naziv tvrtke, adresu e-pošte, broj telefona i sadržaj upita. Bez tih podataka upit putem obrasca ne možemo zaprimiti ni obraditi. Područje upita nije obvezno.</p>
        <p>Upiti poslani putem kontaktnog obrasca prosljeđuju se e-poštom na naš poslovni poštanski sandučić, a kopija se pohranjuje na poslužitelju na kojem se nalazi stranica. Kopiju na poslužitelju čuvamo onoliko dugo koliko je potrebno za rješavanje upita, a najdulje dvije godine od zaprimanja, nakon čega se automatski briše.</p>
        <?php // PRIJE OBJAVE: potvrditi kako tvrtka čuva i briše poruke u poslovnom sandučiću; ako postoji fiksni rok (npr. dvije godine), upisati ga ovdje. ?>
        <p>Poruke u poslovnom poštanskom sandučiću, bilo da su stigle putem obrasca ili izravno e-poštom, čuvaju se onoliko dugo koliko je potrebno za rješavanje upita, nakon čega se brišu. Ako iz upita nastane ugovorni odnos, podaci koji su dio ugovorne, računovodstvene ili druge poslovne dokumentacije čuvaju se u rokovima propisanima za pojedinu vrstu dokumentacije.</p>
        <p>Za obradu upita ne koristimo automatizirano donošenje odluka ni izradu profila.</p>

        <h2>Posjet web stranici</h2>
        <p>Pri svakom posjetu poslužitelj na kojem se stranica nalazi automatski bilježi tehničke podatke koje šalje vaš preglednik: IP adresu, datum i vrijeme pristupa, otvorenu stranicu, vrstu preglednika i operacijskog sustava. Ti podaci služe za siguran i ispravan rad stranice te za otkrivanje i sprječavanje zlouporabe. Ne koristimo ih za oglašavanje, izradu korisničkih profila ni praćenje ponašanja posjetitelja. Pravna osnova je naš legitimni interes za siguran rad stranice (članak 6. stavak 1. točka (f) GDPR-a).</p>
        <?php // PRIJE OBJAVE: upisati stvarni rok čuvanja zapisnika kod odabranog pružatelja usluge smještaja (hostinga). ?>
        <p>Zapisnici web-poslužitelja automatski se brišu po isteku roka čuvanja koji je postavljen kod pružatelja usluge smještaja stranice. U slučaju sigurnosnog incidenta zapisi potrebni za njegovo razjašnjenje mogu se čuvati dulje, do završetka postupka.</p>
        <p>Stranica ne koristi kolačiće za analitiku, oglašavanje ni praćenje posjetitelja. Samo na stranici Kontakt postavlja se jedan tehnički nužan sesijski kolačić, koji uz sigurnosni token štiti kontaktni obrazac od zlouporabe i omogućuje prikaz poruke o uspješnom slanju. Riječ je o privremenom kolačiću čije je trajanje ograničeno na trajanje sesije preglednika. Za takav kolačić nije potrebna vaša privola.</p>

        <h2>Vanjski sadržaji</h2>
        <p>Fontovi, slike, biblioteka za prikaz 3D sadržaja i sam 3D model na naslovnoj stranici učitavaju se s web-poslužitelja na kojem se nalazi i sama stranica. Pri učitavanju tih sadržaja preglednik ne uspostavlja zasebnu vezu s Googleovim poslužiteljima ni s drugim vanjskim pružateljima sadržaja.</p>
        <ul>
            <li><strong>Karta na stranici Kontakt</strong> učitava se putem usluge zaklade OpenStreetMap Foundation (OSMF). Prilikom učitavanja karte vaš preglednik izravno komunicira s poslužiteljima koji isporučuju kartografski sadržaj te im pritom šalje IP adresu i tehničke podatke o zahtjevu. OSMF djeluje kao samostalan voditelj obrade podataka koje prikuplja putem svojih usluga, a ne kao naš izvršitelj obrade. OSMF navodi da se osobni podaci koji nisu povezani s pojedinačnim zahtjevima za kartografske pločice pohranjuju u Ujedinjenoj Kraljevini i Nizozemskoj, dok se same kartografske pločice isporučuju putem globalne mreže poslužitelja, pa lokacija poslužitelja koji odgovara na pojedini zahtjev može varirati. Ugrađena karta u vašem pregledniku ne postavlja kolačiće. Više o tome: <a href="https://osmfoundation.org/wiki/Privacy_Policy" target="_blank" rel="noopener noreferrer">pravila privatnosti OpenStreetMap Foundation</a>.</li>
            <li><strong>Gumb „Otvorite u Google kartama”</strong> otvara stranicu Google Maps u novoj kartici. Podaci se Googleu šalju tek kada kliknete na gumb, a za tu stranicu vrijede Googleova pravila privatnosti.</li>
        </ul>
        <p>Pravna osnova za prikaz karte je naš legitimni interes da vam pokažemo gdje se nalazi naš ured (članak 6. stavak 1. točka (f) GDPR-a).</p>

        <h2>Primatelji podataka</h2>
        <?php // PRIJE OBJAVE: po mogućnosti navesti konkretne pružatelje usluge smještaja (hostinga) i poslovne e-pošte. ?>
        <p>Vaše podatke ne prodajemo i ne ustupamo trećim stranama u marketinške svrhe. Podaci mogu biti dostupni pružatelju usluge smještaja stranice (hostinga), na čijem se poslužitelju stranica i upiti iz obrasca nalaze, te pružatelju usluge poslovne e-pošte, i to samo u mjeri potrebnoj za pružanje tih usluga i na temelju ugovora o obradi podataka. Podaci mogu biti dostupni i tijelima javne vlasti kada to propisuje zakon.</p>

        <h2>Sigurnost podataka</h2>
        <p>Primjenjujemo odgovarajuće tehničke i organizacijske mjere kako bismo osobne podatke zaštitili od neovlaštenog pristupa, gubitka ili zlouporabe. Stranica se prenosi šifriranom vezom (HTTPS), a podacima iz upita pristupaju samo zaposlenici kojima su potrebni za odgovor.</p>

        <h2>Vaša prava</h2>
        <p>U vezi sa svojim osobnim podacima imate pravo:</p>
        <ul>
            <li>na pristup podacima i dobivanje njihove kopije,</li>
            <li>na ispravak netočnih ili nepotpunih podataka,</li>
            <li>na brisanje podataka („pravo na zaborav”),</li>
            <li>na ograničenje obrade,</li>
            <li>na prenosivost podataka, u slučajevima i pod uvjetima propisanima GDPR-om,</li>
            <li>na prigovor obradi koja se temelji na legitimnom interesu.</li>
        </ul>
        <p>Zahtjev nam možete poslati na <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>. Na zahtjev ćemo odgovoriti bez nepotrebnog odgađanja, a najkasnije u roku od mjesec dana od njegova zaprimanja. Taj se rok u složenijim slučajevima može produljiti za dodatna dva mjeseca, o čemu ćemo vas obavijestiti u roku od prvog mjeseca, uz obrazloženje razloga produljenja. Ostvarivanje prava u pravilu je besplatno, osim u iznimnim slučajevima predviđenima GDPR-om.</p>
        <p>Ako smatrate da obrada vaših podataka nije zakonita, imate pravo podnijeti pritužbu nadzornom tijelu, Agenciji za zaštitu osobnih podataka (Ulica Metela Ožegovića 16, 10000 Zagreb, <a href="mailto:azop@azop.hr">azop@azop.hr</a>, <a href="https://azop.hr" target="_blank" rel="noopener noreferrer">azop.hr</a>).</p>

        <h2>Izmjene izjave</h2>
        <p>Ovu izjavu možemo povremeno izmijeniti, primjerice kada se promijene usluge na stranici ili propisi. Važeća inačica uvijek je objavljena na ovoj stranici, s datumom od kojega vrijedi.</p>
    </div>
</main>
<?php render_footer(); ?>
