<?php

declare(strict_types=1);

return [
    'baseSolution' => [
        'house1' => ['norwegen',    'gelb',  'katze', 'wasser', 'laufen'],
        'house2' => ['daenemark',   'blau',  'pferd', 'wein',   'fussball'],
        'house3' => ['england',     'rot',   'vogel', 'milch',  'ringen'],
        'house4' => ['deutschland', 'gruen', 'fisch', 'kaffe',  'turnen'],
        'house5' => ['italien',     'weiss', 'hund',  'bier',   'rudern'],
    ],
    'dictionary' => [
        'nationalities' => [
            'england'     => ['de' => 'Der Engländer', 'en' => 'The Englishman'],
            'italien'     => ['de' => 'Der Italiener', 'en' => 'The Italian'],
            'daenemark'   => ['de' => 'Der Däne',      'en' => 'The Dane'],
            'norwegen'    => ['de' => 'Der Norweger',  'en' => 'The Norwegian'],
            'deutschland' => ['de' => 'Der Deutsche',  'en' => 'The German'],
        ],
        'colors' => [
            'rot' => [
                'de' => ['nominative' => 'rote', 'dative' => 'roten', 'genitive' => 'roten'],
                'en' => ['nominative' => 'red', 'dative' => 'red', 'genitive' => 'red'],
            ],
            'gruen' => [
                'de' => ['nominative' => 'grüne', 'dative' => 'grünen', 'genitive' => 'grünen'],
                'en' => ['nominative' => 'green', 'dative' => 'green', 'genitive' => 'green'],
            ],
            'weiss' => [
                'de' => ['nominative' => 'weiße', 'dative' => 'weißen', 'genitive' => 'weißen'],
                'en' => ['nominative' => 'white', 'dative' => 'white', 'genitive' => 'white'],
            ],
            'gelb' => [
                'de' => ['nominative' => 'gelbe', 'dative' => 'gelben', 'genitive' => 'gelben'],
                'en' => ['nominative' => 'yellow', 'dative' => 'yellow', 'genitive' => 'yellow'],
            ],
            'blau' => [
                'de' => ['nominative' => 'blaue', 'dative' => 'blauen', 'genitive' => 'blauen'],
                'en' => ['nominative' => 'blue', 'dative' => 'blue', 'genitive' => 'blue'],
            ],
        ],
        'animals' => [
            // 'fisch' wird nicht getauscht, damit die Ziel-Frage gleich bleibt
            'hund'  => ['de_akk' => 'einen Hund',  'en_akk' => 'a dog'],
            'vogel' => ['de_akk' => 'einen Vogel', 'en_akk' => 'a bird'],
            'katze' => ['de_akk' => 'eine Katze',  'en_akk' => 'a cat'],
            'pferd' => ['de_akk' => 'ein Pferd',   'en_akk' => 'a horse'],
        ],
        'drinks' => [
            'wein'   => ['de' => 'Wein',   'en' => 'wine'],
            'kaffe'  => ['de' => 'Kaffee', 'en' => 'coffee'],
            'milch'  => ['de' => 'Milch',  'en' => 'milk'],
            'bier'   => ['de' => 'Bier',   'en' => 'beer'],
            'wasser' => ['de' => 'Wasser', 'en' => 'water'],
        ],
        'sports' => [
            'ringen' => [
                'de_nom'  => 'Der Ringer',
                'de_rel'  => 'Die Person, die gerne ringt',
                'de_dat'  => 'dem Ringer',
                'de_pred' => 'ist ein Fan des Ringsports',
                'de_verb' => 'liebt das Ringen',
                'en_nom'  => 'The wrestler',
                'en_rel'  => 'The person who enjoys wrestling',
                'en_dat'  => 'the wrestler',
                'en_pred' => 'enjoys wrestling',
                'en_verb' => 'loves wrestling',
            ],
            'laufen' => [
                'de_nom'  => 'Der Läufer',
                'de_rel'  => 'Die Person, die gerne läuft',
                'de_dat'  => 'dem, der Laufen geht',
                'de_pred' => 'ist ein Fan des Laufsports',
                'de_verb' => 'liebt das Laufen',
                'en_nom'  => 'The runner',
                'en_rel'  => 'The person who enjoys running',
                'en_dat'  => 'the runner',
                'en_pred' => 'enjoys running',
                'en_verb' => 'loves running',
            ],
            'fussball' => [
                'de_nom'  => 'Der Fussball-Spieler',
                'de_rel'  => 'Die Person, die gerne Fussball spielt',
                'de_dat'  => 'dem Fussball-Spieler',
                'de_pred' => 'ist ein Fan des Fussballsports',
                'de_verb' => 'liebt das Fussballspielen',
                'en_nom'  => 'The football player',
                'en_rel'  => 'The person who enjoys playing football',
                'en_dat'  => 'the football player',
                'en_pred' => 'enjoys playing football',
                'en_verb' => 'loves football',
            ],
            'rudern' => [
                'de_nom'  => 'Der Ruder-Fan',
                'de_rel'  => 'Die Person, die gerne rudert',
                'de_dat'  => 'dem Ruder-Fan',
                'de_pred' => 'ist ein Fan des Rudersports',
                'de_verb' => 'liebt das Rudern',
                'en_nom'  => 'The rowing enthusiast',
                'en_rel'  => 'The person who enjoys rowing',
                'en_dat'  => 'the rowing enthusiast',
                'en_pred' => 'enjoys rowing',
                'en_verb' => 'loves rowing',
            ],
            'turnen' => [
                'de_nom'  => 'Der Turner',
                'de_rel'  => 'Die Person, die gerne turnt',
                'de_dat'  => 'dem Turner',
                'de_pred' => 'ist ein Fan des Turnsports',
                'de_verb' => 'liebt das Turnen',
                'en_nom'  => 'The gymnast',
                'en_rel'  => 'The person who enjoys gymnastics',
                'en_dat'  => 'the gymnast',
                'en_pred' => 'enjoys gymnastics',
                'en_verb' => 'loves gymnastics',
            ],
        ],
    ]
];
