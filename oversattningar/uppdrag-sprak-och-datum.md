# Uppdrag: bokningsformuläret på cyklavandra.se – datumgräns och tre nya språk

Du hjälper Pär på Cykla & Vandra i WordPress-adminpanelen på cyklavandra.se (inloggad i webbläsaren). Bokningsformuläret är ett Contact Form 7-formulär, *Bokningsformulär självguidade v1.0* (kortkod `ca124e5`), med en översättning per språk via WPML. Tillägget *Bokningsformulär* (Cykla&Vandra-menyn) styr formuläret.

**Bokningsmailen startar hela bokningsprocessen.** Ändra därför bara exakt det som står här, och spara inget du är osäker på. Fråga Pär hellre en gång för mycket.

## Regler som alltid gäller

- Ändra aldrig något inom hakparenteser utom det som uttryckligen står nedan: fältnamn (`cykel-1`, `datum`, `rumskategori` …), taggar i mailen (`[cykel-1]`, `[cvb-rum] … [/cvb-rum]`) och `tripcode`.
- Ändra aldrig ordningen eller antalet alternativ i listorna. Tillägget känner igen alternativen på deras plats.
- Rör inte **Mail (1)**, alltså mailet till Cykla & Vandra. Det är alltid svenskt och styrs av en snippet.
- Innan du ändrar ett formulär: kopiera hela innehållet i fliken **Form** och i fliken **Messages** till Pär i chatten, eller spara det i en textfil, så att det kan läggas tillbaka.

## Del 1: datumgränsen på de befintliga språken

Tillägget (version 1.25.0 eller senare) kräver redan att ankomstdatum ligger minst 14 dagar fram. Formulären säger fortfarande 7 dagar. Ändra det i formuläret för **varje** språk: svenska, norska, danska, finska, engelska och isländska.

Gå till *Kontakt → Contact Forms*, öppna formuläret och välj språket i WPML:s språkväljare (eller öppna översättningen från listan).

1. **Fliken Form:** ändra `[date* datum min:today+7days]` till `[date* datum min:today+14days]`. Det finns på ett enda ställe. Ändra inget annat.
2. **Fliken Messages:** fältet *Date is earlier than minimum limit*. Byt texten till:

| Språk | Text |
|---|---|
| Svenska | Ankomstdatum måste ligga minst 14 dagar fram i tiden. |
| Norska | Ankomstdatoen må være minst 14 dager frem i tid. |
| Danska | Ankomstdatoen skal være mindst 14 dage frem i tiden. |
| Finska | Saapumispäivän on oltava vähintään 14 päivän päässä. |
| Engelska | The arrival date must be at least 14 days from today. |
| Isländska | Komudagurinn verður að vera að minnsta kosti 14 dögum fram í tímann. |

3. Klicka på **Spara** och gå vidare till nästa språk.

## Del 2: tyska, spanska och katalanska

**Kontrollera först** att språken finns i WPML (*WPML → Språk*). Saknas något av dem: stanna och säg det till Pär. Lägg inte till språk själv.

För varje språk (tyska `de`, spanska `es`, katalanska `ca`):

1. Skapa översättningen av *Bokningsformulär självguidade v1.0* till språket i WPML, om den inte redan finns. Använd plustecknet för språket i formulärlistan, eller WPML:s översättningshantering.
2. Hämta de färdiga texterna (öppna adresserna i en ny flik och kopiera allt):
   - Formulär: `https://raw.githubusercontent.com/cyklavandra-se/bokningsformular/main/oversattningar/XX-formular.txt`
   - Mail (2): `https://raw.githubusercontent.com/cyklavandra-se/bokningsformular/main/oversattningar/XX-mail2.txt`
   - Meddelanden: `https://raw.githubusercontent.com/cyklavandra-se/bokningsformular/main/oversattningar/XX-meddelanden.txt`

   Byt `XX` mot `de`, `es` eller `ca`.
3. **Fliken Form:** ersätt hela innehållet med formulärfilen.
4. **Fliken Mail, avsnittet Mail (2):** Mail (2) måste vara aktiverat, med samma mottagare och avsändare som i det svenska formuläret. Fyll i **Subject** med raden under "Ämne (Subject):" i mailfilen, och **Message body** med allt under "Meddelande (Message body):". Rör inte Mail (1).
5. **Fliken Messages:** i meddelandefilen står varje fälts engelska namn, som det heter i CF7, med texten på raden under. Fyll i varje fält med sin text.
6. **CF7 Skins:** välj samma stil som i det svenska formuläret, troligen *Default*. Rutan för CF7 Skins finns på redigeringssidan, fliken *Style*.
7. Klicka på **Spara**.

## Del 3: kontroll

1. Öppna *Cykla&Vandra → Bokningsformulär*. Rutan överst ska inte visa någon varning om att en översättning saknas eller inte stämmer med originalet. Visar den en varning: kopiera texten till Pär.
2. Öppna en resa på tyska, spanska och katalanska, till exempel Lanzarote, och kontrollera:
   - formuläret är på rätt språk och har samma grå fält som det svenska;
   - datumväljaren går inte att sätta närmare än 14 dagar fram.
3. Rapportera till Pär vad du har ändrat på varje språk, och om något inte gick att göra.

## Bra att veta

- Länkarna i de tyska, spanska och katalanska formulären går till språkets egen sida om bokningsprocessen: `/de/information/buchung/`, `/es/informacion/reserva/` och `/ca/informacio/reserva/`.
- Svenska och norska meddelandetexter i tabellen ovan är förslag. Har Pär redan en egen formulering, behåll den och byt bara 7 mot 14.
