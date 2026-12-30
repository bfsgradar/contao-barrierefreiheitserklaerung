<?php

declare(strict_types=1);

$GLOBALS['TL_DCA']['tl_content']['palettes']['bfsg_erklaerung'] = '{type_legend},type,headline;'
    .'{bfsg_dienst_legend},bfsg_land,bfsg_website,bfsg_leistung,bfsg_umsetzung;'
    .'{bfsg_stand_legend},bfsg_stand,bfsg_datum,bfsg_barrieren;'
    .'{bfsg_kontakt_legend},bfsg_unternehmen,bfsg_anschrift,bfsg_email,bfsg_telefon;'
    .'{template_legend:hide},customTpl,bfsg_hinweis;'
    .'{protected_legend:hide},protected;{expert_legend:hide},cssID;'
    .'{invisible_legend:hide},invisible,start,stop';

$text = static fn (string $feld, string $klasse, bool $pflicht, array $eval = []): array => [
    'label' => &$GLOBALS['TL_LANG']['tl_content'][$feld],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['mandatory' => $pflicht, 'maxlength' => 255, 'tl_class' => $klasse, ...$eval],
    // „text“ statt „varchar“: tl_content stößt mit vielen Erweiterungen an die Zeilengrenze von MySQL.
    'sql' => 'text NULL',
];
$bereich = static fn (string $feld, bool $pflicht): array => [
    'label' => &$GLOBALS['TL_LANG']['tl_content'][$feld],
    'exclude' => true,
    'inputType' => 'textarea',
    'eval' => ['mandatory' => $pflicht, 'rows' => 5, 'style' => 'height:110px', 'tl_class' => 'clr'],
    'sql' => 'text NULL',
];
$auswahl = static fn (string $feld, array $werte): array => [
    'label' => &$GLOBALS['TL_LANG']['tl_content'][$feld],
    'exclude' => true,
    'inputType' => 'select',
    'options' => $werte,
    'reference' => &$GLOBALS['TL_LANG']['tl_content'][$feld.'_werte'],
    'eval' => ['tl_class' => 'w50'],
    'sql' => "varchar(8) NOT NULL default '".$werte[0]."'",
];

$GLOBALS['TL_DCA']['tl_content']['fields'] += [
    'bfsg_land' => $auswahl('bfsg_land', ['de', 'at']),
    'bfsg_website' => $text('bfsg_website', 'w50', true),
    'bfsg_leistung' => $bereich('bfsg_leistung', true),
    'bfsg_umsetzung' => $bereich('bfsg_umsetzung', false),
    'bfsg_stand' => $auswahl('bfsg_stand', ['teil', 'voll', 'nicht']),
    'bfsg_datum' => [
        'label' => &$GLOBALS['TL_LANG']['tl_content']['bfsg_datum'],
        'exclude' => true,
        'inputType' => 'text',
        'eval' => ['mandatory' => true, 'rgxp' => 'date', 'datepicker' => true, 'tl_class' => 'w50 wizard'],
        'sql' => "varchar(10) NOT NULL default ''",
    ],
    'bfsg_barrieren' => $bereich('bfsg_barrieren', false),
    'bfsg_unternehmen' => $text('bfsg_unternehmen', 'w50', true),
    'bfsg_anschrift' => $text('bfsg_anschrift', 'w50', true),
    'bfsg_email' => $text('bfsg_email', 'w50', true, ['rgxp' => 'email']),
    'bfsg_telefon' => $text('bfsg_telefon', 'w50', false),
    'bfsg_hinweis' => [
        'label' => &$GLOBALS['TL_LANG']['tl_content']['bfsg_hinweis'],
        'exclude' => true,
        'inputType' => 'checkbox',
        'eval' => ['tl_class' => 'clr'],
        'sql' => "char(1) NOT NULL default ''",
    ],
];

unset($text, $bereich, $auswahl);
