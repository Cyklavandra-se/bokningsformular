# Plan: startdagar i bokningsformuläret

Status: **planering, inget byggt** (Pär, 2026-12-30).

## Problemet

Det kommer in bokningar med startdagar som resan inte har. Startdagen står ofta bara under
priserna på resans sida, och det räcker inte. Formulärets datumfält är webbläsarens egen
kalender (`<input type="date">`), som bara kan sätta ett tidigaste datum (i dag + `MIN_DAYS`)
men inte spärra veckodagar.

## Beslut hittills

1. **Källa: arket Booking Codes**, en ny flik **Startdagar**. Arket är redan där priserna
   underhålls (fliken Priser, en rad per reskod och prisår, ur leverantörernas PDF:er).
   Startdagarna fylls i samtidigt och ur samma underlag.
2. **Regler med giltighetstid:** en rad per reskod och period. Ett nytt år blir nya rader, inget
   skrivs över, och gamla rader slutar gälla av sig själva. Varje datum avgörs av raden som
   gäller det datumet, så två år kan bokas samtidigt med olika regler.
3. **En eller flera startdagar i veckan:** oftast en (t.ex. fredag), ibland tre
   (t.ex. mån, ons, fre), eller alla dagar.
4. **Andra dagar per resa och period:** på vissa resor kan man betala extra för andra
   startdagar, på andra går det inte.
   - tom: bara de ordinarie dagarna går att välja
   - `mot tillägg`: alla dagar går att välja, men andra dagar än de ordinarie märks som tillägg
5. **Kalender**, inte en lista: tillåtna dagar går att klicka på, ordinarie dagar är markerade,
   dagar mot tillägg syns gråare med en förklaring, övriga är spärrade. Med tre dagar i veckan
   eller `mot tillägg` blir en lista för lång (90–200 datum).

## Fliken Startdagar

Fliken finns sedan 2026-12-30 i Booking Codes, med 61 rader från genomgången i
`planer/startdagar-resor.md`. Kolumnerna: Tripcode, Resans namn, Från, Till, Startdagar, Andra
dagar, Kommentar, Står under priset (ja/delvis/nej; bara som kontroll av sidorna). Från och Till är
text (ÅÅÅÅ-MM-DD) och tomma där säsongen bara står i prislistan.

Ursprungligt förslag:

| Tripcode | Från | Till | Startdagar | Andra dagar | Kommentar |
|---|---|---|---|---|---|
| AT-DORGW-05 | 2027-03-27 | 2027-10-10 | alla | | |
| Albariño Coast Cycling | 2027-03-01 | 2027-10-31 | tor | mot tillägg | |
| Balaton bike | 2027-04-04 | 2027-10-31 | sön, ons | mot tillägg | bagagetransport |

- **Tripcode** som i övriga flikar (jämförs med `code_key()`, så `Trip 08-08` och `Trip: 08-08`
  är samma).
- **Startdagar:** `mån tis ons tor fre lör sön` med komma, eller `alla`. Senare kanske fasta
  datum.
- Exemplen ovan kommer från fliken Priser (perioder och texterna "Tillägg för annan startdag än
  torsdag" och "Bagagetransport vid start andra dagar än söndag och onsdag").

## Så fungerar det i formuläret

- **Ingen regel för datumet:** som i dag (fritt datum, minst `MIN_DAYS` dagar fram, ingen text).
  Det blir aldrig sämre än nu om något saknas.
- **Kalendern** (ett litet bibliotek som följer med tillägget, t.ex. flatpickr, inget som hämtas
  utifrån) läggs på fältet `datum` bara på resor med regler. Fältet heter samma sak och skickar
  samma värde (`2027-05-07`), så mailen, Flamingo och automationen påverkas inte, och formuläret
  behöver inte ändras på något språk. Kalendern översätts till formulärets språk (sv, no, da, fi,
  en, is, de, es, ca).
- **Text vid fältet**, byggd från reglerna på formulärets språk: "Resan startar på fredagar." /
  "Ordinarie startdag är söndag. Andra dagar går mot tillägg."
- **Kontroll på servern** vid inskick (som tidigaste ankomstdag): fel dag ger ett felmeddelande
  på formulärets språk.
- **Dag mot tillägg:** mailet till oss får en rad, t.ex. "Startdag: annan än ordinarie
  (tillägg)", och bekräftelsen till kunden samma upplysning på kundens språk (mailblock som
  `[cvb-…]`).

## Underhåll

- Nya rader i fliken Startdagar när priserna för ett nytt år läggs in i Priser.
- Adminsidan Bokningsformulär varnar för resor som saknar startdagar för nästa säsong (t.ex. tre
  månader innan sista regeln tar slut), med ett filter "Visa bara resor som behöver uppdateras",
  och visar när fliken senast lästes in.

## Kvar att bestämma

1. **Hur uppgifterna når sajten** (arket är privat):
   1. CSV-import på adminsidan (som i dag), för hand.
   2. Fliken Startdagar publicerad som CSV (bara den fliken), och tillägget hämtar den en gång om
      dygnet. Rekommenderas.
   3. Ett skript i arket som skickar till sajten vid ändring.
2. **Säsongen:** skrivs in i Startdagar, eller räknas ut ur perioderna i Priser.
3. **Var startdagen syns mer:** bekräftelsemailet, pristabellen.
4. **Resor med boendekategorier** som har olika startdagar per kategori: finns det?
