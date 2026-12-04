<?php

declare(strict_types=1);

return [
    'shared' => [
        'de' => [
            'landing' => [
                'buttons' => [
                    'start' => 'Spiel starten',
                ],
                'pageTitle' => 'NetCoDev / Einstein Rätsel',
                'title' => 'Das Einsteinrätsel',
                'legend' => 'Die Legende erzählt, daß angeblich Albert Einstein dieses Rätsel im letzten Jahrhundert verfasste. Gerüchten zur Folge soll er behauptet haben, dass 98% der Weltbevölkerung nicht in der Lage seien, es zu lösen.',
                'challenge' => 'Gehörst du zu den zwei Prozent?',
                'motivation' => [
                    'title' => 'Du willst das Rätsel lösen?',
                    'lead' => 'Du bist vollkommen entspannt? Dann wage den nächsten Schritt!',
                    'description' => 'Mit Gelassenheit kommst du zum Ziel, lerne deine Enttäuschung und deinen Selbstzweifel zu beherrschen. Halte ein Handtuch* bereit und in Reichweite.',
                    'towelNote' => '*Nein, du must nicht per Anhalter in irgendein Universum, das Handtuch ist für deine Tränen.',
                    'tipsLead' => 'Lies die Spieletipps!',
                    'tipsDescription' => 'Die Spieltipps helfen dir die gute Laune zu behalten, sie sind deine logischen Bausteine zum Erfolg!',
                ],
                'rules' => [
                    'title' => 'So funktioniert das Spiel',
                    'goalTitle' => 'Des Rätsels Lösung!',
                    'goal' => 'Finde heraus, welches Haus den <strong>Fisch</strong> als Haustier hat.',
                    'iconsTitle' => 'Die Spieleicons',
                    'categoriesIntro' => 'Es gibt fünf Kategorien mit jeweils fünf Eigenschaften:',
                    'categories' => [
                        'color' => '- Farbe (color)',
                        'animal' => '- Haustier (animal)',
                        'sport' => '- Sport (sport)',
                        'country' => '- Nationalität (flag)',
                        'drink' => '- Getränk (drink)',
                    ],
                    'assign' => 'Wenn du ein Icon in ein Haus setzen möchtest, dann fahre mit deiner Mouse über das Icon und halte die linke Mousetaste gedrückt, ziehe das Icon in den Bereich des von dir gewählten Haus und lass die linke Mousetaste los. Das Icon springt dann automatisch an die richtige Stelle im Haus.',
                    'replace' => 'Wenn du das Icon in einem Haus ändern möchtest, dann ziehe das neue Icon einfach über das Haus und lass das Icon los. Wenn sich schon ein anderes Icon derselben Kategorie in diesem Haus befindet, dann springt dieses Icon wieder zurück in seine Startposition.',
                    'remove' => 'Entferne ein Icon in einem Haus, indem du es einfach außerhalb des Bereichs der Häuser ziehst und es dann losläßt. Das Icon spring automatisch zu seiner Startpostion im Auswahlfeld.',
                ],
                'tips' => [
                    'title' => 'Die Spiel-Tipps',
                    'reminder' => 'Du findest diese Tipps auch im Spielbereich, du musst sie dir jetzt nicht merken!',
                ],
                'gameHelp' => [
                    'title' => 'Die Spielhilfe',
                    'description' => 'Du kannst für die Lösung des Rätsels auch die Spielhilfe nutzen. Sie zeigt dir an, wenn du ein Icon nicht im richtigen Haus platziert hast. Leider kommst du dann aber nicht in die Hall of Fame, wenn du mit der Spielhilfe das Rätsel löst.<br>Sobald du die Spielhilfe einschaltest, ist diese Regelung gültig, auch wenn du sie danach wieder deaktivierst.',

                ],
                'privacy' => [
                    'title' => 'Datenschutzhinweis zum Spielstart',
                    'description' => 'Beim Aufruf der Seite wird eine technisch notwendige Session gestartet. Mit Klick auf „Spiel starten“ beginnst du eine Spielrunde. Dafür verarbeiten wir die Rätselvariante sowie, ob du die Spielhilfe verwendest und das Rätsel löst. Der Webhoster verarbeitet außerdem technische Verbindungsdaten; Web-Log-Dateien werden laut Anbieter etwa 21 Tage gespeichert.',
                    'link' => 'Mehr dazu in der Datenschutzerklärung.',
                ],
                'ready' => [
                    'title' => 'Und jetzt viel Spaß!',
                    'description' => 'Wenn du bereit bist dann klicke unten auf "Spiel starten"!',
                ],
            ],
            'game' => [
                'buttons' => [
                    'start' => 'Start',
                    'stop' => 'Beenden',
                ],
                'instructions' => [
                    'goal' => [
                        'title' => 'Wie löse ich das Rätsel?',
                        'text' => 'Finden Sie heraus, zu welchem Haus der Fisch gehört. Mit einem Klick auf START bekommen Sie die für die Lösung benötigten Tipps.',
                    ],
                    'assign' => [
                        'title' => 'Wie fülle ich ein Haus?',
                        'text' => 'Ziehen Sie ein Spiele-Icon zu dem Haus, in das Sie es setzen möchten. Lassen Sie das Spiele-Icon dann los und es springt von selbst an die für es vorgesehene Stelle im Haus.',
                    ],
                    'check' => [
                        'title' => 'Wie prüfe ich das Ergebnis?',
                        'text' => 'Wenn alle Icons in den Häusern sind, wird das Ergebnis automatisch geprüft.',
                    ],
                    'restart' => [
                        'title' => 'Wie starte ich das Spiel neu?',
                        'text' => 'Mit einem Klick auf BEENDEN werden alle gesetzten Icons aus den Häusern entfernt.',
                    ],
                    'gameHelp' => [
                        'title' => 'Die Spielhilfe',
                        'text' => 'Du kannst für die Lösung des Rätsels auch die Spielhilfe nutzen. Sie zeigt dir an, wenn du ein Icon nicht im richtigen Haus platziert hast.<br>Leider kommst du dann aber nicht in die Hall of Fame, wenn du mit der Spielhilfe das Rätsel löst. Sobald du die Spielhilfe einschaltest, ist diese Regelung gültig, auch wenn du sie danach wieder deaktivierst.',
                    ],
                ],
                'help' => [
                    'title' => 'Spielhilfe',
                    'errorCountLabel' => 'Fehleranzahl:',
                    'stop' => 'Hilfe beenden',
                ],
                'categories' => [
                    'country' => 'Nationalität',
                    'color' => 'Farbe',
                    'animal' => 'Haustier',
                    'drink' => 'Getränk',
                    'sport' => 'Sport',
                ],
                'items' => [
                    'norwegen' => 'Norwegen',
                    'daenemark' => 'Dänemark',
                    'england' => 'England',
                    'deutschland' => 'Deutschland',
                    'italien' => 'Italien',
                    'gelb' => 'Gelb',
                    'blau' => 'Blau',
                    'rot' => 'Rot',
                    'gruen' => 'Grün',
                    'weiss' => 'Weiß',
                    'katze' => 'Katze',
                    'pferd' => 'Pferd',
                    'vogel' => 'Vogel',
                    'fisch' => 'Fisch',
                    'hund' => 'Hund',
                    'wasser' => 'Wasser',
                    'wein' => 'Wein',
                    'milch' => 'Milch',
                    'kaffe' => 'Kaffee',
                    'bier' => 'Bier',
                    'laufen' => 'Laufen',
                    'fussball' => 'Fußball',
                    'ringen' => 'Ringen',
                    'turnen' => 'Turnen',
                    'rudern' => 'Rudern',
                ],
                'dialog' => [
                    'reassurance' => 'Das macht nichts!',
                    'description' => 'Angeblich meinte Einstein mit „nicht lösen“, dass nur 2% der Weltbevölkerung nicht aufgeben. Sie werden das Rätsel lösen, indem sie aus ihren Fehlern lernen!',
                    'retry' => 'Ich versuche es nochmal!',
                    'solvedWithHelp' => [
                        'heading' => 'Du hast das Rätsel gelöst!',
                        'description' => 'Du hast das Rätsel gelöst, aber dabei die Spielhilfe benutzt. Um in die <b>Hall of Fame</b> aufgenommen zu werden, musst du es jetzt noch einmal ohne Spielhilfe lösen. Du schaffst das!',
                    ],
                    'errorCount' => [
                        'one' => 'Du hast {count} Fehler gemacht.',
                        'other' => 'Du hast {count} Fehler gemacht.',
                    ],
                ],
            ],
            'common' => [
                'brand' => 'NetCoDev :: Einsteinrätsel',
                'languages' => [
                    'de' => 'Deutsch',
                    'en' => 'English',
                ],
                'footer' => [
                    'projectDescription' => 'Dieses Spiel ist eine LearningByDoing-Applikation von',
                    'idea' => ', die Idee dazu basiert auf einem Wochenende ohne Schlaf, dem Hang die Javascriptwelt zu erforschen und dem gnadenlosen Willen, bei der Umsetzung alle erdenklichen Fehler zu machen und daraus zu lernen.',
                    'history' => 'Die erste Version wurde 2002 ohne OOP oder die heute beliebten Javascriptlibarys geschrieben, also kein JQuery oder Prototype als Hilfsmittel für die Umsetzung des Javascriptcodes. Danach verstaubte das Spiel und 2021 erwachte der Gedanke, den Code mit OOP umzusetzen, dabei mit dem aktuellen Javascriptstandard zu arbeiten und nach wie vor auf neue bekannten Errungenschaften wie Bootstrap, Vue, React oder Angular zu verzichten.',
                    'sourceLabel' => 'Hier findest du den Quellcode :',
                    'shortDescription' => 'Dieses Spiel ist eine LearningByDoing-Applikation von:',
                    'privacy' => 'Datenschutz',
                ],
            ],
            'registration' => [
                'title' => 'Gratulation',
                'congratulations' => 'Du darfst ab jetzt offiziell den Titel "Einsteinrätsellöser" tragen.',
                'invitation' => 'Verewige dich in der Einsteinrätsel-Hall-of-Fame',
                'fields' => [
                    'email' => [
                        'label' => 'Deine Emailadresse',
                        'hint' => '(nicht öffentlich sichtbar)',
                    ],
                    'name' => [
                        'label' => 'Dein Spielername',
                        'hint' => '(muss nicht dein echter Name sein)',
                    ],
                ],
                'buttons' => [
                    'save' => 'Speichern',
                    'hallOfFame' => 'zur Hall of Fame',
                ],
                'messages' => [
                    'required' => 'Alle Felder benötigen einen Eintrag.',
                    'success' => 'Du wurdest erfolgreich in die Hall of Fame aufgenommen.',
                    'invalid' => 'Deine Daten sind nicht korrekt.',
                    'saveFailed' => 'Die Daten konnten nicht gespeichert werden.',
                    'notEligible' => 'Diese Spielrunde ist nicht für die Hall of Fame zugelassen.',
                    'requestFailed' => 'Die Anfrage konnte nicht abgeschlossen werden. Bitte versuche es erneut.',
                    'listFailed' => 'Die Hall of Fame konnte nicht geladen werden. Bitte lade die Seite erneut.',
                ],
            ],
            'hallOfFame' => [
                'pageTitle' => 'Hall of Fame / Einsteinrätsel',
                'title' => 'Einsteinrätsel Hall of Fame',
                'columns' => [
                    'name' => 'Name',
                    'date' => 'Datum',
                ],
            ],
        ],
        'en' => [
            'landing' => [
                'buttons' => [
                    'start' => 'Start game',
                ],
                'pageTitle' => 'NetCoDev / Einstein Puzzle',
                'title' => 'Einstein\'s Puzzle',
                'legend' => 'Legend has it that Albert Einstein devised this puzzle in the last century. He is said to have claimed that 98% of the world\'s population would be unable to solve it.',
                'challenge' => 'Are you among the two percent?',
                'motivation' => [
                    'title' => 'Want to solve the puzzle?',
                    'lead' => 'Feeling completely relaxed? Then take the next step!',
                    'description' => 'Stay calm to reach your goal, and learn to manage frustration and self-doubt. Keep a towel* within reach.',
                    'towelNote' => '*No, you do not need to hitchhike across the universe. The towel is for your tears.',
                    'tipsLead' => 'Read the clues!',
                    'tipsDescription' => 'The clues help you stay cheerful: they are your logical building blocks for success!',
                ],
                'rules' => [
                    'title' => 'How to play',
                    'goalTitle' => 'Your goal',
                    'goal' => 'Find out which house has the <strong>fish</strong> as a pet.',
                    'iconsTitle' => 'The game icons',
                    'categoriesIntro' => 'There are five categories, each with five attributes:',
                    'categories' => [
                        'color' => '- Colour (color)',
                        'animal' => '- Pet (animal)',
                        'sport' => '- Sport (sport)',
                        'country' => '- Nationality (flag)',
                        'drink' => '- Drink (drink)',
                    ],
                    'assign' => 'To place an icon in a house, move the pointer over the icon and hold down the left mouse button. Drag the icon into your chosen house and release the button. The icon automatically snaps into its designated position.',
                    'replace' => 'To replace an icon in a house, simply drag the new icon onto the house and release it. If another icon of the same category is already there, it returns to its starting position.',
                    'remove' => 'To remove an icon from a house, drag it outside the houses and release it. The icon returns to its starting position in the selection area.',
                ],
                'tips' => [
                    'title' => 'The clues',
                    'reminder' => 'You can also find these clues in the game, so you do not need to memorise them now!',
                ],
                'gameHelp' => [
                    'title' => 'The Game Aid',
                    'description' => 'You can also use the in-game hint feature to help solve the puzzle. It will let you know if you have placed an icon in the wrong house.<br>However, please note that if you use the hint feature to solve the puzzle, you will not be able to enter the Hall of Fame.<br>As soon as you enable the game aid, this rule comes into effect—even if you subsequently disable it again.',
                ],
                'privacy' => [
                    'title' => 'Privacy information for starting the game',
                    'description' => 'A technically necessary session is started when you open the page. Clicking “Start game” begins a game attempt. To run the game, we process the puzzle variant and whether you use the game aid and solve the puzzle. The web host also processes technical connection data; according to netcodev, web log files are retained for approximately 21 days.',
                    'link' => 'Read more in the privacy notice.',
                ],
                'ready' => [
                    'title' => 'Have fun!',
                    'description' => 'When you are ready, click "Start game" below!',
                ],
            ],
            'game' => [
                'buttons' => [
                    'start' => 'Start',
                    'stop' => 'End game',
                ],
                'instructions' => [
                    'goal' => [
                        'title' => 'How do I solve the puzzle?',
                        'text' => 'Find out which house has the fish. Click START to see the clues needed to solve the puzzle.',
                    ],
                    'assign' => [
                        'title' => 'How do I fill a house?',
                        'text' => 'Drag a game icon onto the house where you want to place it. Release the icon and it will snap into its designated position.',
                    ],
                    'check' => [
                        'title' => 'How do I check my solution?',
                        'text' => 'Your solution is checked automatically when all icons have been placed in the houses.',
                    ],
                    'restart' => [
                        'title' => 'How do I restart the game?',
                        'text' => 'Click END GAME to remove all placed icons from the houses.',
                    ],
                    'gameHelp' => [
                        'title' => 'The Game Aid',
                        'text' => 'You can also use the in-game hint feature to help solve the puzzle. It will let you know if you have placed an icon in the wrong house.<br>However, please note that if you use the hint feature to solve the puzzle, you will not be able to enter the Hall of Fame.<br>As soon as you enable the game aid, this rule comes into effect—even if you subsequently disable it again.',
                    ],
                ],
                'help' => [
                    'title' => 'Game help',
                    'errorCountLabel' => 'Errors:',
                    'stop' => 'Stop help',
                ],
                'categories' => [
                    'country' => 'Nationality',
                    'color' => 'Colour',
                    'animal' => 'Pet',
                    'drink' => 'Drink',
                    'sport' => 'Sport',
                ],
                'items' => [
                    'norwegen' => 'Norway',
                    'daenemark' => 'Denmark',
                    'england' => 'England',
                    'deutschland' => 'Germany',
                    'italien' => 'Italy',
                    'gelb' => 'Yellow',
                    'blau' => 'Blue',
                    'rot' => 'Red',
                    'gruen' => 'Green',
                    'weiss' => 'White',
                    'katze' => 'Cat',
                    'pferd' => 'Horse',
                    'vogel' => 'Bird',
                    'fisch' => 'Fish',
                    'hund' => 'Dog',
                    'wasser' => 'Water',
                    'wein' => 'Wine',
                    'milch' => 'Milk',
                    'kaffe' => 'Coffee',
                    'bier' => 'Beer',
                    'laufen' => 'Running',
                    'fussball' => 'Football',
                    'ringen' => 'Wrestling',
                    'turnen' => 'Gymnastics',
                    'rudern' => 'Rowing',
                ],
                'dialog' => [
                    'reassurance' => 'That’s OK!',
                    'description' => 'Perhaps Einstein meant that only 2% of the world’s population would not give up. They will solve the puzzle by learning from their mistakes!',
                    'retry' => 'I’ll try again!',
                    'solvedWithHelp' => [
                        'heading' => 'You solved the puzzle!',
                        'description' => 'You have solved the puzzle, but you used a hint to do so. To be added to the <b>Hall of Fame</b>, you must now solve it again without any hints. You can do it!',
                    ],
                    'errorCount' => [
                        'one' => 'You made {count} mistake.',
                        'other' => 'You made {count} mistakes.',
                    ],
                ],
            ],
            'common' => [
                'brand' => 'NetCoDev :: Einstein Puzzle',
                'languages' => [
                    'de' => 'Deutsch',
                    'en' => 'English',
                ],
                'footer' => [
                    'projectDescription' => 'This game is a learning-by-doing application by',
                    'idea' => ', inspired by a sleepless weekend, a desire to explore JavaScript, and a determination to make every possible mistake during development and learn from it.',
                    'history' => 'The first version was written in 2002 without OOP or JavaScript libraries such as jQuery or Prototype. The game then gathered dust until 2021, when the idea arose to rebuild it with OOP and modern JavaScript, still without frameworks such as Bootstrap, Vue, React or Angular.',
                    'sourceLabel' => 'Find the source code here:',
                    'shortDescription' => 'This game is a learning-by-doing application by:',
                    'privacy' => 'Privacy',
                ],
            ],
            'registration' => [
                'title' => 'Congratulations',
                'congratulations' => 'You may now officially call yourself an "Einstein puzzle solver".',
                'invitation' => 'Join the Einstein Puzzle Hall of Fame',
                'fields' => [
                    'email' => [
                        'label' => 'Your email address',
                        'hint' => '(not publicly visible)',
                    ],
                    'name' => [
                        'label' => 'Your player name',
                        'hint' => '(does not have to be your real name)',
                    ],
                ],
                'buttons' => [
                    'save' => 'Save',
                    'hallOfFame' => 'Go to the Hall of Fame',
                ],
                'messages' => [
                    'required' => 'Please fill in all fields.',
                    'success' => 'You have been added to the Hall of Fame.',
                    'invalid' => 'Your details are not valid.',
                    'saveFailed' => 'Your details could not be saved.',
                    'notEligible' => 'This game attempt is not eligible for the Hall of Fame.',
                    'requestFailed' => 'The request could not be completed. Please try again.',
                    'listFailed' => 'The Hall of Fame could not be loaded. Please reload the page.',
                ],
            ],
            'hallOfFame' => [
                'pageTitle' => 'Hall of Fame / Einstein Puzzle',
                'title' => 'Einstein Puzzle Hall of Fame',
                'columns' => [
                    'name' => 'Name',
                    'date' => 'Date',
                ],
            ],
        ],
    ],
];
