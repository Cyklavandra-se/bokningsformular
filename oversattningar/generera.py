#!/usr/bin/env python3
"""
Tar fram översättningar av bokningsformuläret ur de svenska mallarna
(formularmall-sv.txt och mailmall-bekraftelse-sv.txt): formulär, Mail (2) och
meddelanden per språk. Kör från repots rot:

    python3 oversattningar/generera.py de es ca

Varje text i den svenska mallen byts mot språkets text. Finns en svensk text inte
kvar i mallen stoppar skriptet, så att ingen ändring faller bort tyst. Ändras den
svenska mallen måste texterna här ändras med den. Kontrollera sedan strukturen med
tilläggets compare_structure()/compare_mail() (se LASMIG.md).

Danska, finska, engelska och isländska togs fram 2026-11-30 med en tidigare
version av skriptet (inte sparad); de språken finns därför inte med här.
Tyska, spanska och katalanska lades till 2026-12-20 och anpassades samma dag till
översättningsprompten i LATW (tilltal och ordlista).
"""
import os
import sys

ROT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SV_URL = 'https://cyklavandra.se/information/bokningsprocess/'

SV_INTRO1 = ('Genom att fylla i formuläret nedan gör ni en bokning. Innan ni går vidare är det därför viktigt att ni har läst hur vi bokar våra självguidade resor – den informationen hittar ni här: '
             '<a href="' + SV_URL + '" target="_blank">Bokning av självguidade resor</a>.')
SV_INTRO2 = 'Bokningen är bindande om det finns plats, och ett eventuellt senare datumbyte görs endast i nödfall och mot en avgift. Om det inte finns plats försöker vi hitta ett alternativ åt er.'
SV_HJALP = 'Reser ni flera sällskap som vill ha var sin faktura? Skriv in resenärerna sällskap för sällskap och välj ”Separat faktura” för den första i varje sällskap som ska ha egen faktura. Resenärerna under hamnar på samma faktura.'
SV_EM = 'Är ni fler än 8? Ange namn på övriga resenärer under Övrig information, och för cykelresor även längd, cykel och hjälm.'
SV_VILLKOR = 'Jag har läst och godkänner <a href="' + SV_URL + '" target="_blank">bokningsvillkoren</a> och är medveten om att bokningen är bindande.'
SV_GDPR = 'Jag godkänner att ni sparar mina uppgifter för att hantera bokningen.'


def byt(text, par, namn):
    for gammal, ny in par:
        if gammal not in text:
            sys.exit('%s: hittar inte %r i den svenska mallen' % (namn, gammal[:70]))
        text = text.replace(gammal, ny)
    return text


def formular_par(t):
    url = t.get('url') or SV_URL
    a = lambda s: s.replace('URL', url)
    par = [
        ('<h3>Bokning</h3>', '<h3>%s</h3>' % t['h3']),
        (SV_INTRO1, a(t['intro1'])), (SV_INTRO2, t['intro2']),
        ('<label> Förnamn (huvudresenär)', '<label> ' + t['fnamn']),
        ('<label> Efternamn (huvudresenär)', '<label> ' + t['enamn']),
        ('<label> E-postadress\n', '<label> %s\n' % t['epost']),
        ('<label> Gatuadress\n', '<label> %s\n' % t['gata']),
        ('<label> Postnummer\n', '<label> %s\n' % t['postnr']),
        ('<label> Ort\n', '<label> %s\n' % t['ort']),
        ('<label> Telefon\n', '<label> %s\n' % t['tel']),
        ('<label> Ankomstdatum (dag 1 i programmet)', '<label> ' + t['datum']),
        ('<label> Boendekategori', '<label> ' + t['rum']),
        ('"Standard" "Superior" "Havsutsikt" "Kategori A" "Kategori B" "Charm" "Premium" "Nivå A" "Nivå B"', t['rum_opts']),
        ('<label> Stöldförsäkring hyrcykel (rekommenderas):', '<label> ' + t['stold']),
        ('[select* cykelforsakring include_blank "Ja" "Nej"]', '[select* cykelforsakring include_blank %s]' % t['janej']),
        ('<label> Assistansförsäkring', '<label> ' + t['assist']),
        ('[select* assistansforsakring include_blank "Ja" "Nej"]', '[select* assistansforsakring include_blank %s]' % t['janej']),
        ('<label> Rabattkod/Presentkort', '<label> ' + t['rabatt']),
        ('<label> Övrig information (rumsfördelning, specialkost, allergier etc.)', '<label> ' + t['ovrig']),
        ('<label> Antal resenärer', '<label> ' + t['antal']),
        ('<strong>Resenär 1 (huvudresenär)</strong>', '<strong>%s</strong>' % t['res1']),
        ('<label> Längd (cm) ', '<label> %s ' % t['langd']),
        ('<label> Cykel [', '<label> %s [' % t['cykel']),
        ('"Vanlig cykel" "Elcykel" "Sportig cykel" "Tar med egen" "Gravelcykel" "Barncykel"', t['cykel_opts']),
        ('<label> Hjälm [', '<label> %s [' % t['hjalm']),
        ('"Hyr hjälm" "Tar med egen" "Hjälm (gratis)"', t['hjalm_opts']),
        (SV_HJALP, t['hjalp']),
    ]
    par += [('<strong>Resenär %d</strong>' % n, '<strong>%s %d</strong>' % (t['res'], n)) for n in range(2, 9)]
    par += [
        ('<label> Förnamn och efternamn [', '<label> %s [' % t['namn']),
        ('"Ingen egen faktura" "Separat faktura"', t['faktura_opts']),
        ('<label class="fa-gata"> Gatuadress [', '<label class="fa-gata"> %s [' % t['gata']),
        ('<label class="fa-postnr"> Postnummer [', '<label class="fa-postnr"> %s [' % t['postnr']),
        ('<label class="fa-ort"> Ort [', '<label class="fa-ort"> %s [' % t['ort']),
        ('<label class="fa-epost"> E-postadress för fakturan [', '<label class="fa-epost"> %s [' % t['fa_epost']),
        (SV_EM, t['em']),
        (SV_VILLKOR, a(t['villkor'])),
        (SV_GDPR, t['gdpr']),
        ('[mc4wp_checkbox "&nbsp;Jag önskar få ert nyhetsbrev."]', '[mc4wp_checkbox "&nbsp;%s"]' % t['nyhetsbrev']),
        ('[submit "BOKA RESA"]', '[submit "%s"]' % t['submit']),
    ]
    return par


def mail_par(m):
    return [
        ('Hej [mc4wp-FNAME]!', m['hej']),
        ('Det här är en automatisk bekräftelse på att vi har tagit emot din bokning av [_post_title].\nVi kontrollerar nu tillgängligheten och återkommer så snart som möjligt med en bekräftelse.', m['intro']),
        ('Dina uppgifter:', m['uppg']),
        ('Namn: [mc4wp-FNAME]', m['namn'] + ': [mc4wp-FNAME]'),
        ('E-postadress: ', m['epost'] + ': '),
        ('Telefon: ', m['tel'] + ': '),
        ('Adress: ', m['adress'] + ': '),
        ('Resa: ', m['resa'] + ': '),
        ('Ankomstdatum: ', m['datum'] + ': '),
        ('Antal resenärer: ', m['antal'] + ': '),
        ('[cvb-rum]Boendekategori: ', '[cvb-rum]%s: ' % m['rum']),
        ('Rabattkod/Presentkort: ', m['rabatt'] + ': '),
        ('[cvb-stold]Cykelförsäkring: ', '[cvb-stold]%s: ' % m['stold']),
        ('[cvb-assistans]Assistansförsäkring: ', '[cvb-assistans]%s: ' % m['assist']),
        ('Resenärer:\n', m['resenarer'] + ':\n'),
        (', hjälm: [', ', %s: [' % m['hjalm']),
        (' (separat faktura: ', ' (%s: ' % m['separat']),
        ('Övrig info:', m['ovrig'] + ':'),
        ('Observera att leverantören inte har hjälmar att hyra och att ni får ta med dessa själva.', m['hjalm_nej']),
        ('Bokningen är bindande om det finns plats. Om det inte finns plats på önskat datum hör vi av oss med förslag på alternativ.', m['bindande']),
        ('Vänliga hälsningar', m['halsning']),
    ]


# Fälten i fliken Messages i Contact Form 7, i den ordning de står där.
MEDDELANDEN = [
    "Sender's message was sent successfully", "Sender's message failed to send", 'Validation errors occurred',
    'Submission was referred to as spam', 'There are terms that the sender must accept', 'There is a field that the sender must fill in',
    'There is a field with input that is longer than the maximum allowed length', 'There is a field with input that is shorter than the minimum allowed length',
    'There is a field with an invalid email address', 'There is a field with an invalid phone number', 'There is a field with an invalid number',
    'There is a field with an invalid date', 'Uploading a file fails for any reason', 'Uploaded file is not allowed for file type',
    'Uploaded file is too large', 'Uploading a file fails for PHP error', 'Email address that the sender entered is invalid',
    'URL that the sender entered is invalid', 'Telephone number that the sender entered is invalid', 'Date format that the sender entered is invalid',
    'Date is earlier than minimum limit', 'Date is later than maximum limit', 'Number format that the sender entered is invalid',
    'Number is smaller than minimum limit', 'Number is larger than maximum limit', 'Sender does not enter the correct answer to the quiz',
]

SPRAK = {}

# Tyska: "Sie" (som svenskans "ni" i formuläret).
SPRAK['de'] = dict(
    url='https://cyklavandra.se/de/information/buchung/',
    form=dict(
        h3='Buchung',
        intro1='Mit dem Ausfüllen des untenstehenden Formulars nehmen Sie eine Buchung vor. Bevor Sie fortfahren, ist es daher wichtig, dass Sie gelesen haben, wie wir unsere individuellen Reisen buchen – diese Informationen finden Sie hier: <a href="URL" target="_blank">Buchung individueller Reisen</a>.',
        intro2='Die Buchung ist verbindlich, sofern Plätze verfügbar sind. Eine spätere Änderung des Datums ist nur in Notfällen und gegen eine Gebühr möglich. Sind keine Plätze frei, versuchen wir, eine Alternative für Sie zu finden.',
        fnamn='Vorname (Hauptreisende/r)', enamn='Nachname (Hauptreisende/r)', epost='E-Mail-Adresse', gata='Straße und Hausnummer',
        postnr='Postleitzahl', ort='Ort', tel='Telefon', datum='Anreisedatum (Tag 1 des Programms)',
        rum='Unterkunftskategorie', rum_opts='"Standard" "Superior" "Meerblick" "Kategorie A" "Kategorie B" "Charme" "Premium" "Stufe A" "Stufe B"',
        stold='Diebstahlversicherung für das Leihrad (empfohlen):', janej='"Ja" "Nein"', assist='Pannenhilfeversicherung',
        rabatt='Rabattcode/Gutschein', ovrig='Weitere Informationen (Zimmeraufteilung, besondere Ernährung, Allergien usw.)',
        antal='Anzahl Reisende', res1='Reisende/r 1 (Hauptreisende/r)', res='Reisende/r', langd='Körpergröße (cm)',
        cykel='Fahrrad', cykel_opts='"Standardrad" "E-Bike" "Sportrad" "Bringe eigenes mit" "Gravelbike" "Kinderfahrrad"',
        hjalm='Helm', hjalm_opts='"Helm mieten" "Bringe eigenen mit" "Helm (kostenlos)"',
        hjalp='Reisen Sie in mehreren Gruppen, die jeweils eine eigene Rechnung wünschen? Tragen Sie die Reisenden Gruppe für Gruppe ein und wählen Sie „Separate Rechnung“ für die erste Person jeder Gruppe, die eine eigene Rechnung erhalten soll. Die nachfolgenden Reisenden kommen auf dieselbe Rechnung.',
        namn='Vor- und Nachname', faktura_opts='"Keine eigene Rechnung" "Separate Rechnung"', fa_epost='E-Mail-Adresse für die Rechnung',
        em='Sind Sie mehr als 8 Personen? Geben Sie die Namen der übrigen Reisenden unter Weitere Informationen an, bei Radreisen auch Körpergröße, Fahrrad und Helm.',
        villkor='Ich habe die <a href="URL" target="_blank">Buchungsbedingungen</a> gelesen, akzeptiere sie und bin mir bewusst, dass die Buchung verbindlich ist.',
        gdpr='Ich bin damit einverstanden, dass Sie meine Daten zur Bearbeitung der Buchung speichern.',
        nyhetsbrev='Ich möchte Ihren Newsletter erhalten.', submit='REISE BUCHEN',
    ),
    mail=dict(
        subject='BUCHUNG [_post_title]', hej='Hallo [mc4wp-FNAME],',
        intro='dies ist eine automatische Bestätigung, dass wir Ihre Buchung von [_post_title] erhalten haben.\nWir prüfen jetzt die Verfügbarkeit und melden uns so bald wie möglich mit einer Bestätigung.',
        uppg='Ihre Angaben:', namn='Name', epost='E-Mail-Adresse', tel='Telefon', adress='Adresse', resa='Reise', datum='Anreisedatum',
        antal='Anzahl Reisende', rum='Unterkunftskategorie', rabatt='Rabattcode/Gutschein', stold='Diebstahlversicherung', assist='Pannenhilfeversicherung',
        resenarer='Reisende', hjalm='Helm', separat='separate Rechnung', ovrig='Weitere Informationen',
        hjalm_nej='Bitte beachten Sie, dass der Anbieter keine Helme vermietet und Sie diese selbst mitbringen müssen.',
        bindande='Die Buchung ist verbindlich, sofern Plätze verfügbar sind. Sind am gewünschten Datum keine Plätze frei, melden wir uns mit alternativen Vorschlägen.',
        halsning='Mit freundlichen Grüßen',
    ),
    meddelanden=[
        'Vielen Dank, Ihre Buchungsanfrage wurde gesendet. Wir melden uns so bald wie möglich.',
        'Beim Senden Ihrer Buchungsanfrage ist ein Fehler aufgetreten. Bitte schreiben Sie uns an: info@cyklavandra.se',
        'Ein oder mehrere Felder enthalten einen Fehler. Bitte prüfen Sie Ihre Angaben und versuchen Sie es erneut.',
        'Beim Senden Ihrer Nachricht ist ein Fehler aufgetreten. Bitte versuchen Sie es später erneut.',
        'Sie müssen die Bedingungen akzeptieren, bevor Sie Ihre Nachricht senden.',
        'Dieses Feld ist ein Pflichtfeld.', 'Die Eingabe ist zu lang.', 'Die Eingabe ist zu kurz.',
        'Bitte geben Sie eine gültige E-Mail-Adresse ein.', 'Bitte geben Sie eine gültige Telefonnummer ein.',
        'Bitte geben Sie eine gültige Zahl ein.', 'Bitte geben Sie ein gültiges Datum ein.',
        'Beim Hochladen der Datei ist ein unbekannter Fehler aufgetreten.', 'Dateien dieses Typs dürfen nicht hochgeladen werden.',
        'Die Datei ist zu groß.', 'Beim Hochladen der Datei ist ein Fehler aufgetreten.',
        'Die E-Mail-Adresse ist ungültig – wahrscheinlich fehlt ein Punkt.', 'Die URL ist ungültig.', 'Die Telefonnummer ist ungültig.',
        'Das Datumsformat ist falsch.', 'Das Anreisedatum muss mindestens 14 Tage in der Zukunft liegen.',
        'Das Datum liegt nach dem spätesten zulässigen Datum.', 'Das Zahlenformat ist ungültig.',
        'Bitte geben Sie eine Körpergröße zwischen 100 und 220 cm ein.', 'Bitte geben Sie eine Körpergröße zwischen 100 und 220 cm ein.',
        'Die Antwort auf die Quizfrage ist falsch.',
    ],
)

# Spanska (Spanien): "vosotros" enligt översättningsprompten i LATW.
SPRAK['es'] = dict(
    url='https://cyklavandra.se/es/informacion/reserva/',
    form=dict(
        h3='Reserva',
        intro1='Al completar el formulario de abajo, hacéis una reserva. Por eso, antes de continuar, es importante que hayáis leído cómo reservamos nuestros viajes por libre; encontraréis esa información aquí: <a href="URL" target="_blank">Reserva de viajes por libre</a>.',
        intro2='La reserva es vinculante si hay plazas disponibles, y un posible cambio de fecha posterior solo se hace en caso de urgencia y con un recargo. Si no hay plazas, intentaremos encontraros una alternativa.',
        fnamn='Nombre (viajero principal)', enamn='Apellidos (viajero principal)', epost='Correo electrónico', gata='Dirección',
        postnr='Código postal', ort='Localidad', tel='Teléfono', datum='Fecha de llegada (día 1 del programa)',
        rum='Categoría de alojamiento', rum_opts='"Estándar" "Superior" "Vistas al mar" "Categoría A" "Categoría B" "Encanto" "Premium" "Nivel A" "Nivel B"',
        stold='Seguro contra robo de la bicicleta de alquiler (recomendado):', janej='"Sí" "No"', assist='Seguro de asistencia',
        rabatt='Código de descuento/Tarjeta regalo', ovrig='Otra información (distribución de habitaciones, dieta especial, alergias, etc.)',
        antal='Número de viajeros', res1='Viajero 1 (viajero principal)', res='Viajero', langd='Altura (cm)',
        cykel='Bicicleta', cykel_opts='"Bicicleta estándar" "Bicicleta eléctrica" "Bicicleta deportiva" "Llevo la mía" "Bicicleta gravel" "Bicicleta infantil"',
        hjalm='Casco', hjalm_opts='"Alquilar casco" "Llevo el mío" "Casco (gratis)"',
        hjalp='¿Viajáis en varios grupos y cada uno quiere su propia factura? Introducid a los viajeros grupo por grupo y elegid «Factura separada» para la primera persona de cada grupo que deba recibir factura. Los viajeros que vienen a continuación irán en la misma factura.',
        namn='Nombre y apellidos', faktura_opts='"Sin factura propia" "Factura separada"', fa_epost='Correo electrónico para la factura',
        em='¿Sois más de 8? Indicad los nombres de los demás viajeros en Otra información y, en los viajes en bicicleta, también la altura, la bicicleta y el casco.',
        villkor='He leído y acepto las <a href="URL" target="_blank">condiciones de reserva</a> y entiendo que la reserva es vinculante.',
        gdpr='Acepto que guardéis mis datos para gestionar la reserva.',
        nyhetsbrev='Deseo recibir vuestro boletín.', submit='RESERVAR VIAJE',
    ),
    mail=dict(
        subject='RESERVA [_post_title]', hej='Hola, [mc4wp-FNAME]:',
        intro='Esta es una confirmación automática de que hemos recibido vuestra reserva de [_post_title].\nAhora comprobamos la disponibilidad y os responderemos con una confirmación lo antes posible.',
        uppg='Vuestros datos:', namn='Nombre', epost='Correo electrónico', tel='Teléfono', adress='Dirección', resa='Viaje', datum='Fecha de llegada',
        antal='Número de viajeros', rum='Categoría de alojamiento', rabatt='Código de descuento/Tarjeta regalo', stold='Seguro contra robo', assist='Seguro de asistencia',
        resenarer='Viajeros', hjalm='casco', separat='factura separada', ovrig='Otra información',
        hjalm_nej='Tened en cuenta que el proveedor no alquila cascos y que deberéis traer los vuestros.',
        bindande='La reserva es vinculante si hay plazas disponibles. Si no hay plazas en la fecha solicitada, nos pondremos en contacto con vosotros con propuestas alternativas.',
        halsning='Saludos cordiales',
    ),
    meddelanden=[
        'Gracias, vuestra solicitud de reserva se ha enviado. Os responderemos lo antes posible.',
        'Se ha producido un error al enviar vuestra solicitud de reserva. Escribidnos a: info@cyklavandra.se',
        'Uno o más campos contienen un error. Revisadlos y volved a intentarlo.',
        'Se ha producido un error al enviar vuestro mensaje. Volved a intentarlo más tarde.',
        'Debéis aceptar las condiciones antes de enviar el mensaje.',
        'Este campo es obligatorio.', 'El texto del campo es demasiado largo.', 'El texto del campo es demasiado corto.',
        'Introducid una dirección de correo electrónico válida.', 'Introducid un número de teléfono válido.',
        'Introducid un número válido.', 'Introducid una fecha válida.',
        'Se ha producido un error desconocido al subir el archivo.', 'No está permitido subir archivos de este tipo.',
        'El archivo es demasiado grande.', 'Se ha producido un error al subir el archivo.',
        'La dirección de correo electrónico no es válida: probablemente falta un punto.', 'La URL no es válida.',
        'El número de teléfono no es válido.', 'El formato de la fecha es incorrecto.',
        'La fecha de llegada debe ser como mínimo dentro de 14 días.', 'La fecha es posterior a la última fecha permitida.',
        'El formato del número no es válido.',
        'Introducid una altura entre 100 y 220 cm.', 'Introducid una altura entre 100 y 220 cm.',
        'La respuesta al cuestionario es incorrecta.',
    ],
)

# Katalanska: "vosaltres" enligt översättningsprompten i LATW.
SPRAK['ca'] = dict(
    url='https://cyklavandra.se/ca/informacio/reserva/',
    form=dict(
        h3='Reserva',
        intro1='En emplenar el formulari de sota, feu una reserva. Per això, abans de continuar, és important que hàgiu llegit com reservem els nostres viatges pel vostre compte; trobareu aquesta informació aquí: <a href="URL" target="_blank">Reserva de viatges pel vostre compte</a>.',
        intro2="La reserva és vinculant si hi ha places disponibles, i un possible canvi de data posterior només es fa en cas d'urgència i amb un recàrrec. Si no hi ha places, intentarem trobar-vos una alternativa.",
        fnamn='Nom (viatger principal)', enamn='Cognoms (viatger principal)', epost='Correu electrònic', gata='Adreça',
        postnr='Codi postal', ort='Població', tel='Telèfon', datum="Data d'arribada (dia 1 del programa)",
        rum="Categoria d'allotjament", rum_opts='"Estàndard" "Superior" "Vistes al mar" "Categoria A" "Categoria B" "Encant" "Premium" "Nivell A" "Nivell B"',
        stold='Assegurança contra robatori de la bicicleta de lloguer (recomanada):', janej='"Sí" "No"', assist="Assegurança d'assistència",
        rabatt='Codi de descompte/Targeta regal', ovrig="Altra informació (distribució d'habitacions, dieta especial, al·lèrgies, etc.)",
        antal='Nombre de viatgers', res1='Viatger 1 (viatger principal)', res='Viatger', langd='Alçada (cm)',
        cykel='Bicicleta', cykel_opts='"Bicicleta estàndard" "Bicicleta elèctrica" "Bicicleta esportiva" "Porto la meva" "Bicicleta gravel" "Bicicleta infantil"',
        hjalm='Casc', hjalm_opts='"Llogar casc" "Porto el meu" "Casc (gratuït)"',
        hjalp='Viatgeu en diversos grups i cadascun vol la seva pròpia factura? Introduïu els viatgers grup per grup i trieu «Factura separada» per a la primera persona de cada grup que hagi de rebre factura. Els viatgers que vénen a continuació aniran a la mateixa factura.',
        namn='Nom i cognoms', faktura_opts='"Sense factura pròpia" "Factura separada"', fa_epost='Correu electrònic per a la factura',
        em="Sou més de 8? Indiqueu els noms dels altres viatgers a Altra informació i, en els viatges en bicicleta, també l'alçada, la bicicleta i el casc.",
        villkor='He llegit i accepto les <a href="URL" target="_blank">condicions de reserva</a> i sóc conscient que la reserva és vinculant.',
        gdpr='Accepto que guardeu les meves dades per gestionar la reserva.',
        nyhetsbrev='Vull rebre el vostre butlletí.', submit='RESERVAR VIATGE',
    ),
    mail=dict(
        subject='RESERVA [_post_title]', hej='Hola, [mc4wp-FNAME]:',
        intro='Aquesta és una confirmació automàtica que hem rebut la vostra reserva de [_post_title].\nAra comprovem la disponibilitat i us respondrem amb una confirmació tan aviat com sigui possible.',
        uppg='Les vostres dades:', namn='Nom', epost='Correu electrònic', tel='Telèfon', adress='Adreça', resa='Viatge', datum="Data d'arribada",
        antal='Nombre de viatgers', rum="Categoria d'allotjament", rabatt='Codi de descompte/Targeta regal', stold='Assegurança contra robatori', assist="Assegurança d'assistència",
        resenarer='Viatgers', hjalm='casc', separat='factura separada', ovrig='Altra informació',
        hjalm_nej='Tingueu en compte que el proveïdor no lloga cascos i que caldrà que porteu els vostres.',
        bindande='La reserva és vinculant si hi ha places disponibles. Si no hi ha places en la data sol·licitada, ens posarem en contacte amb vosaltres amb propostes alternatives.',
        halsning='Salutacions cordials',
    ),
    meddelanden=[
        "Gràcies, la vostra sol·licitud de reserva s'ha enviat. Us respondrem tan aviat com sigui possible.",
        "S'ha produït un error en enviar la vostra sol·licitud de reserva. Escriviu-nos a: info@cyklavandra.se",
        'Un o més camps contenen un error. Reviseu les dades i torneu-ho a provar.',
        "S'ha produït un error en enviar el vostre missatge. Torneu-ho a provar més tard.",
        "Cal que accepteu les condicions abans d'enviar el missatge.",
        'Aquest camp és obligatori.', 'El text del camp és massa llarg.', 'El text del camp és massa curt.',
        'Introduïu una adreça de correu electrònic vàlida.', 'Introduïu un número de telèfon vàlid.',
        'Introduïu un número vàlid.', 'Introduïu una data vàlida.',
        "S'ha produït un error desconegut en pujar el fitxer.", "No es permet pujar fitxers d'aquest tipus.",
        'El fitxer és massa gran.', "S'ha produït un error en pujar el fitxer.",
        "L'adreça de correu electrònic no és vàlida: probablement hi falta un punt.", "L'URL no és vàlid.",
        'El número de telèfon no és vàlid.', 'El format de la data és incorrecte.',
        "La data d'arribada ha de ser com a mínim d'aquí a 14 dies.", 'La data és posterior a la data màxima permesa.',
        'El format del número no és vàlid.',
        'Introduïu una alçada entre 100 i 220 cm.', 'Introduïu una alçada entre 100 i 220 cm.',
        'La resposta al qüestionari és incorrecta.',
    ],
)


def main(sprak):
    sv_form = open(os.path.join(ROT, 'formularmall-sv.txt'), encoding='utf-8').read()
    sv_mail = open(os.path.join(ROT, 'mailmall-bekraftelse-sv.txt'), encoding='utf-8').read()
    ut = os.path.join(ROT, 'oversattningar')
    for l in sprak:
        d = SPRAK[l]
        form = dict(d['form'], url=d.get('url'))
        assert len(d['meddelanden']) == len(MEDDELANDEN), l
        with open(os.path.join(ut, l + '-formular.txt'), 'w', encoding='utf-8') as f:
            f.write(byt(sv_form, formular_par(form), l + ' formulär'))
        with open(os.path.join(ut, l + '-mail2.txt'), 'w', encoding='utf-8') as f:
            f.write('Ämne (Subject):\n' + d['mail']['subject'] + '\n\nMeddelande (Message body):\n' + byt(sv_mail, mail_par(d['mail']), l + ' mail'))
        with open(os.path.join(ut, l + '-meddelanden.txt'), 'w', encoding='utf-8') as f:
            f.write('\n'.join('%s\n%s\n' % (k, v) for k, v in zip(MEDDELANDEN, d['meddelanden'])))
        print(l, 'klart')


if __name__ == '__main__':
    main(sys.argv[1:] or sorted(SPRAK))
