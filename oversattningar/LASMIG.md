# Översättningar av bokningsformuläret

Färdiga texter att klistra in i Contact Form 7, i formulärets översättning till respektive språk (WPML). Framtagna 2026-11-30 från `formularmall-sv.txt` och `mailmall-bekraftelse-sv.txt`.

| Fil | Var den klistras in |
|---|---|
| `xx-formular.txt` | Fliken **Form** (hela texten ersätts) |
| `xx-mail2.txt` | Fliken **Mail**, avsnittet **Mail (2)**: ämnesraden och meddelandetexten |
| `xx-meddelanden.txt` | Fliken **Messages**: rubriken i filen är fältets engelska namn i CF7, raden under är texten |

Språk: `no` (norska, bara formuläret: återskapat 2026-11-30 från sajtens norska sidor med rättade länkar och "grupper"), `da` (danska), `fi` (finska), `en` (engelska), `is` (isländska), `de` (tyska), `es` (spanska) och `ca` (katalanska, de tre sista 2026-12-20). Tyska, spanska och katalanska tas fram med `python3 oversattningar/generera.py de es ca`; länkarna till bokningssidan går till den svenska sidan tills språkets adress läggs in (`url` i skriptet).

Strukturen är kontrollerad med tilläggets `compare_structure()` och `compare_mail()`: samma fält, samma ordning och samma antal alternativ som det svenska formuläret, och alla taggar i Mail (2). Ändras det svenska formuläret måste filerna göras om.

Mail (1), mailet till oss, översätts inte: snippeten *alltid på svenska till oss* använder alltid den svenska mallen.

`uppdrag-sprak-och-datum.md` (2026-12-20) är en instruktion att klistra in i en chatt med webbläsarstyrning: datumgränsen 14 dagar i de befintliga formulären och de tyska, spanska och katalanska översättningarna.
