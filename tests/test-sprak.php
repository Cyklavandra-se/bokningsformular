<?php
// Fler språk (da, fi, en-us): svenska värden i mailet till oss, mailmallarnas
// taggar, CF7 Skins och felmeddelanden.
require __DIR__ . '/test-import.php';
$fel = 0;
function ok( $villkor, $text ) {
	global $fel;
	echo ( $villkor ? 'OK   ' : 'FEL  ' ) . $text . "\n";
	if ( ! $villkor ) {
		$fel++;
	}
}
if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES ); }
}
class WPCF7_Mail {
	static $cur = 'mail';
	static function get_current() { return new self(); }
	function name() { return self::$cur; }
}
class MailTag {
	public $n;
	function __construct( $n ) { $this->n = $n; }
	function tag_name() { return $this->n; }
	function field_name() { return preg_replace( '/^_raw_/', '', $this->n ); }
}

$sv = file_get_contents( __DIR__ . '/../formularmall-sv.txt' );
$tr = function ( $map ) use ( $sv ) {
	return strtr( $sv, $map );
};
$da = $tr( array(
	'"Vanlig cykel" "Elcykel" "Sportig cykel" "Tar med egen" "Gravelcykel"' => '"Almindelig cykel" "Elcykel" "Sporty cykel" "Medbringer egen" "Gravelcykel"',
	'"Hyr hjälm" "Tar med egen" "Hjälm (gratis)"'                           => '"Lej hjelm" "Medbringer egen" "Hjelm (gratis)"',
	'"Ingen egen faktura" "Separat faktura"'                                => '"Ingen separat faktura" "Separat faktura"',
	'[select* cykelforsakring include_blank "Ja" "Nej"]'                    => '[select* cykelforsakring include_blank "Ja" "Nej"]',
	'"Kategori A" "Kategori B"'                                             => '"Kategori A" "Kategori B"',
) );
$fi = $tr( array(
	'"Vanlig cykel" "Elcykel" "Sportig cykel" "Tar med egen" "Gravelcykel"' => '"Tavallinen pyörä" "Sähköpyörä" "Urheilullinen pyörä" "Oma pyörä" "Gravel-pyörä"',
	'"Hyr hjälm" "Tar med egen" "Hjälm (gratis)"'                           => '"Vuokrakypärä" "Oma kypärä" "Kypärä (ilmainen)"',
	'"Ingen egen faktura" "Separat faktura"'                                => '"Ei omaa laskua" "Erillinen lasku"',
	'[select* cykelforsakring include_blank "Ja" "Nej"]'                    => '[select* cykelforsakring include_blank "Kyllä" "Ei"]',
	'"Standard" "Superior" "Havsutsikt"'                                    => '"Vakio" "Superior" "Merinäköala"',
) );
// Engelska med pipes (Etikett|svenskt värde) ska också fungera.
$en = $tr( array(
	'"Vanlig cykel" "Elcykel" "Sportig cykel" "Tar med egen" "Gravelcykel"' => '"Standard bike|Vanlig cykel" "E-bike|Elcykel" "Sporty bike|Sportig cykel" "Bringing my own|Tar med egen" "Gravel bike|Gravelcykel"',
) );
$GLOBALS['cf7_posts'] = array(
	36488 => array( 'title' => 'Bokningsformulär', '_form' => $sv ),
	40001 => array( 'title' => 'DA', '_form' => $da ),
	40002 => array( 'title' => 'FI', '_form' => $fi ),
	40003 => array( 'title' => 'EN', '_form' => $en ),
);
$GLOBALS['filter_returns'] = array( 'wpml_default_language' => 'sv', 'wpml_object_id' => 36488 );

$val = function ( $form, $tag, $submitted, $mail = 'mail' ) {
	WPCF7_Mail::$cur = $mail;
	$_POST = array( '_wpcf7' => (string) $form, 'tripcode' => 'FRSB191' );
	return CV_Bokningsval::swedish_mail_value( is_array( $submitted ) ? implode( ', ', $submitted ) : $submitted, $submitted, false, new MailTag( $tag ) );
};

echo "\n--- Mail (1): svenska värden ---\n";
ok( 'Elcykel' === $val( 40002, 'cykel-1', 'Sähköpyörä' ), 'finska: Sähköpyörä blir Elcykel' );
ok( 'Gravelcykel' === $val( 40002, 'cykel-3', 'Gravel-pyörä' ), 'finska: Gravel (plats 5)' );
ok( 'Tar med egen' === $val( 40002, 'hjalm-2', 'Oma kypärä' ), 'finska: Oma kypärä blir Tar med egen (även dolda hjälmfältet)' );
ok( 'Hjälm (gratis)' === $val( 40001, 'hjalm-1', 'Hjelm (gratis)' ), 'danska: Hjälm (gratis)' );
ok( 'Vanlig cykel' === $val( 40001, 'cykel-1', 'Almindelig cykel' ), 'danska: Vanlig cykel' );
ok( 'Ingen egen faktura' === $val( 40001, 'faktura-2', 'Ingen separat faktura' ), 'danska: Faktura (radio)' );
ok( 'Separat faktura' === $val( 40002, 'faktura-4', 'Erillinen lasku' ), 'finska: Separat faktura' );
ok( 'Ja' === $val( 40002, 'cykelforsakring', 'Kyllä' ), 'finska: Kyllä blir Ja' );
ok( 'Havsutsikt' === $val( 40002, 'rumskategori', 'Merinäköala' ), 'finska: boendekategori' );
ok( '8+' === $val( 40002, 'antal', '8+' ), 'antal oförändrat' );
ok( '172' === $val( 40002, 'langd-1', '172' ), 'längd (inte en lista) rörs inte' );
ok( 'Mikko' === $val( 40002, 'namn-2', 'Mikko' ), 'namn rörs inte' );
ok( 'Elcykel' === $val( 40003, 'cykel-1', 'Elcykel' ), 'engelska med pipes: värdet efter |' );
ok( 'Elcykel' === $val( 40003, 'cykel-1', 'E-bike' ), 'engelska med pipes: etiketten känns också igen' );
ok( 'Sähköpyörä' === $val( 40002, 'cykel-1', 'Sähköpyörä', 'mail_2' ), 'Mail (2) till kunden: kundens språk' );
ok( 'Elcykel' === $val( 36488, 'cykel-1', 'Elcykel' ), 'svenska formuläret: oförändrat' );
ok( 'Okänd' === $val( 40002, 'cykel-1', 'Okänd' ), 'okänt värde: skickas som det är' );
// Snippeten "alltid på svenska till oss" har redan gjort om värdet till svenska (wpcf7_posted_data).
ok( 'Elcykel' === $val( 40002, 'cykel-1', 'Elcykel' ), 'redan svenskt värde (snippeten): oförändrat, finska' );
ok( 'Elcykel' === $val( 40001, 'cykel-1', 'Elcykel' ), 'redan svenskt värde (snippeten): oförändrat, danska' );
ok( 'Tar med egen' === $val( 40002, 'hjalm-1', 'Tar med egen' ), 'redan svenskt hjälmvärde: oförändrat' );
ok( 'Ingen egen faktura' === $val( 40001, 'faktura-2', 'Ingen egen faktura' ), 'redan svenskt fakturaval: oförändrat' );
$_POST = array( '_wpcf7' => '40002', 'tripcode' => '' );
WPCF7_Mail::$cur = 'mail';
ok( 'Sähköpyörä' === CV_Bokningsval::swedish_mail_value( 'Sähköpyörä', 'Sähköpyörä', false, new MailTag( 'cykel-1' ) ), 'utan reskod: oförändrat' );
$GLOBALS['filter_returns'] = array();
ok( 'Sähköpyörä' === $val( 40002, 'cykel-1', 'Sähköpyörä' ), 'utan WPML: oförändrat' );
$GLOBALS['filter_returns'] = array( 'wpml_default_language' => 'sv', 'wpml_object_id' => 36488 );
ok( 'havsutsikt' === CV_Bokningsval::posted_room_key( $fi, 'Merinäköala' ), 'boendekategorins reskod ([cvb-reskod]) fungerar på finska' );

echo "\n--- Mail (2): taggarna i översättningen ---\n";
$m2 = array( 'subject' => 'Bokning [_post_title]', 'body' => file_get_contents( __DIR__ . '/../mailmall-bekraftelse-sv.txt' ) );
ok( array() === CV_Bokningsval::compare_mail( $m2, $m2, 'Mail (2)' ), 'oförändrade taggar: inga varningar' );
$bad = $m2;
$bad['body'] = str_replace( array( '[cvb-hjalm-nej]', '[cvb-rum]' ), array( '[cvb-hjelm-nei]', '' ), $bad['body'] );
$iss = CV_Bokningsval::compare_mail( $m2, $bad, 'Mail (2)' );
ok( (bool) array_filter( $iss, function ( $i ) { return false !== strpos( $i, 'saknar' ) && false !== strpos( $i, '[cvb-hjalm-nej]' ) && false !== strpos( $i, '[cvb-rum]' ); } ), 'översatt och borttagen blocktagg upptäcks' );
ok( (bool) array_filter( $iss, function ( $i ) { return false !== strpos( $i, '[cvb-hjelm-nei] stängs inte' ); } ), 'block som inte stängs upptäcks' );
$bad = $m2;
$bad['body'] = str_replace( '[hjalm-1]', '[kypärä-1]', $bad['body'] );
ok( (bool) CV_Bokningsval::compare_mail( $m2, $bad, 'Mail (2)' ), 'översatt fälttagg upptäcks' );
ok( array() === CV_Bokningsval::compare_mail( '', $bad, 'Mail (2)' ), 'original utan mall: ingen jämförelse' );

echo "\n--- CF7 Skins ---\n";
$GLOBALS['cf7_posts'][36488]['cf7s_style'] = 'default.css';
$GLOBALS['cf7_posts'][40001]['cf7s_style'] = 'default.css';
ok( array() === CV_Bokningsval::compare_skin( 36488, 40001 ), 'samma stil: ok' );
ok( 1 === count( CV_Bokningsval::compare_skin( 36488, 40002 ) ), 'stil saknas: varning' );
unset( $GLOBALS['cf7_posts'][36488]['cf7s_style'] );
ok( array() === CV_Bokningsval::compare_skin( 36488, 40002 ), 'originalet utan stil: ingen varning' );

echo "\n--- Felmeddelanden ---\n";
foreach ( array( 'sv_SE' => 'Kontrollera e-post', 'nb_NO' => 'Kontroller e-post', 'da_DK' => 'Kontrollér e-mail', 'fi' => 'Tarkista sähköposti', 'fi_FI' => 'Tarkista sähköposti', 'is_IS' => 'Athugaðu netfangið', 'is' => 'Athugaðu netfangið', 'de_DE' => 'Bitte prüfen Sie die E-Mail', 'es_ES' => 'Comprobad la dirección', 'ca' => "Comproveu l'adreça", 'en_US' => 'Please check the email', 'fr_FR' => 'Please check the email' ) as $loc => $start ) {
	$_POST = array( '_wpcf7_locale' => $loc );
	ok( 0 === strpos( CV_Bokningsval::message( 'email' ), $start ), "e-post, $loc" );
}
$_POST = array( '_wpcf7_locale' => 'da_DK' );
ok( 'Kontrollér postnummeret.' === CV_Bokningsval::message( 'postcode' ), 'postnummer, da_DK' );
$_POST = array( '_wpcf7_locale' => 'is_IS' );
ok( 'Athugaðu póstnúmerið.' === CV_Bokningsval::message( 'postcode' ), 'postnummer, is_IS' );
$_POST = array();

echo "\n--- Texter som CF7 saknar (isländska) ---\n";
if ( ! function_exists( 'get_locale' ) ) {
	function get_locale() { return $GLOBALS['test_locale']; }
}
$blank = '&#8212;Please choose an option&#8212;';
$GLOBALS['test_locale'] = 'is_IS';
ok( '&#8212;Veljið valkost&#8212;' === CV_Bokningsval::cf7_missing_translations( $blank, $blank ), 'isländska: tom rad i listan' );
ok( 'Annat' === CV_Bokningsval::cf7_missing_translations( 'Annat', 'Annat' ), 'isländska: andra texter orörda' );
$GLOBALS['test_locale'] = 'da_DK';
ok( '&#8212;Vælg venligst en mulighed&#8212;' === CV_Bokningsval::cf7_missing_translations( '&#8212;Vælg venligst en mulighed&#8212;', $blank ), 'danska: CF7:s översättning behålls' );
$GLOBALS['test_locale'] = 'en_US';
ok( $blank === CV_Bokningsval::cf7_missing_translations( $blank, $blank ), 'engelska: oförändrad' );
$opt = '<select name="cykel-1"><option value="">&#8212;Please choose an option&#8212;</option><option value="Rafhjól">Rafhjól</option></select>';
$GLOBALS['test_locale'] = 'sv_SE';
$GLOBALS['filter_returns']['wpml_current_language'] = 'is';
ok( false !== strpos( CV_Bokningsval::cf7_missing_translations_html( $opt ), '<option value="">&#8212;Veljið valkost&#8212;</option>' ), 'HTML: isländska via WPML:s språk' );
ok( false !== strpos( CV_Bokningsval::cf7_missing_translations_html( str_replace( '&#8212;', '—', $opt ) ), '>&#8212;Veljið valkost&#8212;<' ), 'HTML: även med tecknet — i stället för &#8212;' );
$GLOBALS['filter_returns']['wpml_current_language'] = 'da';
ok( $opt === CV_Bokningsval::cf7_missing_translations_html( $opt ), 'HTML: danska sidor rörs inte' );
$GLOBALS['filter_returns']['wpml_current_language'] = 'is';
ok( '&#8212;Veljið valkost&#8212;' === CV_Bokningsval::cf7_missing_translations( '—Please choose an option—', $blank ), 'gettext: samma engelska text med tecknet — räknas som oöversatt' );
unset( $GLOBALS['filter_returns']['wpml_current_language'] );

echo "\n--- Barncykel (plats 6, 2026-12-02) ---\n";
$sv_opts = CV_Bokningsval::tag_options( $sv, 'cykel-1' );
ok( 'Barncykel' === end( $sv_opts ) && 6 === count( $sv_opts ), 'mallen har Barncykel sist' );
$GLOBALS['opts']['cvb_settings']['BARN-1'] = CV_Bokningsval::sanitize_row( array( 'typ' => 'cykel', 'vanlig' => 1, 'el' => 1, 'barn' => 1, 'egen' => 1 ) );
WPCF7_ContactForm::$attr = 'BARN-1';
$_POST = array();
$t = mk( 'select*', 'cykel-1', $sv_opts );
ok( array( 'Vanlig cykel', 'Elcykel', 'Barncykel', 'Tar med egen' ) === CV_Bokningsval::filter_form_tag( $t )->values, 'Barncykel visas före Tar med egen' );
$t = mk( 'select*', 'cykel-1', array( 'Vanlig cykel', 'Elcykel', 'Sportig cykel', 'Tar med egen', 'Gravelcykel' ) );
ok( array( 'Vanlig cykel', 'Elcykel', 'Tar med egen' ) === CV_Bokningsval::filter_form_tag( $t )->values, 'formulär utan Barncykel fungerar som förut' );
$GLOBALS['opts']['cvb_settings']['UTAN-BARN'] = CV_Bokningsval::sanitize_row( array( 'typ' => 'cykel', 'vanlig' => 1 ) );
WPCF7_ContactForm::$attr = 'UTAN-BARN';
ok( ! in_array( 'Barncykel', CV_Bokningsval::filter_form_tag( mk( 'select*', 'cykel-1', $sv_opts ) )->values, true ), 'Barncykel visas inte när rutan inte är ikryssad' );
WPCF7_ContactForm::$attr = '';
ok( 0 === CV_Bokningsval::defaults( 'X' )['barn'], 'standard: ingen barncykel' );
$fi_barn = file_get_contents( __DIR__ . '/../oversattningar/fi-formular.txt' );
$GLOBALS['cf7_posts'][40002]['_form'] = $fi_barn;
$GLOBALS['filter_returns'] = array( 'wpml_default_language' => 'sv', 'wpml_object_id' => 36488 );
$GLOBALS['cf7_posts'][36488]['_form'] = $sv;
ok( 'Barncykel' === $val( 40002, 'cykel-2', 'Lastenpyörä' ), 'mailet till oss: Lastenpyörä blir Barncykel' );
$GLOBALS['filter_returns'] = array();

echo "\n--- Vandring: rubriken Resenär 1 (2026-12-17) ---\n";
$fx = file_get_contents( __DIR__ . '/fixtures-form-sv.html' );
$GLOBALS['opts']['cvb_settings']['VANDRA-1'] = CV_Bokningsval::sanitize_row( array( 'typ' => 'vandring' ) );
$GLOBALS['opts']['cvb_settings']['CYKLA-1']  = CV_Bokningsval::sanitize_row( array( 'typ' => 'cykel', 'vanlig' => 1, 'hjalm' => 'hyra' ) );
$_POST = array();
WPCF7_ContactForm::$attr = 'VANDRA-1';
$h = CV_Bokningsval::filter_form_html( $fx );
ok( false === strpos( $h, 'Resenär 1 (huvudresenär)</strong>' ), 'vandring: rubriken Resenär 1 borttagen' );
ok( false !== strpos( $h, '<strong>Resenär 2</strong>' ) && false !== strpos( $h, '<strong>Resenär 8</strong>' ), 'vandring: Resenär 2–8 finns kvar' );
ok( false === strpos( $h, 'cvb-cykel' ), 'vandring: cykelraderna borttagna' );
WPCF7_ContactForm::$attr = 'CYKLA-1';
$h = CV_Bokningsval::filter_form_html( $fx );
ok( false !== strpos( $h, 'Resenär 1 (huvudresenär)</strong>' ) && false !== strpos( $h, 'cvb-cykel' ), 'cykelresa: rubriken och cykelraden finns kvar' );
WPCF7_ContactForm::$attr = '';

$css = CV_Bokningsval::form_css();
ok( false !== strpos( $css, '.wpcf7-not-valid-tip { display: block; }' ), 'CSS: felmeddelandena på egen rad' );
ok( false !== strpos( $css, 'label:has([name="antal"]) { display: block; margin-top: 1em; margin-bottom: 1.5em; }' ), 'CSS: luft under Antal resenärer' );

echo "\n--- Tidigaste ankomstdatum (14 dagar, 2026-12-20) ---\n";
$GLOBALS['opts']['cvb_settings']['DATUM-1'] = CV_Bokningsval::sanitize_row( array( 'typ' => 'cykel', 'vanlig' => 1 ) );
$_POST = array();
WPCF7_ContactForm::$attr = 'DATUM-1';
$d = CV_Bokningsval::filter_form_tag( mk( 'date*', 'datum', array(), array( 'min:today+7days' ) ) );
ok( array( 'min:today+14days' ) === $d->options, 'datum: min blir today+14days' );
$d = CV_Bokningsval::filter_form_tag( mk( 'date*', 'datum', array(), array() ) );
ok( array( 'min:today+14days' ) === $d->options, 'datum utan min i formuläret får min' );
$d = CV_Bokningsval::filter_form_tag( mk( 'text*', 'datum', array(), array( 'min:5' ) ) );
ok( array( 'min:5' ) === $d->options, 'fält som inte är datumfält rörs inte' );
$d = CV_Bokningsval::filter_form_tag( mk( 'date', 'annat-datum', array(), array( 'min:today' ) ) );
ok( array( 'min:today' ) === $d->options, 'andra datumfält rörs inte' );
WPCF7_ContactForm::$attr = '';
$d = CV_Bokningsval::filter_form_tag( mk( 'date*', 'datum', array(), array( 'min:today+7days' ) ) );
ok( array( 'min:today+7days' ) === $d->options, 'utan reskod: formuläret orört' );
ok( false !== strpos( file_get_contents( __DIR__ . '/../formularmall-sv.txt' ), '[date* datum min:today+14days]' ), 'mallen har 14 dagar' );

echo "\n--- Skript medan bokningen skickas ---\n";
if ( ! function_exists( 'wp_json_encode' ) ) {
	function wp_json_encode( $d, $o = 0 ) { return json_encode( $d, $o ); }
}
$js = CV_Bokningsval::form_js();
ok( false !== strpos( $js, 'wpcf7beforesubmit' ) && false !== strpos( $js, 'wpcf7submit' ), 'skriptet lyssnar på CF7:s händelser' );
ok( false !== strpos( $js, 'Sender din booking' ) && false !== strpos( $js, 'Bókunin er send' ), 'texter på alla språk' );
ok( false !== strpos( $js, 'Ihre Buchung wird gesendet' ) && false !== strpos( $js, 'Enviando vuestra reserva' ) && false !== strpos( $js, 'Enviant la vostra reserva' ), 'texter på tyska, spanska och katalanska' );
ok( false === strpbrk( $js, '<&' ), 'skriptet innehåller inte < eller &' );
ok( false !== strpos( $js, 'Vi fick inget svar' ) && false !== strpos( $js, 'We received no response' ), 'text vid uteblivet svar' );
ok( false !== strpos( $js, 'info@cyklavandra.se' ), 'texten har vår e-postadress' );
ok( false !== strpos( $js, '60000' ), 'tidsgränsen är 60 s' );
ok( false !== strpos( $js, 'feedback' ), 'bevakar CF7:s anrop till feedback' );
$html = CV_Bokningsval::add_form_css( '<input type="hidden" name="tripcode" value="X">' );
ok( 1 === substr_count( $html, 'id="cvb-form-js"' ), 'skriptet läggs in före bokningsformuläret' );
ok( false === strpos( CV_Bokningsval::add_form_css( '<input type="hidden" name="tripcode" value="Y">' ), 'cvb-form-js' ), 'bara en gång per sida' );

echo "\n--- Reskoden på översatta formulär (WPML visar formuläret utan kortkodens attribut) ---\n";
$posts[] = (object) array( 'ID' => 900, 'post_title' => 'Mur (sv)', 'post_type' => 'page', 'post_status' => 'publish', 'post_content' => '[contact-form-7 id="ca124e5" title="Bokningsformulär självguidade v1.0" tripcode="AT-STRMR-07"]' );
$posts[] = (object) array( 'ID' => 901, 'post_title' => 'Mur (ca)', 'post_type' => 'page', 'post_status' => 'publish', 'post_content' => '[fusion_code]' . base64_encode( '[contact-form-7 id="ca124e5" title="Formulari" tripcode="AT-STRMR-07"]' ) . '[/fusion_code]' );
$posts[] = (object) array( 'ID' => 902, 'post_title' => 'Mur (de, utan kortkod)', 'post_type' => 'page', 'post_status' => 'publish', 'post_content' => '<p>Text</p>' );
$GLOBALS['opts']['cvb_settings']['AT-STRMR-07'] = array( 'typ' => 'cykel', 'hjalm' => 'nej', 'vanlig' => 1, 'el' => 1, 'sportig' => 1, 'gravel' => 0, 'egen' => 1, 'stold' => 0, 'assistans' => 0, 'rum' => array( 'a', 'b' ), 'rum_kod' => array( 'a' => 'AT-STRMR-07A', 'b' => 'AT-STRMR-07B' ) );
$GLOBALS['filter_returns'] = array( 'wpml_default_language' => 'sv', 'wpml_object_id' => 900 );
$_POST = array();
WPCF7_ContactForm::$attr = '';
$GLOBALS['cur'] = 901;
ok( 'AT-STRMR-07' === CV_Bokningsval::current_tripcode(), 'visning utan attribut: reskoden från sidans kortkod (även i fusion_code)' );
$b = CV_Bokningsval::filter_form_tag( mk( 'select*', 'cykel-1', array( 'Bicicleta estàndard', 'Bicicleta elèctrica', 'Bicicleta esportiva', 'Porto la meva', 'Bicicleta gravel', 'Bicicleta infantil' ) ) );
ok( ! in_array( 'Bicicleta gravel', $b->values, true ) && 4 === count( $b->values ), 'katalanska: bara resans cyklar (ingen gravel)' );
$f = CV_Bokningsval::filter_form_tag( mk( 'select*', 'cykelforsakring', array( 'Sí', 'No' ) ) );
ok( 'select' === $f->type, 'katalanska: försäkringen som resan saknar blir frivillig' );
$html = CV_Bokningsval::filter_form_html( '<div class="cvb-stold"><label>Robatori</label></div><p>x</p>' );
ok( false === strpos( $html, 'cvb-stold' ), 'katalanska: stöldförsäkringen tas bort ur formuläret' );
$h = CV_Bokningsval::filter_form_tag( mk( 'hidden', 'tripcode', array(), array( 'default:shortcode_attr' ) ) );
ok( array( 'AT-STRMR-07' ) === $h->values && array() === $h->options, 'det dolda fältet tripcode får reskoden' );
$GLOBALS['cur'] = 902;
ok( 'AT-STRMR-07' === CV_Bokningsval::current_tripcode(), 'sida utan kortkod: reskoden från den svenska originalsidan (WPML)' );
$GLOBALS['cur'] = 0;
ok( '' === CV_Bokningsval::current_tripcode(), 'ingen sida (valideringsschemat via REST): ingen reskod' );
$d = CV_Bokningsval::filter_form_tag( mk( 'date*', 'datum', array(), array( 'min:today+7days' ) ) );
ok( array( 'min:today+7days' ) === $d->options, 'ingen sida: formuläret orört' );
$h = CV_Bokningsval::filter_form_tag( mk( 'hidden', 'tripcode', array(), array( 'default:shortcode_attr' ) ) );
ok( array( 'default:shortcode_attr' ) === $h->options, 'ingen sida: det dolda fältet orört' );
WPCF7_ContactForm::$attr = 'FRSB191';
$GLOBALS['cur'] = 901;
$h = CV_Bokningsval::filter_form_tag( mk( 'hidden', 'tripcode', array(), array( 'default:shortcode_attr' ) ) );
ok( array( 'default:shortcode_attr' ) === $h->options, 'svenska (attributet finns): det dolda fältet som förut' );
ok( 'FRSB191' === CV_Bokningsval::current_tripcode(), 'svenska: kortkodens attribut går före sidan' );
WPCF7_ContactForm::$attr = '';
$GLOBALS['cur'] = 0;

// Inskick från en sida som visades med tomt fält (som en katalansk bokning 2026-12-20).
$_POST = array( '_wpcf7' => '0', 'tripcode' => '', '_wpcf7_container_post' => '901', 'rumskategori' => '' );
ok( 'AT-STRMR-07' === CV_Bokningsval::current_tripcode(), 'inskick med tomt fält: reskoden från sidan' );
$p = CV_Bokningsval::fill_posted_tripcode( array( 'tripcode' => '', 'namn' => 'N' ) );
ok( 'AT-STRMR-07' === $p['tripcode'], 'inskick med tomt fält: reskoden i mailet och Flamingo' );
$m = CV_Bokningsval::filter_mail_components( array( 'subject' => 'X', 'body' => "Kod: [cvb-reskod]\n[cvb-stold]Stöld: Sí\n[/cvb-stold][cvb-hjalm-nej]Ingen hjälm[/cvb-hjalm-nej]" ) );
ok( false === strpos( $m['body'], '[cvb-' ) && false === strpos( $m['body'], 'Stöld' ) && false !== strpos( $m['body'], 'Ingen hjälm' ), 'inskick med tomt fält: mailblocken tolkas' );
ok( false !== strpos( $m['body'], 'Kod: AT-STRMR-07' ), 'inskick med tomt fält: [cvb-reskod] ersätts' );
$_POST = array( '_wpcf7' => '0', 'tripcode' => 'NL-1', '_wpcf7_container_post' => '901' );
ok( 'NL-1' === CV_Bokningsval::current_tripcode(), 'inskick med ifyllt fält: fältets reskod går före sidan' );
$p = CV_Bokningsval::fill_posted_tripcode( array( 'tripcode' => 'NL-1' ) );
ok( 'NL-1' === $p['tripcode'], 'ifyllt fält ändras inte' );
$_POST = array();
$GLOBALS['filter_returns'] = array();

echo "\n--- Tacksidan på kundens språk ---\n";
// url_to_postid (test-import): adresser med /holland/ ger sida 10. get_permalink (test-logik): sida 50 ger Madeira-adressen.
$GLOBALS['filter_returns'] = array( 'wpml_element_language_code' => 'ca', 'wpml_object_id' => 50 );
$tack   = 'https://cyklavandra.se/holland/';
$tack_c = get_permalink( 50 );
$_POST  = array( '_wpcf7' => '36488', 'tripcode' => 'Österlen', '_wpcf7_container_post' => '901' );
$r = CV_Bokningsval::translate_redirect( array( 'status' => 'mail_sent', 'redirect' => array( array( 'redirect_url' => $tack, 'type' => 'redirect', 'delay' => 0 ) ) ) );
ok( $tack_c === $r['redirect'][0]['redirect_url'], 'Redirection for CF7: tacksidans översättning' );
ok( 'redirect' === $r['redirect'][0]['type'], 'Redirection for CF7: övriga fält orörda' );
$r = CV_Bokningsval::translate_redirect( array( 'cf7apps_redirection' => array( 'redirectTo' => $tack . '?a=1#x', 'isEnabled' => true ) ) );
ok( $tack_c . '?a=1#x' === $r['cf7apps_redirection']['redirectTo'], 'CF7 Apps: tacksidans översättning, parametrar följer med' );
$r = CV_Bokningsval::translate_redirect( array( 'redirect' => array( array( 'redirect_url' => 'https://example.com/annat/' ) ) ) );
ok( 'https://example.com/annat/' === $r['redirect'][0]['redirect_url'], 'okänd adress lämnas som den är' );
$GLOBALS['filter_returns']['wpml_object_id'] = 0;
$r = CV_Bokningsval::translate_redirect( array( 'redirect' => array( array( 'redirect_url' => $tack ) ) ) );
ok( $tack === $r['redirect'][0]['redirect_url'], 'ingen översättning: adressen som den är' );
$GLOBALS['filter_returns'] = array( 'wpml_object_id' => 50 );
$r = CV_Bokningsval::translate_redirect( array( 'redirect' => array( array( 'redirect_url' => $tack ) ) ) );
ok( $tack === $r['redirect'][0]['redirect_url'], 'utan WPML-språk: orört' );
$GLOBALS['filter_returns'] = array( 'wpml_element_language_code' => 'ca', 'wpml_object_id' => 50 );
$r = CV_Bokningsval::translate_redirect( array( 'redirect' => array( array( 'redirect_url' => 'https://cyklavandra.se/tack/' ) ) ) );
ok( 'https://cyklavandra.se/tack/' === $r['redirect'][0]['redirect_url'] && 'ingen översättning hittades' === $r['cvb_tacksida']['result'], 'sidan hittas inte: orört, och svaret säger varför' );
$GLOBALS['filter_returns']['wpml_permalink'] = 'https://cyklavandra.se/ca/gracies/';
$r = CV_Bokningsval::translate_redirect( array( 'cf7apps_redirection' => array( 'redirectTo' => 'https://cyklavandra.se/tack/' ) ) );
ok( 'https://cyklavandra.se/ca/gracies/' === $r['cf7apps_redirection']['redirectTo'], 'reserv: wpml_permalink när sidan inte hittas' );
$r = CV_Bokningsval::translate_redirect( array( 'status' => 'mail_sent' ) );
ok( 'ingen omdirigering i svaret' === $r['cvb_tacksida']['result'], 'utan omdirigering: svaret säger det' );
unset( $GLOBALS['filter_returns']['wpml_permalink'] );
$_POST = array( '_wpcf7' => '123', '_wpcf7_container_post' => '901' );
$r = CV_Bokningsval::translate_redirect( array( 'redirect' => array( array( 'redirect_url' => $tack ) ) ) );
ok( $tack === $r['redirect'][0]['redirect_url'] && ! isset( $r['cvb_tacksida'] ), 'andra formulär (utan tripcode) rörs inte' );
$_POST = array();
$GLOBALS['filter_returns'] = array();

echo "\n--- Språket i Mailchimp (nyhetsbrevsrutan) ---\n";
$sub = new stdClass();
$sub->email_address = 'a@b.se';
$sub->language      = '';
$_POST = array( '_wpcf7' => '36488', '_wpcf7_container_post' => '901', '_wpcf7_locale' => 'sv_SE' );
$GLOBALS['filter_returns'] = array( 'wpml_element_language_code' => 'es', 'wpml_current_language' => 'sv' );
$r = CV_Bokningsval::mailchimp_subscriber_language( $sub );
ok( 'es_ES' === $r->language, 'spanska sidan ger es_ES (sidans språk går före locale och WPML:s aktuella språk)' );
ok( 'a@b.se' === $r->email_address, 'övriga uppgifter orörda' );
$GLOBALS['filter_returns'] = array( 'wpml_element_language_code' => 'en-us', 'wpml_current_language' => 'sv' );
ok( 'en' === CV_Bokningsval::mailchimp_language(), 'en-us ger en' );
$GLOBALS['filter_returns'] = array( 'wpml_element_language_code' => 'no' );
ok( 'no' === CV_Bokningsval::mailchimp_language(), 'norska ger no' );
$GLOBALS['filter_returns'] = array( 'wpml_current_language' => 'sv' );
$_POST = array( '_wpcf7' => '36488', '_wpcf7_container_post' => '0', '_wpcf7_locale' => 'nb_NO' );
ok( 'no' === CV_Bokningsval::mailchimp_language(), 'utan sida: formulärets locale nb_NO ger no' );
$_POST = array( '_wpcf7' => '36488', '_wpcf7_locale' => 'de_DE' );
ok( 'de' === CV_Bokningsval::mailchimp_language(), 'utan sida: de_DE ger de' );
$_POST = array();
$GLOBALS['filter_returns'] = array( 'wpml_current_language' => 'ca' );
ok( 'ca' === CV_Bokningsval::mailchimp_language(), 'bara WPML:s aktuella språk: ca' );
$GLOBALS['filter_returns'] = array( 'wpml_current_language' => 'fr' );
$sub->language = 'sv';
ok( 'sv' === CV_Bokningsval::mailchimp_subscriber_language( $sub )->language, 'okänt språk: orört' );
$GLOBALS['filter_returns'] = array( 'wpml_current_language' => 'fi' );
$arr = CV_Bokningsval::mailchimp_subscriber_language( array( 'email_address' => 'x@y.fi' ) );
ok( 'fi' === $arr['language'], 'array fungerar också' );
$GLOBALS['filter_returns'] = array();

echo $fel ? "\n$fel FEL\n" : "\nAlla OK\n";
exit( $fel ? 1 : 0 );
