# Startdagar i Resehubben: import av nya resor och prisuppdatering

Till: Resehubben-projektet. Från: bokningsformuläret (tillägget *Cykla & Vandra – Bokningsformulär*),
2026-12-30.

## Varför

Kunder bokar startdagar som resan inte har. Startdagen står ofta bara i en mening någonstans på
sidan, med olika formuleringar ("Startdag:", "OBS! Startdagar:", "Ankomst …", inne i meningen om
priset). Därför ska två saker ske varje gång en resa importeras eller får nya priser:

1. Startdagarna skrivs in i fliken **Startdagar** i arket *Booking Codes*.
2. Resans sida får en fast rad **direkt under pristabellen**: `Startdagar: …`.

Bokningsformuläret ska senare läsa fliken och bara låta kunden välja tillåtna dagar i kalendern
(planerat, inte byggt). Fliken är alltså källan för både sidan och formuläret.

## Fliken Startdagar

Arket: *Booking Codes - bokningskoder självguidade resor*
(`1d3jp5eC0iWJXDAKua6MwDScqXFc63-EHIE8QVTcxi8s`), fliken `Startdagar`. Rad 1 är rubriker, en rad per
resa och period.

| Kolumn | Innehåll | Exempel |
|---|---|---|
| A Tripcode | Samma reskod som i BIKE/HIKE och i sidans kortkod | `IT-BZRBV-08` |
| B Resans namn | Som i BIKE/HIKE, bara för läsbarhet | `Från Dolomiterna till Venedig` |
| C Från | Första startdag i perioden, text `ÅÅÅÅ-MM-DD`. Tom = ingen gräns | `2027-04-10` |
| D Till | Sista startdag i perioden, text `ÅÅÅÅ-MM-DD`. Tom = ingen gräns | `2027-09-24` |
| E Startdagar | `mån tis ons tor fre lör sön`, kommaseparerade, eller `alla` | `ons, tor, fre, lör, sön` |
| F Andra dagar | Tom = andra dagar går inte. `mot tillägg` = andra dagar går att boka men kostar extra | `mot tillägg` |
| G Kommentar | Fritt: tilläggets storlek, stängda datum, villkor | `2 pers 260 €/p, 3 pers 65 €/p, 4 eller fler gratis.` |
| H Står under priset | `ja`, `delvis` eller `nej`: om sidan har raden direkt under pristabellen | `ja` |

Regler:

- **En rad per period.** Har resan olika startdagar under säsongen (t.ex. fre–sön i för- och
  eftersäsong, alla dagar på sommaren) blir det en rad per period, med Från och Till.
- **Ett nytt år ger nya rader.** Skriv inte över förra årets rader så länge de kan bokas; lägg
  till raderna för det nya året. Rader vars Till har passerat får tas bort.
- **Datum som text** (skriv med apostrof, `'2027-04-10`), annars gör Sheets om dem till datum.
- **Exkluderade dagar** skrivs som de dagar som går: "inte lördag" blir
  `mån, tis, ons, tor, fre, sön`, med förklaringen i Kommentar.
- **Valfri startdag:** en rad med `alla` (och säsongen i Från/Till) är bra att ha, men saknas
  raden fungerar formuläret som i dag.
- **Enstaka stängda datum** (festivaler, "ingen avresa 17 och 24 juli") skrivs i Kommentar tills
  vidare.
- Uppslaget i tillägget jämför reskoder utan skiftläge, mellanslag och skiljetecken, så `Trip 08-08`
  och `Trip: 08-08` är samma kod. Använd ändå exakt samma reskod som i BIKE/HIKE.

## Vid import av en ny resa

1. Läs ut ur leverantörens underlag (PDF, prislista, mejl):
   - vilka veckodagar resan startar,
   - om det skiljer mellan perioder,
   - om andra startdagar går mot tillägg, och vad tillägget kostar,
   - säsongens första och sista startdag,
   - stängda datum.
2. Skriv raderna i fliken Startdagar enligt ovan.
3. Lägg raden under pristabellen på sidan (se *Raden på sidan*).
4. Saknar underlaget uppgift om startdagar: skriv `alla` om leverantören säger "daily
   departures", "any day", "täglich" o.d. Står det ingenting, lämna Startdagar tom, skriv
   `Kontrollera startdagar med leverantören.` i Kommentar och flagga det för den som importerar.

## Vid prisuppdatering (nytt prisår)

1. Läs startdagarna i den nya prislistan på samma sätt som vid import. Leverantörerna ändrar
   ibland startdagar mellan åren.
2. Jämför med fliken: lägg till rader för det nya året. Har startdagarna ändrats, säg det i
   sammanfattningen till den som uppdaterar ("Bolzano–Venedig 2028: startdagar ändrade från … till …").
3. Uppdatera raden under pristabellen så att den stämmer med det nya året.
4. Står tillägg för annan startdag i prislistan (t.ex. "Tillägg för annan startdag än torsdag"),
   ska Andra dagar vara `mot tillägg` och beloppet stå i Kommentar och som tilläggsrad i pristabellen.

## Raden på sidan

Direkt under pristabellen, före Tillägg, på en egen rad och med samma form på alla resor:

- `Startdagar: lördag.`
- `Startdagar: onsdag och söndag.`
- `Startdagar: onsdag–söndag 10/4–24/9, fredag–söndag 27/3–9/4 och 25/9–10/10.`
- `Startdagar: torsdag. Andra dagar mot tillägg (se Tillägg).`
- `Startdagar: alla dagar utom lördag.`
- `Startdagar: alla dagar 1/4–31/10.`

Raden översätts med resten av sidan (WPML). Behåll gärna längre förklaringar i texten längre ner,
men raden under priset ska alltid finnas när resan har bestämda startdagar.

## Läget 2026-12-30

Fliken skapades 2026-12-30 med 61 rader från en genomgång av alla svenska resesidor (bara resor
med bestämda startdagar, uteslutna dagar och några att kontrollera). Säsongsdatum är ifyllda där
sidan anger dem. Att rätta på sidorna (kolumn H = `nej`/`delvis`):

- Sardinien cykel (ITSB210): lördagsregeln står bara i Tillägg och Vanliga frågor.
- Schwarzwald (DE-SWRSS-07X): regeln står bara längre ner på sidan.
- Costa Blanca: under priset står bara "vid start på måndagar".
- Tre huvudstäder längs Donau: startdagar 28/5–2/9 saknas.
- Schweiziska sjöar (DE-BORCH-08X): sidan säger "varje dag", BIKE säger "Start endast vissa dagar i
  början av säsongen". Kontrollera med Radweg-Reisen.
- Balaton: tillägget för andra startdagar står i fliken Priser men inte på sidan.

Hela genomgången finns i `planer/startdagar-resor.md` i repot `cyklavandra-se/bokningsformular`.
