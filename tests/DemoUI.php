<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link rel="stylesheet" href="../src/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../src/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../src/vendor/summernote/summernote-bs5.min.css">
	  <script src="../src/vendor/jquery.min.js"></script>
	  <script src="../src/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../src/vendor/summernote/summernote-bs5.min.js"></script>
    <script src="../src/vendor/summernote/lang/summernote-ca-ES.min.js"></script>

    <style>
      body {
        margin: 40px;
      }
    </style>    
  </head>
  <body>
    <h1>Demo libUI.php</h1>


<?php

require_once('../src/lib/libUI.php');

echo "<b>Text</b>:";
echo UI::Text('nom', 400, [UI::ouiREQUERIT]);

echo "<b>TextPassword</b>:";
echo UI::TextPassword('nom', 400, [UI::ouiREQUERIT]);

echo "<b>TextInteger</b>:";
echo UI::TextInteger('nom', 400, [UI::ouiREQUERIT]);

echo "<b>TextReal</b>:";
echo UI::TextReal('nom', 400, [UI::ouiREQUERIT]);

echo "<b>TextArea</b>:";
echo UI::TextArea('nom', 400, 4, [], 'Això és una àrea de text.'); 

echo "<b>TextDate</b>:";
echo UI::TextDate('nom', [UI::ouiREQUERIT]);

echo "<b>TextTime</b>:";
echo UI::TextTime('nom', [UI::ouiREQUERIT]);

echo "<b>TextDateTime</b>:";
echo UI::TextDateTime('nom', [UI::ouiREQUERIT]);

echo "<b>CheckBox</b>:<br>";
echo UI::CheckBox('nom', true) . "Test CheckBox" ;

$Paisos = [
    'AF' => 'Afganistan',
    'AL' => 'Albània',
    'DE' => 'Alemanya',
    'DZ' => 'Algèria',
    'AD' => 'Andorra',
    'AO' => 'Angola',
    'AI' => 'Anguilla',
    'AQ' => 'Antàrtida',
    'AG' => 'Antigua i Barbuda',
    'SA' => 'Aràbia Saudita',
    'AR' => 'Argentina',
    'AM' => 'Armènia',
    'AW' => 'Aruba',
    'AU' => 'Austràlia',
    'AT' => 'Àustria',
    'AZ' => 'Azerbaidjan',
    'BS' => 'Bahames',
    'BH' => 'Bahrain',
    'BD' => 'Bangla Desh',
    'BB' => 'Barbados',
    'BE' => 'Bèlgica',
    'BZ' => 'Belize',
    'BJ' => 'Benín',
    'BM' => 'Bermudes',
    'BT' => 'Bhutan',
    'BY' => 'Bielorússia',
    'BO' => 'Bolívia',
    'BA' => 'Bòsnia i Hercegovina',
    'BW' => 'Botswana',
    'BR' => 'Brasil',
    'BN' => 'Brunei',
    'BG' => 'Bulgària',
    'BF' => 'Burkina Faso',
    'BI' => 'Burundi',
    'KH' => 'Cambodja',
    'CM' => 'Camerun',
    'CA' => 'Canadà',
    'CV' => 'Cap Verd',
    'BQ' => 'Carib Neerlandès',
    'EA' => 'Ceuta i Melilla',
    'CL' => 'Xile',
    'CN' => 'Xina',
    'CY' => 'Xipre',
    'VA' => 'Ciutat del Vaticà',
    'CO' => 'Colòmbia',
    'KM' => 'Comores',
    'CG' => 'Congo - Brazzaville',
    'CD' => 'Congo - Kinshasa',
    'KP' => 'Corea del Nord',
    'KR' => 'Corea del Sud',
    'CI' => 'Costa d’Ivori',
    'CR' => 'Costa Rica',
    'HR' => 'Croàcia',
    'CU' => 'Cuba',
    'CW' => 'Curaçao',
    'DK' => 'Dinamarca',
    'DJ' => 'Djibouti',
    'DM' => 'Dominica',
    'EG' => 'Egipte',
    'SV' => 'El Salvador',
    'AE' => 'Emirats Àrabs Units',
    'EC' => 'Equador',
    'ER' => 'Eritrea',
    'SK' => 'Eslovàquia',
    'SI' => 'Eslovènia',
    'ES' => 'Espanya',
    'US' => 'Estats Units',
    'EE' => 'Estònia',
    'SZ' => 'Eswatini',
    'ET' => 'Etiòpia',
    'FJ' => 'Fiji',
    'PH' => 'Filipines',
    'FI' => 'Finlàndia',
    'FR' => 'França',
    'GA' => 'Gabon',
    'GM' => 'Gàmbia',
    'GE' => 'Geòrgia',
    'GH' => 'Ghana',
    'GI' => 'Gibraltar',
    'GR' => 'Grècia',
    'GD' => 'Grenada',
    'GL' => 'Groenlàndia',
    'GP' => 'Guadeloupe',
    'GF' => 'Guaiana Francesa',
    'GU' => 'Guam',
    'GT' => 'Guatemala',
    'GG' => 'Guernsey',
    'GN' => 'Guinea',
    'GW' => 'Guinea Bissau',
    'GQ' => 'Guinea Equatorial',
    'GY' => 'Guyana',
    'HT' => 'Haití',
    'HN' => 'Hondures',
    'HK' => 'Hong Kong (RAE Xina)',
    'HU' => 'Hongria',
    'YE' => 'Iemen',
    'CX' => 'Illa Christmas',
    'CP' => 'Illa Clipperton',
    'AC' => 'Illa de l’Ascensió',
    'IM' => 'Illa de Man',
    'NF' => 'Illa Norfolk',
    'AX' => 'Illes Åland',
    'KY' => 'Illes Caiman',
    'IC' => 'Illes Canàries',
    'CC' => 'Illes Cocos',
    'CK' => 'Illes Cook',
    'FO' => 'Illes Fèroe',
    'GS' => 'Illes Geòrgia del Sud i Sandwich del Sud',
    'FK' => 'Illes Malvines',
    'MP' => 'Illes Mariannes del Nord',
    'MH' => 'Illes Marshall',
    'UM' => 'Illes Perifèriques Menors dels EUA',
    'PN' => 'Illes Pitcairn',
    'SB' => 'Illes Salomó',
    'TC' => 'Illes Turks i Caicos',
    'VG' => 'Illes Verges Britàniques',
    'VI' => 'Illes Verges Nord-americanes',
    'IN' => 'Índia',
    'ID' => 'Indonèsia',
    'IR' => 'Iran',
    'IQ' => 'Iraq',
    'IE' => 'Irlanda',
    'IS' => 'Islàndia',
    'IL' => 'Israel',
    'IT' => 'Itàlia',
    'JM' => 'Jamaica',
    'JP' => 'Japó',
    'JE' => 'Jersey',
    'JO' => 'Jordània',
    'KZ' => 'Kazakhstan',
    'KE' => 'Kenya',
    'KG' => 'Kirguizistan',
    'KI' => 'Kiribati',
    'XK' => 'Kosovo',
    'KW' => 'Kuwait',
    'LA' => 'Laos',
    'LS' => 'Lesotho',
    'LV' => 'Letònia',
    'LB' => 'Líban',
    'LR' => 'Libèria',
    'LY' => 'Líbia',
    'LI' => 'Liechtenstein',
    'LT' => 'Lituània',
    'LU' => 'Luxemburg',
    'MO' => 'Macau (RAE Xina)',
    'MK' => 'Macedònia del Nord',
    'MG' => 'Madagascar',
    'MY' => 'Malàisia',
    'MW' => 'Malawi',
    'MV' => 'Maldives',
    'ML' => 'Mali',
    'MT' => 'Malta',
    'MA' => 'Marroc',
    'MQ' => 'Martinica',
    'MU' => 'Maurici',
    'MR' => 'Mauritània',
    'YT' => 'Mayotte',
    'MX' => 'Mèxic',
    'FM' => 'Micronèsia',
    'MZ' => 'Moçambic',
    'MD' => 'Moldàvia',
    'MC' => 'Mònaco',
    'MN' => 'Mongòlia',
    'ME' => 'Montenegro',
    'MS' => 'Montserrat',
    'MM' => 'Myanmar (Birmània)',
    'NA' => 'Namíbia',
    'NR' => 'Nauru',
    'NP' => 'Nepal',
    'NI' => 'Nicaragua',
    'NE' => 'Níger',
    'NG' => 'Nigèria',
    'NU' => 'Niue',
    'NO' => 'Noruega',
    'NC' => 'Nova Caledònia',
    'NZ' => 'Nova Zelanda',
    'OM' => 'Oman',
    'NL' => 'Països Baixos',
    'PK' => 'Pakistan',
    'PW' => 'Palau',
    'PS' => 'Palestina',
    'PA' => 'Panamà',
    'PG' => 'Papua Nova Guinea',
    'PY' => 'Paraguai',
    'PE' => 'Perú',
    'PF' => 'Polinèsia Francesa',
    'PL' => 'Polònia',
    'PT' => 'Portugal',
    'PR' => 'Puerto Rico',
    'QA' => 'Qatar',
    'GB' => 'Regne Unit',
    'CF' => 'República Centreafricana',
    'CZ' => 'Txèquia',
    'DO' => 'República Dominicana',
    'RE' => 'Illa de la Reunió',
    'RO' => 'Romania',
    'RW' => 'Ruanda',
    'RU' => 'Rússia',
    'EH' => 'Sàhara Occidental',
    'BL' => 'Saint Barthélemy',
    'KN' => 'Saint Christopher i Nevis',
    'SH' => 'Saint Helena',
    'LC' => 'Saint Lucia',
    'MF' => 'Saint Martin',
    'PM' => 'Saint-Pierre-et-Miquelon',
    'VC' => 'Saint Vincent i les Grenadines',
    'WS' => 'Samoa',
    'AS' => 'Samoa Nord-americana',
    'SM' => 'San Marino',
    'ST' => 'São Tomé i Príncipe',
    'SN' => 'Senegal',
    'RS' => 'Sèrbia',
    'SC' => 'Seychelles',
    'SL' => 'Sierra Leone',
    'SG' => 'Singapur',
    'SX' => 'Sint Maarten',
    'SY' => 'Síria',
    'SO' => 'Somàlia',
    'LK' => 'Sri Lanka',
    'ZA' => 'Sud-àfrica',
    'SD' => 'Sudan',
    'SS' => 'Sudan del Sud',
    'SE' => 'Suècia',
    'CH' => 'Suïssa',
    'SR' => 'Surinam',
    'SJ' => 'Svalbard i Jan Mayen',
    'TJ' => 'Tadjikistan',
    'TH' => 'Tailàndia',
    'TW' => 'Taiwan',
    'TZ' => 'Tanzània',
    'IO' => 'Territori Britànic de l’Oceà Índic',
    'TF' => 'Territoris Australs Francesos',
    'TL' => 'Timor Oriental',
    'TG' => 'Togo',
    'TK' => 'Tokelau',
    'TO' => 'Tonga',
    'TT' => 'Trinidad i Tobago',
    'TN' => 'Tunísia',
    'TM' => 'Turkmenistan',
    'TR' => 'Turquia',
    'TV' => 'Tuvalu',
    'TD' => 'Txad',
    'UA' => 'Ucraïna',
    'UG' => 'Uganda',
    'UY' => 'Uruguai',
    'UZ' => 'Uzbekistan',
    'VU' => 'Vanuatu',
    'VE' => 'Veneçuela',
    'VN' => 'Vietnam',
    'WF' => 'Wallis i Futuna',
    'ZM' => 'Zàmbia',
    'ZW' => 'Zimbàbue',
];

echo "<p><b>DropDown</b>: ";
echo UI::DropDown('nom', 400, $Paisos, [UI::ouiREQUERIT], 'ca');

echo "<b>DataList</b>:";
echo UI::DataList('nom', 400, $Paisos, [UI::ouiREQUERIT]);

echo "<b>Link</b>: ";
echo UI::Link('nom', 'Link', 'https://github.com/jciberta');

echo "<p><b>Button</b>: ";
echo UI::Button('nom', 'Button', 'https://github.com/jciberta');

echo "<p><b>ButtonJS</b>: ";
echo UI::ButtonJS('nom', 'ButtonJS', 'alert("Hi!")');

echo "<p><b>RichText</b>: ";
echo UI::RichText('RichText', 400, 100, [], 'Això és una àrea de text.'); 

?>

</body>
</html>