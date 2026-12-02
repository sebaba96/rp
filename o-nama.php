<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

render_header(
    'O nama',
    'Ured za strojarske projekte, fiziku zgrade i energetsko certificiranje u Rijeci, s tradicijom duljom od 70 godina.',
    'about'
);
?>
<main id="sadrzaj" class="page-main">
    <header class="page-intro">
        <p class="eyebrow">O nama</p>
        <h1>Inženjerski ured za projektiranje strojarskih instalacija, fiziku zgrade i energetsku učinkovitost</h1>
    </header>

    <section class="about-grid">
        <div class="about-copy">
            <p>S dugogodišnjim iskustvom, RIJEKAPROJEKT - ENERGETIKA d.o.o. razvila se u pouzdanog partnera u području strojarstva, energetske učinkovitosti i kontrole kvalitete objekata.</p>
            <p>Naše ključne djelatnosti obuhvaćaju:</p>
            <ul>
                <li>izradu strojarskih projekata,</li>
                <li>projektiranje toplinske zaštite zgrada, zaštite od buke i prostorne akustike,</li>
                <li>stručni nadzor izvođenja strojarskih instalacija,</li>
                <li>izradu energetskih certifikata,</li>
                <li>blower door – ispitivanje zrakopropusnosti,</li>
                <li>projektiranje dimovodnih instalacija.</li>
            </ul>
            <p>Kombiniramo znanje, iskustvo i suvremene tehnologije kako bismo našim klijentima pružili učinkovita, održiva i usklađena rješenja prema važećim tehničkim i zakonskim standardima. Naš cilj je visoka kvaliteta izvedbe, energetska učinkovitost i dugotrajna vrijednost svakog projekta.</p>
        </div>
    </section>

    <ol class="timeline">
        <li>
            <span>1947.</span>
            <h2>Centralni biro za projektiranje</h2>
            <p>Osnovan je Centralni biro za projektiranje (CBP). Prvi veliki poslovi bili su obnova i projektiranje brodogradilišta te prateće industrije.</p>
        </li>
        <li>
            <span>1954.</span>
            <h2>Rijekaprojekt</h2>
            <p>Preoblikovanjem CBP-a nastaje Rijekaprojekt, zavod za projektiranje zgrada, industrijskih objekata, mostova, prometnica, luka i energetskih postrojenja.</p>
        </li>
        <li>
            <span>1991.</span>
            <h2>Rijekaprojekt - Energetika <span class="keep-case">d.o.o.</span></h2>
            <p>Registrirano je društvo specijalizirano za projektiranje i nadzor strojarskih instalacija.</p>
        </li>
        <li>
            <span>1999.</span>
            <h2>Ovlašteni inženjeri</h2>
            <p>Naši projektanti upisani su u Imenik ovlaštenih inženjera strojarstva Hrvatske komore.</p>
        </li>
        <li>
            <span>2010.</span>
            <h2>Energetsko certificiranje</h2>
            <p>Djelatnost proširujemo na energetske preglede i certificiranje zgrada s jednostavnim i složenim tehničkim sustavom.</p>
        </li>
        <li>
            <span>2018.</span>
            <h2>BIM projektiranje</h2>
            <p>Uvođenjem Autodesk Revita prelazimo na BIM projektiranje i modernizaciju cijelog procesa, čime klijentima pružamo precizniju i pregledniju dokumentaciju.</p>
        </li>
        <li>
            <span>Danas</span>
            <h2>Od projekta do certifikata</h2>
            <p>Uz projektiranje i nadzor radimo fiziku zgrade, energetske certifikate, blower door ispitivanja i projektiranje dimovodnih instalacija.</p>
        </li>
    </ol>

    <section class="about-close">
        <h2>Što radimo u praksi</h2>
        <p>
            Projektiramo i nadziremo instalacije grijanja, hlađenja, ventilacije, klimatizacije, plina te medicinskih i tehničkih plinova, kao i kotlovnice i industrijska postrojenja.
            Uz projekt izrađujemo proračun toplinske zaštite ovojnice, a po završetku gradnje provodimo ispitivanje zrakopropusnosti (blower door test) i izdajemo energetski certifikat.
        </p>
        <a class="button" href="djelatnosti.php">Pogledajte djelatnosti</a>
    </section>
</main>
<?php render_footer(); ?>
