<?php

// Holistonomy (HolistonomyController, App\Support\Dominoes): 26 chains of the economy as dominoes. Each chain has
// its name and when it happened, five dominoes and two other endings (what falls | why, in one short sentence), and
// one that doesn't fall.
return [
    'name' => 'Holistonomie',
    'sub' => 'Der Dominoeffekt der Wirtschaft',
    'lead' => 'In der Wirtschaft hängt alles zusammen: Eine Veränderung löst die nächste aus.',
    'word' => 'Holistisch + Ökonomie: das Ganze sehen, nicht nur ein Teil.',
    'parts' => [
        'world' => 'Die Welt',
        'firms' => 'Firmen und Erfindungen',
        'choose' => 'Gut entscheiden',
        'future' => 'Langfristig denken',
        'city' => 'Zusammenleben',
    ],
    'pick' => 'Wähle ein Thema: Du siehst eine Veränderung und was sie auslöst.',
    'found' => ':n von :all Ketten entdeckt',
    'groups' => [
        'food' => 'Essen und Landwirtschaft',
        'energy' => 'Energie und Verkehr',
        'tech' => 'Technik und Mode',
        'money' => 'Geld und Regierung',
        'mining' => 'Bergbau',
    ],
    'next' => 'Was löst das aus?',
    'yes' => 'Ja!',
    'later' => 'Das passiert auch, aber später. Was kommt zuerst?',
    'side' => 'Gut gesehen! Das passiert auch.',
    'no' => 'Nein, das passiert nicht. Lies noch einmal den letzten Dominostein.',
    'done' => 'Die Kette ist vollständig!',
    'path' => 'Es begann mit „:a“ und endete mit „:b“.',
    'more' => 'Das passiert auch',
    'again' => 'Noch einmal spielen',
    'other' => 'Etwas anderes wählen',
    'case' => 'Der Detektiv',
    'case_text' => 'Das sind die letzten zwei Folgen. Womit hat alles angefangen?',
    'case_yes' => 'Fall gelöst! Hier hat es angefangen.',
    'case_no' => 'Nein, das war es nicht. Versuch es noch einmal.',
    'case_see' => 'Die Kette ansehen',
    'case_new' => 'Ein neuer Fall',
    'real' => 'Die meisten dieser Ketten sind wirklich passiert.',
    'chains' => [
        'gas' => [
            'name' => 'Gas', 'when' => 'Europa, 2021–2022',
            'falls' => [
                ['Das Gas wird knapp', 'Es kommt weniger Gas aus dem Ausland.'],
                ['Dünger wird teurer', 'Er wird mit Gas hergestellt.'],
                ['Die Landwirte düngen weniger', 'Er ist ihnen zu teuer.'],
                ['Es wächst weniger Mais und Weizen', 'Pflanzen brauchen diese Nahrung.'],
                ['Brot und Fleisch werden teurer', 'Aus Weizen wird Brot, und Mais ernährt die Tiere.'],
            ],
            'also' => [
                ['Der Limo fehlt die Kohlensäure', 'Das CO₂ kommt aus den Düngerfabriken.'],
                ['Es wird mehr Soja angebaut', 'Soja braucht diesen Dünger kaum.'],
            ],
            'stays' => 'Brot wird billiger',
        ],
        'coffee' => [
            'name' => 'Kaffee', 'when' => 'Brasilien, Juli 2021',
            'falls' => [
                ['Frost schädigt die Kaffeepflanzen', 'Kaffee verträgt kein Eis.'],
                ['Im nächsten Jahr gibt es weniger Kaffee', 'Eine beschädigte Pflanze braucht Jahre, um sich zu erholen.'],
                ['Kaffeebohnen werden teurer', 'Alle wollen gleich viel Kaffee, aber es gibt weniger.'],
                ['Deine Tasse Kaffee kostet mehr', 'Das Café muss die Bohnen kaufen.'],
                ['Manche steigen auf Tee um', 'Wird etwas teurer, suchen wir etwas anderes.'],
            ],
            'also' => [
                ['Andere Kaffeeländer verdienen mehr', 'Sie verkaufen zum neuen, höheren Preis.'],
                ['Gleicher Preis, weniger Kaffee in der Packung', 'Dieser Trick heißt Shrinkflation.'],
            ],
            'stays' => 'Cafés verschenken den Kaffee',
        ],
        'cocoa' => [
            'name' => 'Kakao', 'when' => 'Westafrika, 2023–2024',
            'falls' => [
                ['Regen und eine Krankheit treffen die Kakaobäume', 'Der meiste Kakao der Welt wächst dort.'],
                ['Die Ernte ist viel kleiner', 'Kranke Bäume tragen weniger Früchte.'],
                ['Kakao erreicht einen Rekordpreis', 'Alle Schokoladenhersteller wollen das Wenige, das es gibt.'],
                ['Schokolade wird teurer', 'Kakao ist ihre wichtigste Zutat.'],
                ['Die Tafeln werden kleiner', 'Die Marken wollen den Preis nicht zu stark erhöhen.'],
            ],
            'also' => [
                ['Mehr Keks, weniger Kakao', 'Keks und Füllung sind billiger.'],
                ['Es werden mehr Kakaobäume gepflanzt', 'In einigen Jahren gibt es mehr Kakao.'],
            ],
            'stays' => 'Schokolade wird billiger',
        ],
        'eggs' => [
            'name' => 'Eier', 'when' => 'USA, 2022–2023',
            'falls' => [
                ['Die Vogelgrippe erreicht die Höfe', 'Wildvögel stecken die Hühner an.'],
                ['Es gibt Millionen Hühner weniger', 'Die Höfe müssen das Virus stoppen.'],
                ['Es gibt viel weniger Eier', 'Ein junges Huhn legt erst nach Monaten.'],
                ['Eier werden viel teurer', 'Fast alle kaufen sie weiter.'],
                ['Kuchen wird teurer', 'Bäckereien brauchen fast überall Eier.'],
            ],
            'also' => [
                ['Eier kommen aus anderen Ländern', 'Die eigenen reichen nicht.'],
                ['Man kauft mehr Bohnen und Hähnchen', 'Die Leute suchen anderes Eiweiß.'],
            ],
            'stays' => 'Omeletts werden billiger',
        ],
        'bees' => [
            'name' => 'Bienen', 'when' => 'Auf der ganzen Welt',
            'falls' => [
                ['Viele Bienen sterben', 'Pestizide, Milben und Krankheiten schaden ihnen.'],
                ['Weniger Blüten bekommen Pollen', 'Bienen tragen ihn von Blüte zu Blüte.'],
                ['Mandel- und Apfelbäume tragen weniger', 'Eine Blüte ohne Pollen wird keine Frucht.'],
                ['Mandeln und Äpfel werden teurer', 'Es gibt weniger für alle.'],
                ['Mandeldrink wird teurer', 'Er wird aus Mandeln gemacht.'],
            ],
            'also' => [
                ['Landwirte mieten Bienenstöcke', 'In Kalifornien bringen Lkw die Bienen zu den Mandelbäumen.'],
                ['Es gibt weniger Honig', 'Weniger Bienen machen weniger Honig.'],
            ],
            'stays' => 'Obst wird billiger',
        ],
        'oil' => [
            'name' => 'Erdöl', 'when' => 'Das ist schon oft passiert',
            'falls' => [
                ['Erdöl wird teurer', 'Die Förderländer pumpen weniger.'],
                ['Benzin wird teurer', 'Es wird aus Erdöl gemacht.'],
                ['Der Transport kostet mehr', 'Lkw, Schiffe und Flugzeuge verbrauchen Treibstoff.'],
                ['Fast alles wird etwas teurer', 'Was du kaufst, ist bis zum Laden gereist. Das ist Inflation.'],
                ['Die Zentralbank erhöht die Zinsen', 'Sie will die Inflation bremsen.'],
            ],
            'also' => [
                ['Mehr Leute fahren Bus', 'Das kostet weniger als das Auto.'],
                ['Flüge werden teurer', 'Flugzeuge fliegen mit Treibstoff aus Erdöl.'],
            ],
            'stays' => 'Pakete reisen kostenlos',
        ],
        'suez' => [
            'name' => "Container\u{AD}schiff", 'when' => 'Suezkanal, März 2021',
            'falls' => [
                ['Ein Riesenschiff blockiert den Kanal', 'Es steckt sechs Tage fest.'],
                ['Hunderte Schiffe warten', 'Der andere Weg führt um ganz Afrika herum.'],
                ['Alles kommt Wochen zu spät', 'Die Reise ist länger, und Container fehlen.'],
                ['In den Läden fehlen Möbel und Kleidung', 'Vieles kommt mit diesen Schiffen.'],
                ['Manche Preise steigen', 'Es gibt weniger zu verkaufen, und der Transport war teurer.'],
            ],
            'also' => [
                ['Einige Fabriken stehen still', 'Sie warten auf Teile.'],
                ['Reedereien verdienen mehr', 'Sie verlangen mehr für jeden Container.'],
            ],
            'stays' => 'Die Läden haben zu viel Spielzeug',
        ],
        'rhine' => [
            'name' => 'Fluss', 'when' => 'Deutschland, 2018 und 2022',
            'falls' => [
                ['Der Rhein führt sehr wenig Wasser', 'Der Sommer ist sehr trocken.'],
                ['Schiffe laden nur einen Teil', 'Voll beladen berühren sie den Grund.'],
                ['Der Treibstofftransport auf dem Fluss kostet mehr', 'Für die gleiche Ladung sind mehr Fahrten nötig.'],
                ['Benzin wird in Süddeutschland teurer', 'Dort kommt weniger Treibstoff an.'],
                ['Einige Fabriken stellen weniger her', 'Ihr Material kommt nicht rechtzeitig.'],
            ],
            'also' => [
                ['Güter fahren mit Zug und Lkw', 'Beide sind teurer als das Schiff.'],
                ['Kraftwerke erzeugen weniger Strom', 'Sie kühlen mit Flusswasser.'],
            ],
            'stays' => 'Die Schiffe fahren schneller',
        ],
        'lithium' => [
            'name' => 'Lithium', 'when' => 'Stell dir vor',
            'falls' => [
                ['Eine riesige Lithiummine wird entdeckt', 'Batterien brauchen dieses Metall.'],
                ['Jahre später wird Lithium billiger', 'Die Mine ist offen, und es gibt viel mehr.'],
                ['Batterien werden billiger', 'Lithium ist ein wichtiger Teil ihrer Kosten.'],
                ['Elektroautos werden billiger', 'Die Batterie ist eines ihrer teuersten Teile.'],
                ['Man kauft weniger Benzin', 'Mehr Leute fahren elektrisch.'],
            ],
            'also' => [
                ['Der Ort bei der Mine wächst', 'Arbeitsplätze und Straßen entstehen. Das Wasser braucht Schutz.'],
                ['Solarstrom auch in der Nacht', 'Batterien speichern ihn bis dahin.'],
            ],
            'stays' => 'Batterien werden teurer',
        ],
        'heat' => [
            'name' => 'Hitzewelle', 'when' => 'Ein sehr heißer Sommer',
            'falls' => [
                ['Eine Hitzewelle kommt', 'Wochenlang sehr heiße Tage.'],
                ['Alle schalten die Klimaanlage ein', 'In Wohnungen und Läden ist es zu heiß.'],
                ['Wir verbrauchen viel mehr Strom', 'Millionen Geräte laufen gleichzeitig.'],
                ['Strom wird zu Spitzenzeiten teurer', 'Teurere Kraftwerke müssen anlaufen.'],
                ['Einige Fabriken arbeiten langsamer', 'Zu diesem Preis lohnt es sich nicht.'],
            ],
            'also' => [
                ['Atomkraftwerke erzeugen weniger', 'Warme Flüsse kühlen sie schlecht (Frankreich, 2022).'],
                ['Ventilatoren und Eis sind ausverkauft', 'Alle wollen sich abkühlen.'],
            ],
            'stays' => 'Strom wird kostenlos',
        ],
        'chips' => [
            'name' => 'Chips', 'when' => 'Auf der ganzen Welt, 2021',
            'falls' => [
                ['Die beste Chipfabrik steht still', 'Ein Erdbeben oder ein Stromausfall genügt.'],
                ['Chips werden knapp', 'Fast niemand sonst kann sie herstellen.'],
                ['Es werden weniger neue Autos gebaut', 'In einem Auto stecken Hunderte Chips.'],
                ['Gebrauchtwagen werden teurer', 'Wer kein neues Auto findet, sucht ein gebrauchtes.'],
                ['Familien warten mit dem Autokauf', 'Autos sind teuer und kommen erst nach Monaten.'],
            ],
            'also' => [
                ['Konsolen werden teurer weiterverkauft', 'Es gibt weniger, als die Leute wollen.'],
                ['KI wird teurer', 'Ihre Rechenzentren brauchen diese Chips.'],
            ],
            'stays' => 'Es gibt zu viele neue Autos',
        ],
        'shares' => [
            'name' => 'Aktien', 'when' => 'Stell dir vor',
            'falls' => [
                ['Der Gründer einer Chipfirma geht', 'Er hielt alle Teams zusammen.'],
                ['Die Anleger bekommen Zweifel', 'Wer leitet die Firma jetzt?'],
                ['Die Aktien der Firma fallen', 'Der Kurs zeigt, was man von der Firma erwartet.'],
                ['Investmentfonds sind weniger wert', 'Ihnen gehört ein Teil der Firma.'],
                ['Manche Altersvorsorge schrumpft', 'Dieses Geld steckt in den Fonds.'],
            ],
            'also' => [
                ['Lieferanten verlangen schriftliche Verträge', 'Beim Gründer reichte ein Handschlag.'],
                ['Die Kunden der Firma entwickeln eigene Chips', 'Sie wollen nicht von ihr abhängen.'],
            ],
            'stays' => 'Die Aktien der Firma erreichen einen Rekord',
        ],
        'ai' => [
            'name' => 'Künstliche Intelligenz', 'when' => 'Jetzt',
            'falls' => [
                ['Eine KI schafft in Minuten die Arbeit von Tagen', 'Sie hat aus Millionen Texten gelernt.'],
                ['Firmen brauchen dafür weniger Leute', 'Die Maschine erledigt einen Teil.'],
                ['Firmen suchen Leute, die KI prüfen können', 'Sie macht Fehler.'],
                ['Mehr Menschen machen Kurse', 'Sie bereiten sich auf neue Arbeit vor.'],
                ['Neue Berufe entstehen', 'Jede neue Technik bringt welche mit.'],
            ],
            'also' => [
                ['Übersetzen kostet weniger', 'Es dauert viel weniger lang.'],
                ['Rechenzentren verbrauchen mehr Strom', 'Sie laufen Tag und Nacht.'],
            ],
            'stays' => 'Niemand muss mehr lernen',
        ],
        'trainers' => [
            'name' => 'Sneaker', 'when' => 'Auf deinem Handy',
            'falls' => [
                ['Ein Star trägt diese Sneaker', 'Millionen Menschen folgen ihm.'],
                ['Die Sneaker gehen viral', 'Soziale Medien verbreiten eine Mode in Tagen.'],
                ['Die Sneaker sind ausverkauft', 'Die Marke hat so viele gemacht wie immer.'],
                ['Sie werden zum doppelten Preis weiterverkauft', 'Mehr Leute wollen sie, als es Paare gibt.'],
                ['Die Marke stellt viel mehr her', 'Aber die Fabriken brauchen Monate.'],
            ],
            'also' => [
                ['Fälschungen und Betrug tauchen auf', 'Manche nutzen die Eile aus.'],
                ['Die Sneaker landen im Schlussverkauf', 'Die Mode ist vorbei, und es bleiben Paare übrig.'],
            ],
            'stays' => 'Die Marke verschenkt die Sneaker',
        ],
        'cotton' => [
            'name' => 'Baumwolle', 'when' => 'Wenn es nicht regnet',
            'falls' => [
                ['Dürre schadet der Baumwolle', 'Baumwolle braucht viel Wasser.'],
                ['Baumwolle wird teurer', 'Es gibt weniger davon.'],
                ['T-Shirts und Jeans werden teurer', 'Sie sind aus Baumwolle.'],
                ['Marken nehmen mehr Polyester', 'Es ist billiger und wächst nicht auf dem Feld.'],
                ['Man braucht mehr Erdöl', 'Polyester wird aus Erdöl gemacht.'],
            ],
            'also' => [
                ['Secondhand-Kleidung verkauft sich besser', 'Sie kostet weniger.'],
                ['Andere Länder pflanzen Baumwolle', 'In einem Jahr sinkt ihr Preis.'],
            ],
            'stays' => 'Jeans werden billiger',
        ],
        'rates' => [
            'name' => 'Zinsen', 'when' => 'Wenn die Preise zu schnell steigen',
            'falls' => [
                ['Die Zentralbank erhöht die Zinsen', 'Sie will die Inflation bremsen.'],
                ['Kredite und Hypotheken werden teurer', 'Banken verleihen Geld zu höheren Zinsen.'],
                ['Weniger Häuser und Autos werden verkauft', 'Die Raten sind für viele zu hoch.'],
                ['Es werden weniger Häuser gebaut', 'Baufirmen verkaufen weniger und stellen weniger Leute ein.'],
                ['Die Inflation geht zurück', 'Wird weniger ausgegeben, steigen die Preise langsamer.'],
            ],
            'also' => [
                ['Wer spart, bekommt mehr Zinsen', 'Die Bank zahlt mehr für das Geld.'],
                ['Die Währung wird stärker', 'Sie zieht Geld aus dem Ausland an.'],
            ],
            'stays' => 'Kredite werden billiger',
        ],
        'zed' => [
            'name' => 'Der Zed', 'when' => 'Zedland',
            'falls' => [
                ['Der Zed ist gegenüber anderen Währungen weniger wert', 'Zum Beispiel, weil die Zinsen sinken.'],
                ['Handys und Treibstoff aus dem Ausland kosten mehr', 'Man bezahlt sie in fremder Währung.'],
                ['Die Läden erhöhen den Preis dieser Produkte', 'Auch sie zahlen mehr dafür.'],
                ['Zedland wird für Touristen billiger', 'Für ihr Geld bekommen sie mehr Zeds.'],
                ['Hotels sind voll und stellen Leute ein', 'Es kommen mehr Touristen.'],
            ],
            'also' => [
                ['Zedland verkauft mehr ins Ausland', 'Dort sind seine Produkte billiger.'],
                ['Reisen ins Ausland kostet mehr', 'Dort bekommst du weniger für deine Zeds.'],
            ],
            'stays' => 'Handys aus dem Ausland werden billiger',
        ],
        'sugar' => [
            'name' => 'Limonaden', 'when' => 'Vereinigtes Königreich, 2018',
            'falls' => [
                ['Eine Steuer auf sehr süße Limonaden', 'Die Regierung will, dass man weniger Zucker isst und trinkt.'],
                ['Diese Getränke werden teurer', 'Der Hersteller schlägt die Steuer auf den Preis.'],
                ['Die Leute kaufen weniger Limonade', 'Wenn der Preis steigt, kaufen wir weniger.'],
                ['Hersteller nehmen Zucker heraus', 'Mit weniger Zucker zahlen sie die Steuer nicht.'],
                ['Die Leute nehmen weniger Zucker zu sich', 'In den gleichen Getränken steckt weniger.'],
            ],
            'also' => [
                ['Die Steuer bezahlt Sport an Schulen', 'Das Geld ist für alle.'],
                ['Wasser und zuckerfreie Getränke sind gefragter', 'Auf sie gibt es diese Steuer nicht.'],
            ],
            'stays' => 'Süße Limonaden werden billiger',
        ],
        'wage' => [
            'name' => "Mindest\u{AD}lohn", 'when' => 'In vielen Ländern',
            'falls' => [
                ['Der Mindestlohn steigt', 'Der niedrigste Lohn soll zum Leben reichen.'],
                ['Jeder Mitarbeiter kostet die Firma mehr', 'Wer den Mindestlohn bekam, verdient jetzt mehr.'],
                ['Manche Restaurants erhöhen die Preise', 'Die Gäste zahlen einen Teil der Kosten.'],
                ['Andere Restaurants stellen Bestellbildschirme auf', 'Sie brauchen weniger Leute für die gleiche Arbeit.'],
                ['Läden verkaufen mehr', 'Wer den Mindestlohn bekommt, kann mehr ausgeben.'],
            ],
            'also' => [
                ['Manche kleine Firma stellt weniger Leute ein', 'Sie kann nicht mehr zahlen.'],
                ['Die Leute wechseln seltener die Stelle', 'Sie sind mit ihrem Lohn zufriedener.'],
            ],
            'stays' => 'Firmen zahlen ihren Leuten weniger',
        ],
        'wheat' => [
            'name' => 'Weizen', 'when' => 'Ukraine, 2022',
            'falls' => [
                ['Der Krieg blockiert die Häfen', 'Der Weizen verließ das Land per Schiff.'],
                ['Viel weniger Weizen erreicht die Welt', 'Er kommt nicht aus dem Land.'],
                ['Weizen wird überall teurer', 'Viele Länder kauften ihn dort.'],
                ['Brot und Nudeln werden teurer', 'Sie werden aus Weizen gemacht.'],
                ['Manche Familien haben nicht genug zu essen', 'In armen Ländern kostet Essen fast ihr ganzes Geld.'],
            ],
            'also' => [
                ['Andere Weizenländer verdienen mehr', 'Sie verkaufen zum neuen, höheren Preis.'],
                ['Manche Regierungen helfen, das Brot zu bezahlen', 'Sie geben mehr aus ihrem Haushalt aus.'],
            ],
            'stays' => 'Nudeln werden billiger',
        ],
        'washers' => [
            'name' => 'Waschmaschinen', 'when' => 'USA, 2018',
            'falls' => [
                ['Ein Zoll auf ausländische Waschmaschinen', 'Ein Zoll ist eine Steuer auf Waren aus anderen Ländern.'],
                ['Ausländische Waschmaschinen werden teurer', 'Das Geschäft zahlt den Zoll und rechnet ihn in den Preis ein.'],
                ['Auch die im Land hergestellten werden teurer', 'Bei weniger Konkurrenz können ihre Hersteller mehr verlangen.'],
                ['Sogar Trockner werden teurer', 'Man verkauft sie zusammen mit Waschmaschinen.'],
                ['Jede neue Stelle kostet ein Vermögen', 'Rund 1.800 Stellen, und jede kostete die Käufer etwa 815.000 Dollar im Jahr.'],
            ],
            'also' => [
                ['Die Fabriken stellen Leute ein', 'Sie verkaufen mehr Maschinen aus dem eigenen Land.'],
                ['Der Staat nimmt mehr ein', 'Der Zoll wird an der Grenze bezahlt.'],
            ],
            'stays' => 'Waschmaschinen werden billiger',
        ],
        'copper' => [
            'name' => 'Kupfermine', 'when' => 'Panama, November 2023',
            'falls' => [
                ['Eine große Kupfermine schließt', 'Das Oberste Gericht sagt: Ihr Vertrag verstößt gegen die Verfassung.'],
                ['Tausende verlieren ihre Arbeit', 'Mine und Zulieferer gaben rund 40.000 Menschen Arbeit.'],
                ['Panama verkauft viel weniger an andere Länder', 'Die Mine machte 5 % der ganzen Wirtschaft aus.'],
                ['Das Land wird als Schuldner schlechter bewertet', 'Es kommen weniger Steuern herein, und die Geldgeber zweifeln mehr.'],
                ['Kredite werden für das Land teurer', 'Die Geldgeber verlangen mehr Zinsen.'],
            ],
            'also' => [
                ['Kupferhütten kämpfen um das Erz', 'Einige in China stellen weniger her (2024).'],
                ['Läden bei der Mine verkaufen weniger', 'Die Bergleute waren ihre Kunden.'],
            ],
            'stays' => 'Es kommen mehr Steuern herein',
        ],
        'strike' => [
            'name' => 'Streik im Bergwerk', 'when' => 'Chile, 2017',
            'falls' => [
                ['Streik in der größten Kupfermine der Welt', 'Arbeiter und Firma einigen sich nicht über den Lohn.'],
                ['Die Mine steht still', 'Niemand holt das Kupfer heraus.'],
                ['Kupfer wird teurer', 'Die Käufer haben Angst, dass es knapp wird.'],
                ['Chiles Wirtschaft wächst kaum noch', 'Kupfer ist das, was es am meisten ins Ausland verkauft.'],
                ['Firma und Beschäftigte verlieren Geld', 'Nach 43 Tagen geht es mit dem alten Vertrag weiter.'],
            ],
            'also' => [
                ['Der Preis sinkt bald wieder', 'In den Lagern lag viel Kupfer.'],
                ['Andere Kupferminen verdienen mehr', 'Sie verkaufen zum neuen, höheren Preis.'],
            ],
            'stays' => 'Die Mine arbeitet schneller',
        ],
        'iron' => [
            'name' => 'Eisen', 'when' => 'Brasilien, Januar 2019',
            'falls' => [
                ['Der Damm einer Eisenmine bricht', 'Mehr als 270 Menschen sterben. Es war eine billige, weniger sichere Bauart.'],
                ['Die Regierung verbietet solche Dämme', 'Die Firma muss mehrere Minen stilllegen.'],
                ['Viel weniger Eisenerz verlässt Brasilien', 'Die Firma war der größte Produzent der Welt.'],
                ['Eisenerz wird viel teurer', 'Von 70 auf mehr als 120 Dollar pro Tonne.'],
                ['Minen in Australien verdienen mehr', 'Sie verkaufen das gleiche Erz teurer.'],
            ],
            'also' => [
                ['Stahlwerke verdienen weniger', 'Ihr wichtigster Rohstoff kostet mehr.'],
                ['Die Firma zahlt für die Schäden', 'Rund 7 Milliarden Dollar (2021).'],
            ],
            'stays' => 'Eisenerz wird billiger',
        ],
        'ecar' => [
            'name' => "Elektro\u{AD}autos", 'when' => 'Auf der ganzen Welt, 2021–2023',
            'falls' => [
                ['Viel mehr Elektroautos werden verkauft', 'Viele Regierungen helfen beim Kauf.'],
                ['Batteriefabriken brauchen mehr Lithium', 'Eine neue Mine zu öffnen, dauert Jahre.'],
                ['Lithium kostet zehnmal so viel', 'Alle wollen das Wenige, das es gibt.'],
                ['Neue Minen öffnen', 'Bei diesem Preis bringt Lithium viel Geld.'],
                ['Der Lithiumpreis fällt um fast 90 %', 'Das ganze neue Lithium kommt gleichzeitig.'],
            ],
            'also' => [
                ['Batterien werden teurer', 'Zum ersten Mal seit 2010 (2022).'],
                ['Einige Minen schließen', 'Zu diesem Preis machen sie Verlust (2024).'],
            ],
            'stays' => 'Niemand will Lithium',
        ],
        'magnets' => [
            'name' => 'Magnete', 'when' => 'Schweden, Januar 2023',
            'falls' => [
                ['In Schweden werden Seltene Erden entdeckt', 'Daraus macht man Magnete für Elektroautos und Windräder.'],
                ['Die Mine braucht 10 bis 15 Jahre', 'Zuerst kommen Studien und Genehmigungen.'],
                ['Europa kauft weiter in China', 'China stellt mehr als 90 % dieser Magnete her.'],
                ['China verkauft viel weniger Magnete', 'Seit April 2025 braucht man eine Genehmigung.'],
                ['Einige Autofabriken stehen still', 'In jedem Auto stecken viele kleine Magnete.'],
            ],
            'also' => [
                ['Ein EU-Gesetz beschleunigt manche Minen', 'Ihre Genehmigung dauert rund zwei Jahre (2024).'],
                ['Neue Fabriken in Europa und den USA', 'Sie kosten mehr, hängen aber weniger von China ab.'],
            ],
            'stays' => 'Europa verkauft seine Magnete an China',
        ],
    ],
];
