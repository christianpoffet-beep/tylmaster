@extends('admin.layouts.app')

@section('title', 'Benutzeranleitung')

@section('content')
<div class="max-w-4xl" x-data="{ activeSection: window.location.hash?.replace('#', '') || '' }">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Benutzeranleitung</h2>
        <p class="text-sm text-gray-500 mt-1">Willkommen im TYL Admin Panel. Hier findest du eine Übersicht aller Funktionen.</p>
    </div>

    {{-- Inhaltsverzeichnis --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-3">Inhaltsverzeichnis</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-1">
            <a href="#dashboard" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">1. Dashboard</a>
            <a href="#kontakte" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">2. Kontakte</a>
            <a href="#organisationen" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">3. Organisationen</a>
            <a href="#dokumente" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">4. Dokumente</a>
            <a href="#projekte" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">5. Projekte</a>
            <a href="#aufgaben" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">6. Aufgaben</a>
            <a href="#vertraege" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">7. Verträge</a>
            <a href="#musik" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">8. Musik (Tracks & Releases)</a>
            <a href="#submissions" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">9. Submissions</a>
            <a href="#artwork" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">10. Logo & Artwork</a>
            <a href="#fotos" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">11. Fotos / Bilder</a>
            <a href="#finanzen" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">12. Finanzen (Rechnungen)</a>
            <a href="#buchhaltung" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">13. Buchhaltung</a>
            <a href="#kuenstlerabrechnungen" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">14. Rebeat-Matcher & Künstlerabrechnungen</a>
            <a href="#saldi" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">15. Saldi & Auszahlungen</a>
            <a href="#settings" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">16. Settings</a>
            <a href="#adresskreise" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">17. Kampagnen & Adresskreise</a>
            <a href="#darstellung" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">18. Darstellung (Dark Mode)</a>
            <a href="#navigation" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">19. Navigation</a>
            <a href="#benutzerverwaltung" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">20. Benutzerverwaltung</a>
            <a href="#content-planer" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 py-0.5">21. Content-Planer & Vorschau</a>
        </div>
    </div>

    <div class="space-y-6">

        {{-- 1. Dashboard --}}
        <div id="dashboard" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">1. Dashboard</h3>
            <p class="text-sm text-gray-600 mb-3">Das Dashboard ist die Startseite nach dem Login und bietet einen schnellen Überblick:</p>
            <ul class="text-sm text-gray-600 space-y-1.5 list-disc list-inside">
                <li><strong>Statistiken:</strong> Anzahl Kontakte, Organisationen, aktive Verträge, offene Rechnungen</li>
                <li><strong>Ablaufende Verträge:</strong> Verträge, die in den nächsten 30 Tagen auslaufen</li>
                <li><strong>Überfällige Rechnungen:</strong> Offene Rechnungen, deren Fälligkeitsdatum überschritten ist</li>
                <li><strong>Anstehende Aufgaben:</strong> Die nächsten offenen Aufgaben</li>
                <li><strong>Geburtstage:</strong> Kommende Geburtstage deiner Kontakte</li>
            </ul>
        </div>

        {{-- 2. Kontakte --}}
        <div id="kontakte" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">2. Kontakte</h3>
            <p class="text-sm text-gray-600 mb-3">Die zentrale Kontaktverwaltung für Personen (Artists, Labels, Venues, etc.).</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Neuen Kontakt erstellen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Klicke auf <strong>«Neuer Kontakt»</strong>. Pflichtfelder sind Vorname und Nachname. Optional kannst du Typen (z.B. Artist, Label), Tags, Adresse, Telefon, E-Mail, Geburtsdatum und Notizen erfassen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Typen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Jeder Kontakt kann mehrere Typen haben (z.B. Artist + Label). Die Typen werden unter <strong>Settings &rarr; Labels &rarr; Kont. Typ</strong> verwaltet.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Suche & Filter</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Nutze das Suchfeld für Namen und das Typ-Dropdown zum Filtern. Klicke auf Spaltenüberschriften zum Sortieren.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verknüpfungen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Kontakte können mit Organisationen, Verträgen, Projekten und Tracks verknüpft werden. Diese Verknüpfungen siehst du auf der Detailseite des Kontakts.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">IPI-Nummern (Interested Parties Information)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Pro Kontakt k&ouml;nnen mehrere IPI-Eintr&auml;ge mit Nummer und Name erfasst werden (Verwertungsgesellschaften-Pseudonyme wie &bdquo;DR GORTIS&ldquo;). In den Credits von Tracks, Artworks und Fotos tauchen diese IPI-Namen als eigene Treffer in der Suche auf &ndash; beim Ausw&auml;hlen wird der IPI-Name als Credit-Name angezeigt (statt des Kontaktnamens). So kannst Du denselben Kontakt unter seinem b&uuml;rgerlichen Namen UND unter einem IPI-Pseudonym in verschiedenen Credits nutzen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Neue Felder</h4>
                    <ul class="text-sm text-gray-600 list-disc list-inside mt-1 space-y-0.5">
                        <li><strong>Geschlecht:</strong> Männlich, Weiblich oder Nicht definiert</li>
                        <li><strong>Nationalität:</strong> Auswahl aus der Länderliste</li>
                        <li><strong>AHV-Nr.:</strong> Schweizer Sozialversicherungsnummer im Format 756.XXXX.XXXX.XX mit automatischer Eingabemaske und Validierung</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">PLZ-Autovervollständigung</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Bei allen PLZ-Feldern (Adresse und Bankadresse) wird der Ort automatisch ausgefüllt, wenn eine gültige Schweizer oder deutsche Postleitzahl eingegeben wird. Der Ort kann jederzeit manuell überschrieben werden.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Organisation zuordnen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Beim Erstellen oder Bearbeiten eines Kontakts kannst du über das Suchfeld Organisationen suchen und zuordnen. Klicke ins Feld, um alle verfügbaren Organisationen anzuzeigen, oder tippe einen Suchbegriff ein. Neue Organisationen können direkt inline erstellt werden.</p>
                </div>
            </div>
        </div>

        {{-- 3. Organisationen --}}
        <div id="organisationen" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">3. Organisationen</h3>
            <p class="text-sm text-gray-600 mb-3">Verwaltung von Firmen, Labels, Verlagen und anderen Organisationen.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Erstellen & Bearbeiten</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Erfasse den Organisationsnamen, Typ, Adresse und Kontaktdaten. Organisationstypen werden unter <strong>Settings &rarr; Labels &rarr; Org. Typen</strong> verwaltet.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Kontakte zuordnen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Organisationen können mit Kontakten verknüpft werden. Diese Zuordnung wird auch bei der Vertragspartei-Auswahl genutzt: Wählst du eine Organisation als Vertragspartei, werden dir deren Kontakte als Ansprechperson angeboten.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Schnellerstellung</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">An einigen Stellen (z.B. bei Rechnungen) kannst du direkt eine neue Organisation erstellen, ohne die aktuelle Seite zu verlassen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Rechtsform</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Jede Organisation kann eine Rechtsform haben: AG, GmbH, Verein, Stiftung, Einzelfirma, Ltd, LLP (UK) oder LLC.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Kataloge (Label)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Bei Organisationen vom Typ <strong>Label</strong> erscheint ein Feld «Kataloge», in dem Präfixe für Katalognummern hinterlegt werden können (z.B. TYL, ZEN). Diese stehen dann bei der Produkt-Erstellung als Dropdown zur Auswahl.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verknüpfungen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Beim Erstellen oder Bearbeiten einer Organisation kannst du über Suchfelder <strong>Kontakte</strong>, <strong>Projekte</strong>, <strong>Tracks</strong>, <strong>Produkte</strong> und <strong>Verträge</strong> suchen und zuordnen. Alle Auswahlen nutzen durchsuchbare Dropdowns mit Mehrfachauswahl.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">PLZ-Autovervollständigung</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Bei allen PLZ-Feldern wird der Ort automatisch ausgefüllt, wenn eine gültige Schweizer oder deutsche Postleitzahl eingegeben wird.</p>
                </div>
            </div>
        </div>

        {{-- 4. Dokumente --}}
        <div id="dokumente" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">4. Dokumente</h3>
            <p class="text-sm text-gray-600 mb-3">Das zentrale Dokumentenmanagement. Dokumente können an verschiedene Bereiche angehängt werden.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Upload</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Lade Dateien hoch und vergib eine Kategorie (z.B. Vertrag, Rechnung, Sonstiges). Füge optional eine Notiz hinzu.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verknüpfungen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Dokumente können mit Kontakten, Verträgen, Projekten, Tracks und Aufgaben verknüpft werden. Du siehst verknüpfte Dokumente jeweils auf der Detailseite des entsprechenden Objekts.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorschau & Download</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Klicke auf das Auge-Symbol oder den Dokumententitel, um eine Vorschau zu öffnen (für PDFs, Bilder, Audio und Video). Über den Download-Button kannst du die Datei herunterladen.</p>
                </div>
            </div>
        </div>

        {{-- 5. Projekte --}}
        <div id="projekte" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">5. Projekte</h3>
            <p class="text-sm text-gray-600 mb-3">Projekte bündeln zusammengehörige Aktivitäten (Releases, Events, Admin-Aufgaben).</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Projekttypen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Jedes Projekt hat einen Typ (z.B. Release, Event, Administration). Diese werden unter <strong>Settings &rarr; Labels &rarr; Projekt Typ</strong> verwaltet.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Status</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Projekte haben einen Status: <em>Planung</em>, <em>Aktiv</em>, <em>Abgeschlossen</em> oder <em>Abgebrochen</em>.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verknüpfungen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Projekte können mit Kontakten, Organisationen, Verträgen und Tracks verknüpft werden. Kontakte und Organisationen werden über Suchfelder mit Mehrfachauswahl zugeordnet. Neue Kontakte können direkt inline erstellt werden. Auf der Detailseite siehst du alle verknüpften Elemente und Aufgaben.</p>
                </div>
            </div>
        </div>

        {{-- 6. Aufgaben --}}
        <div id="aufgaben" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">6. Aufgaben</h3>
            <p class="text-sm text-gray-600 mb-3">Aufgaben helfen bei der Organisation von To-Dos, sowohl projektbezogen als auch allgemein.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Erstellen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Erstelle Aufgaben mit Titel, Beschreibung, Fälligkeitsdatum und Priorität. Optional kannst du sie einem Projekt zuordnen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Erledigen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Klicke auf die Checkbox, um eine Aufgabe als erledigt zu markieren. Erledigte Aufgaben werden durchgestrichen angezeigt.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Dokumente</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">An Aufgaben können Dokumente angehängt werden.</p>
                </div>
            </div>
        </div>

        {{-- 7. Verträge --}}
        <div id="vertraege" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">7. Verträge</h3>
            <p class="text-sm text-gray-600 mb-3">Verwaltung aller Verträge mit Parteien, Dokumenten und Status-Tracking.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorlagen nutzen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Beim Erstellen eines neuen Vertrags kannst du oben eine <strong>Vorlage</strong> wählen. Diese füllt automatisch Typ, Status, Bedingungen und Parteien aus. Vorlagen werden unter <strong>Settings &rarr; Vorlagen &rarr; Vertragsvorlagen</strong> verwaltet.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vertragsparteien</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Jeder Vertrag braucht mindestens 2 Parteien. Eine Partei kann eine Organisation (mit optionaler Ansprechperson) oder ein einzelner Kontakt sein. Jede Partei hat einen prozentualen Anteil &ndash; die Summe muss 100% ergeben.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vertrag aus einem Produkt</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Vertrag erstellen</strong> auf der Seite eines Produkts öffnet das Formular mit Tracks, Projekten, Territorium, Startdatum und Parteien. Parteien sind das eigene Label und jede Person, die bei der Band erfasst ist; der Künstleranteil der Vorlage wird gleichmässig auf sie verteilt. Bei einer Publishing-Vorlage stehen stattdessen die Komponist:innen und Texter:innen aus den Track-Credits. Du kannst alles vor dem Speichern anpassen und die Vorlage wechseln.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Konditionen und Platzhalter</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Kündigungsfrist, Abrechnungsdatum, Abrechnungsperiode, Auszahlungsgrenze und Gerichtsstand haben im Vertrag eigene Felder. Neue Verträge und Entwürfe starten mit dem Standard aus <strong>Settings &rarr; Vertragskonditionen</strong>, eine Vorlage kann davon abweichen. Ändert sich der Standard, bleiben gespeicherte Verträge, wie sie sind. In die Texte kommen die Werte über <strong>Platzhalter einfügen</strong> beim Textfeld; Frist, Daten und Betrag erscheinen in der Vertragssprache. Für einen eigenen Platzhalter wie <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">{album_budget}</code> erscheint automatisch ein Feld, sobald er in einem Text steht.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vertragsnummer</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Die Vertragsnummer wird automatisch generiert (Format: TYL-JJJJ-NNNN).</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Dokumente</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Lade das Vertragsdokument (PDF, Word, etc.) direkt beim Erstellen hoch. Weitere Dokumente können nachträglich hinzugefügt werden.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Status</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300"><em>Entwurf</em> &rarr; <em>Aktiv</em> &rarr; <em>Ausgelaufen</em> / <em>Gekündigt</em>. Ablaufende Verträge werden auf dem Dashboard angezeigt.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vertragstypen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Typen wie Label, Publishing, Management, Licensing etc. werden unter <strong>Settings &rarr; Labels &rarr; Vertragstypen</strong> verwaltet.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Zession (Vorschuss)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Optional kannst du eine Zession (Vorschuss) aktivieren. Dabei wird ein Betrag, eine W&auml;hrung (CHF/EUR/USD) und optionale Notizen erfasst. Die Zession stellt einen Vorschuss gegen zuk&uuml;nftige Einnahmen dar.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Territorium</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Lege fest, f&uuml;r welches Gebiet der Vertrag gilt. Aktiviere <strong>Weltweit</strong> oder w&auml;hle einzelne L&auml;nder aus. Preset-Buttons erm&ouml;glichen eine schnelle Auswahl g&auml;ngiger Regionen: Europa, USA, GSA (DACH), UK, Nordics und Benelux.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verg&uuml;tung & Rechte</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Definiere die Umsatzaufteilung pro Rechtetyp (Mechanical, Performance, Sync, Print, Grand, Neighbouring). F&uuml;r jeden Typ kann entweder eine prozentuale Aufteilung zwischen den Vertragsparteien oder ein benutzerdefinierter Text erfasst werden. 7 Preset-Vorlagen (Publishing, Label, Distribution, Management, Admin, Booking, Promotion) f&uuml;llen g&auml;ngige Konfigurationen automatisch aus.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">PDF-Export</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Auf der Vertragsdetailseite kannst du ein PDF mit allen Vertragsinformationen generieren und herunterladen.</p>
                </div>
            </div>
        </div>

        {{-- 8. Musik --}}
        <div id="musik" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">8. Musik (Tracks & Produkte)</h3>
            <p class="text-sm text-gray-600 mb-3">Verwaltung deines Musikkatalogs. Unter <strong>Musik</strong> findest du zwei Tabs: <strong>Tracks</strong> und <strong>Produkte</strong>.</p>

            <div class="space-y-4">
                {{-- TRACKS --}}
                <div class="border-l-2 border-blue-400 pl-4">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-100 mb-2">Tracks</h4>

                    <div class="space-y-2">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Grunddaten</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Titel (Pflichtfeld), Version (z.B. «Radio Edit», «Remix»), ISRC-Code, Status (Draft / Released / Archived), Genre und Dauer.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Audio</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Lade eine Audiodatei hoch (MP3, WAV, FLAC, AAC, M4A, OGG; max. 300 MB). Bitrate, Samplerate, Kanäle und Format werden automatisch ausgelesen. Die Datei kann direkt in der Detailansicht und in Listen abgespielt und über das Download-Symbol heruntergeladen werden.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Musik-Details</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">BPM, Tonart (z.B. Am, F#) und Sprache des Songtexts.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Verknüpfungen</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Jeder Track kann mit folgenden Elementen verknüpft werden:</p>
                            <ul class="list-disc list-inside text-sm text-gray-600 dark:text-gray-300 mt-1 space-y-0.5">
                                <li><strong>Band:</strong> Organisationen vom Typ «Band»</li>
                                <li><strong>Credits:</strong> Kontakte mit Rolle (z.B. Produzent, Mixing Engineer, Instrumentalist) und optionalem Instrument</li>
                                <li><strong>Label:</strong> Organisationen vom Typ «Label»</li>
                                <li><strong>Publisher:</strong> Organisationen vom Typ «Publishing»</li>
                                <li><strong>Produkte:</strong> Zuordnung zu einem oder mehreren Produkten mit Track-Nr., Disc-Nr. und Rolle (Main, Bonus Track, Hidden Track, Remix)</li>
                                <li><strong>Projekte</strong> und <strong>Verträge</strong> (jeweils mit durchsuchbarem Dropdown und Status-Filter)</li>
                            </ul>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Metadaten kopieren</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Auf der Detailseite eines Tracks kannst du über <strong>«Metadaten kopieren»</strong> ausgewählte Felder und Verknüpfungen (Band, Label, Publisher, Credits, Produkte, Projekte, Verträge) in die Zwischenablage kopieren. Beim Erstellen oder Bearbeiten eines anderen Tracks erscheint dann <strong>«Metadaten einfügen»</strong>, um die Daten zu übernehmen.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Listenansicht</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Suche nach Titel, ISRC, Version, Komponist oder Produzent. Filtere nach Status, Genre oder Produkt. Sortiere nach Titel, ISRC, BPM oder Status. Über die Checkboxen können mehrere Tracks markiert und per Sammelaktion (Status ändern, Genre setzen, Löschen) bearbeitet werden.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Detailansicht</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Zeigt alle Metadaten, den Audio-Player und aufklappbare Sektionen für Produkte (mit Albumcover, Produkttyp-Badges, Label, Katalognummer und Logos), Band, Credits, Label, Publisher, Projekte und Verträge.</p>
                        </div>
                    </div>
                </div>

                {{-- PRODUKTE --}}
                <div class="border-l-2 border-indigo-400 pl-4">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-100 mb-2">Produkte</h4>

                    <div class="space-y-2">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Grunddaten</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Titel (Pflichtfeld), Sprache des Titels, Katalognummer, EAN/UPC-Code, Veröffentlichungsdatum und Cover-Bild. Die <strong>Katalognummer</strong> kann automatisch generiert werden: wähle einen Katalog aus dem Dropdown (basierend auf den bei Label-Organisationen hinterlegten Katalogen), und die nächste freie Nummer wird eingetragen (z.B. TYL001). Beim Erstellen kann eine <strong>Produktvorlage</strong> geladen werden, die Release-Info vorausfüllt.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Produkttypen</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Wähle einen oder mehrere Typen über die <strong>Quick-Select-Buttons</strong> (Digital Album, CD, Vinyl 12&quot; etc.) oder durchsuche alle Typen per Suchfeld. Typen sind in Kategorien gruppiert: Musik, Video, Merchandise Kleidung, Accessoires und Premium. Je nach gewähltem Typ werden zusätzliche Musik-Felder ein- oder ausgeblendet.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Musik-Felder</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Bei Musik-Produkttypen erscheinen zusätzlich: Hauptkünstler, Label Name, Tracklist, Territory (weltweit oder einzelne Länder mit Preset-Vorlagen), Band, Credits, Label- und Publisher-Zuordnung.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Tracklist</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Verknüpfe Tracks mit dem Produkt und vergib Track-Nummern. Auf der Detailseite kann die Reihenfolge per <strong>Drag &amp; Drop</strong> geändert werden &ndash; die neue Reihenfolge wird automatisch gespeichert. Tracks mit Audio können direkt in der Liste abgespielt werden.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Artworks</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Verknüpfe ein oder mehrere Artworks und markiere eines als <strong>Haupt-Artwork</strong> (Stern-Symbol). Die Detailseite zeigt das Artwork-Bild, zugehörige Logos und Artwork-Credits (Fotograf, Designer etc.) an.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Physische Produkte</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Für physische Produkte: Grösse (B &times; H &times; T in cm), Gewicht (in g), Preis (CHF/EUR/USD/GBP) und Lagerbestand.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Weitere Verknüpfungen</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Projekte, Verträge und Beschreibung (Notizen) können ebenfalls zugeordnet werden.</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Aggregierte Informationen aus Tracks</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Die Produkt-Detailseite zeigt automatisch Daten aus den verknüpften Tracks an:</p>
                            <ul class="list-disc list-inside text-sm text-gray-600 dark:text-gray-300 mt-1 space-y-0.5">
                                <li><strong>Bands:</strong> Alle Bands aus den verknüpften Tracks werden als klickbare Badges in der Metadaten-Kachel angezeigt.</li>
                                <li><strong>Credits:</strong> Alle Track-Credits werden unterhalb der Produkt-Credits angezeigt (mit Angabe des Track-Namens). Duplikate werden gefiltert.</li>
                                <li><strong>Labels &amp; Publisher:</strong> Aus den Tracks stammende Labels und Verlage erscheinen mit «Track»-Kennzeichnung.</li>
                            </ul>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Listenansicht</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Suche nach Titel, EAN/UPC, Katalognummer, Label oder Künstler. Filtere nach Produkttyp. Sortiere nach Titel, Datum oder Erstellungszeitpunkt. Die Liste zeigt Cover-Thumbnail, Typ-Badges, Label, Track-Anzahl und Datum.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 9. Submissions --}}
        <div id="submissions" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">9. Submissions</h3>
            <p class="text-sm text-gray-600 mb-3">Verwaltung eingehender Musikeinsendungen.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Übersicht</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Submissions werden aus der externen Plattform (musicsubmission.theyellinglight.ch) importiert. Du siehst alle Einsendungen mit Status und kannst diese verwalten.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Status</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Ändere den Status einer Submission (z.B. Neu, In Prüfung, Angenommen, Abgelehnt).</p>
                </div>
            </div>
        </div>

        {{-- 10. Logo & Artwork --}}
        <div id="artwork" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">10. Logo & Artwork</h3>
            <p class="text-sm text-gray-600 mb-3">Verwaltung von Album-Cover, Logos und grafischen Materialien.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Erstellen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Erstelle ein Artwork mit Titel und lade eine oder mehrere Bilddateien hoch. Vergib optionale Credits (Fotograf, Designer etc.). In der Übersicht wird automatisch ein Thumbnail angezeigt &ndash; wenn kein Artwork-Bild vorhanden ist, wird das erste Logo als Fallback verwendet.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Bildvarianten</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Pro Artwork können mehrere <strong>Bildversionen</strong> hochgeladen werden (z.B. Master 3000&times;3000, Web 1500&times;1500, Spotify, Print). Jede Variante erh&auml;lt optional einen <strong>Zweck</strong>. Eine Variante wird als <strong>prim&auml;r</strong> markiert &ndash; sie wird f&uuml;r Thumbnail und Produkt-Detailseite verwendet. Format, Breite&times;H&ouml;he, Dateigr&ouml;sse und DPI werden automatisch erfasst und in der Detailansicht angezeigt. Akzeptierte Formate: JPG, PNG, TIFF, WEBP &ndash; beliebige Aufl&ouml;sung (DPI-Warnung nur informativ).</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Logos</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Mehrere Logos mit optionalem <strong>Zweck</strong>-Label (Dark, Light, Monochrome, Outline, Icon, Wordmark). Eines wird als <strong>prim&auml;r</strong> markiert und dient als Fallback, falls kein Artwork-Bild gesetzt ist.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Credits</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Vier Rollen (Fotograf:in, Artwork by, Logo by, Design by) jeweils als Kontakt- oder Organisations-Suche. Wenn ein Kontakt <strong>IPI-Nummern</strong> hinterlegt hat, erscheinen diese als eigene Treffer in der Suche (z.B. &bdquo;DR GORTIS&ldquo;) und werden als Credit-Name angezeigt &ndash; statt des vollen Kontaktnamens.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verknüpfungen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Artworks können mit Releases, Tracks und Projekten verknüpft werden. Auf der Produkt-Detailseite werden verknüpfte Artworks automatisch mit Vorschaubild, Logos und Credits angezeigt.</p>
                </div>
            </div>
        </div>

        {{-- 11. Fotos --}}
        <div id="fotos" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">11. Fotos / Bilder</h3>
            <p class="text-sm text-gray-600 mb-3">Fotogalerie mit Ordnerstruktur und Teilen-Funktion.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Ordner</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Organisiere Fotos in Ordnern. Erstelle neue Ordner und lade Bilder per Batch-Upload hoch.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Teilen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Generiere einen <strong>Share-Link</strong> für einen Ordner. Externe Personen können über diesen Link die Galerie ansehen und Fotos herunterladen &ndash; ohne Login.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Metadaten</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Bearbeite Titel, Ort, Datum, Story und Info einzelner Fotos.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Credits</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Fotograf:in und Grafic Artist werden neu als <strong>Kontakt-Suche</strong> erfasst (statt als Freitext). Wenn ein Kontakt IPI-Nummern hinterlegt hat, erscheinen die IPI-Namen als eigene Treffer in der Suche und werden als Credit-Name angezeigt. Alte Text-Eintr&auml;ge bleiben zur Referenz sichtbar, bis sie durch Kontakt-Credits ersetzt werden.</p>
                </div>
            </div>
        </div>

        {{-- 12. Finanzen --}}
        <div id="finanzen" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">12. Finanzen (Rechnungen)</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Hier verwaltest du alle Rechnungen &ndash; sowohl solche, die du verschickst (ausgehend), als auch solche, die du erhältst (eingehend).</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Ausgehende vs. eingehende Rechnungen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        <strong>Ausgehend</strong> = Du stellst jemandem eine Rechnung (z.B. Kunde soll dir Geld zahlen).<br>
                        <strong>Eingehend</strong> = Du erhältst eine Rechnung (z.B. Studiokosten, die du zahlen musst).
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Rechnung erstellen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Erstelle Rechnungen mit Empfänger (Organisation/Kontakt), Positionen, Währung (CHF/EUR/USD) und Fälligkeitsdatum. Du kannst eine <strong>Rechnungsvorlage</strong> wählen, um Layout und Standardwerte (Absender, Bankverbindung, Zahlungskonditionen) automatisch vorzubelegen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Positionen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Füge beliebig viele Positionen hinzu (Beschreibung, Menge, Einzelpreis). Das Total wird automatisch berechnet. Optional kannst du einen MWST-Satz angeben &ndash; die MWST wird dann separat ausgewiesen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">PDF-Export</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Für ausgehende Rechnungen wird ein professionelles PDF mit Swiss QR-Bill generiert (für CHF-Rechnungen). Du kannst ein <strong>eigenes QR-Code-Bild</strong> hochladen (z.B. aus dem E-Banking exportiert) &ndash; entweder in der Rechnungsvorlage (gilt für alle Rechnungen mit dieser Vorlage) oder direkt auf der Rechnung. Das QR-Feld auf der Rechnung wird nur angezeigt, wenn die Vorlage keinen QR-Code enthält.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Status &amp; Bezahlt markieren</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Rechnungen haben drei Status: <strong>Offen</strong>, <strong>Überfällig</strong> (automatisch nach Fälligkeitsdatum) und <strong>Bezahlt</strong>.<br>
                        Überfällige Rechnungen erscheinen auf dem Dashboard als Erinnerung.
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verknüpfung mit der Buchhaltung</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Du kannst eine Rechnung mit einer <strong>Buchhaltung</strong> und den passenden <strong>Soll-/Haben-Konten</strong> verknüpfen. Was das bedeutet:
                    </p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside mt-1.5 space-y-1">
                        <li>Beim <strong>Erstellen</strong> der Rechnung wird automatisch eine Buchung in der Buchhaltung erfasst (z.B. «Debitoren an Ertrag»).</li>
                        <li>Beim <strong>Bezahlt-Markieren</strong> wird automatisch eine zweite Buchung erstellt (z.B. «Bank an Debitoren»).</li>
                        <li>Du musst dich also nicht um die Buchhaltung kümmern &ndash; das System bucht für dich!</li>
                    </ul>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1.5 italic">Tipp: Wenn du keine Buchhaltung brauchst, kannst du dieses Feld einfach leer lassen. Die Rechnung funktioniert trotzdem.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Soll-Konto &amp; Haben-Konto &ndash; einfach erklärt</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Bei der Verknüpfung mit der Buchhaltung musst du ein Soll- und ein Haben-Konto wählen. Hier die wichtigsten Faustregeln:
                    </p>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-xs text-gray-500 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-700">
                                    <th class="text-left py-1.5 font-medium">Rechnungstyp</th>
                                    <th class="text-left py-1.5 font-medium">Soll-Konto</th>
                                    <th class="text-left py-1.5 font-medium">Haben-Konto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                <tr>
                                    <td class="py-1.5 text-gray-700 dark:text-gray-300">Ausgehend (du stellst Rechnung)</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Debitoren (1100)</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Ertragskonto (3xxx&ndash;8xxx)</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 text-gray-700 dark:text-gray-300">Eingehend (du erhältst Rechnung)</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Aufwandkonto (4xxx&ndash;7xxx)</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Kreditoren (2001)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1.5 italic">Tipp: Im Suchfeld kannst du nach Kontonummer oder Name suchen.</p>
                </div>
            </div>
        </div>

        {{-- 13. Buchhaltung --}}
        <div id="buchhaltung" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">13. Buchhaltung</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Die Buchhaltung erfasst alle Geldbewegungen deines Unternehmens. Das System nutzt die <strong>doppelte Buchhaltung</strong> &ndash; das klingt kompliziert, ist aber im Grunde einfach: Jede Buchung hat zwei Seiten (woher kommt das Geld, wohin geht es).</p>

            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Grundprinzip: Soll an Haben</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Jede Buchung bewegt Geld von einem Konto zum anderen:<br>
                        <strong>Soll-Konto</strong> = Wohin geht das Geld? (Empfänger-Konto, wird belastet)<br>
                        <strong>Haben-Konto</strong> = Woher kommt das Geld? (Quell-Konto, wird entlastet)
                    </p>
                    <div class="mt-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                        <p class="text-sm text-gray-700 dark:text-gray-300"><strong>Beispiel:</strong> Du erhältst 500 CHF von einem Kunden auf dein Bankkonto.</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Soll: <em>Bank</em> (1020) &mdash; Geld kommt auf die Bank<br>Haben: <em>Debitoren</em> (1100) &mdash; Forderung wird aufgelöst</p>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Die 4 Kontotypen &ndash; einfach erklärt</h4>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-xs text-gray-500 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-700">
                                    <th class="text-left py-1.5 font-medium">Typ</th>
                                    <th class="text-left py-1.5 font-medium">Was ist das?</th>
                                    <th class="text-left py-1.5 font-medium">Beispiele</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                <tr>
                                    <td class="py-1.5"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300">Aktiven</span></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Was du <strong>besitzt</strong></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Bank, Kasse, Debitoren (offene Forderungen)</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300">Passiven</span></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Was du <strong>schuldest</strong></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Kreditoren (offene Rechnungen), Darlehen, Eigenkapital</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300">Ertrag</span></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Was du <strong>verdienst</strong></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Honorare, Lizenzeinnahmen, Verkäufe</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300">Aufwand</span></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Was du <strong>ausgibst</strong></td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Studiokosten, Reisekosten, Werbung, Miete</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Buchungstypen im Journal</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">Im Buchungsjournal siehst du verschiedene Buchungstypen. Diese beschreiben den <strong>Anlass</strong> der Buchung:</p>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-xs text-gray-500 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-700">
                                    <th class="text-left py-1.5 font-medium">Typ</th>
                                    <th class="text-left py-1.5 font-medium">Bedeutung</th>
                                    <th class="text-left py-1.5 font-medium">Beispiel</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                <tr>
                                    <td class="py-1.5 font-medium text-gray-700 dark:text-gray-300">Forderung</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Du hast eine Rechnung gestellt &ndash; Geld steht dir zu</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Debitoren <em>an</em> Ertrag</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 font-medium text-gray-700 dark:text-gray-300">Eingang</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Zahlung für eine Forderung erhalten</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Bank <em>an</em> Debitoren</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 font-medium text-gray-700 dark:text-gray-300">Verbindlichkeit</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Du hast eine Rechnung erhalten &ndash; du schuldest Geld</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Aufwand <em>an</em> Kreditoren</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 font-medium text-gray-700 dark:text-gray-300">Zahlung</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Du hast eine Verbindlichkeit bezahlt</td>
                                    <td class="py-1.5 text-gray-600 dark:text-gray-300">Kreditoren <em>an</em> Bank</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3">
                        <p class="text-sm text-blue-800 dark:text-blue-300">
                            <strong>Zusammenhang:</strong> Forderung &rarr; Eingang = Ausgehende Rechnung gestellt, dann Geld erhalten.<br>
                            Verbindlichkeit &rarr; Zahlung = Eingehende Rechnung erhalten, dann bezahlt.
                        </p>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1.5 italic">Diese Buchungen werden automatisch erstellt, wenn du Rechnungen mit einer Buchhaltung verknüpfst und als «Bezahlt» markierst.</p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Buchhaltung erstellen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Erstelle eine neue Buchhaltung (typischerweise pro Jahr, z.B. «TYL 2026»). Nutze eine <strong>Kontenplan-Vorlage</strong> aus <strong>Settings &rarr; Vorlagen &rarr; Kontopläne</strong>, um die Konten automatisch anzulegen &ndash; so musst du nicht jedes Konto einzeln erfassen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Kontenplan</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Der Kontenplan ist die Liste aller Konten deiner Buchhaltung. Jedes Konto hat eine <strong>Nummer</strong> (z.B. 1020 = Bank), einen <strong>Namen</strong> und einen <strong>Typ</strong> (Aktiven/Passiven/Ertrag/Aufwand). Du kannst jederzeit neue Konten hinzufügen.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Manuelle Buchung erfassen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Für Buchungen, die nicht automatisch über Rechnungen entstehen, kannst du manuell buchen. Gib Datum, Soll-Konto, Haben-Konto, Betrag und eine kurze Beschreibung an. Den Betrag immer <strong>positiv</strong> eingeben &ndash; die Richtung wird durch Soll/Haben bestimmt.
                    </p>
                    <div class="mt-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                        <p class="text-sm text-gray-700 dark:text-gray-300"><strong>Beispiel:</strong> Studiokosten 200 CHF bar bezahlt.</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Soll: <em>Studiokosten</em> (Aufwand) &mdash; Haben: <em>Kasse</em> (Aktiven) &mdash; 200.00 CHF</p>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Auswertungen</h4>
                    <div class="space-y-2 mt-1">
                        <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Buchungsjournal:</strong> Chronologische Liste aller Buchungen &ndash; wie ein Tagebuch deiner Finanzen.</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Kontoblatt:</strong> Alle Buchungen eines bestimmten Kontos. Klicke im Kontenplan auf ein Konto, um sein Kontoblatt zu sehen.</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Probebilanz:</strong> Übersicht aller Konten mit ihren Soll- und Haben-Summen. Dient zur Kontrolle &ndash; die Summe aller Soll-Buchungen muss gleich der Summe aller Haben-Buchungen sein.</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Bilanz:</strong> Zeigt dein Vermögen (Aktiven) und deine Schulden (Passiven). Die Differenz ist dein Eigenkapital. Du siehst die Eröffnungsbilanz (Jahresanfang) und die Schlussbilanz (aktueller Stand).</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Erfolgsrechnung:</strong> Zeigt alle Einnahmen (Ertrag) und Ausgaben (Aufwand). Ertrag minus Aufwand = Gewinn (oder Verlust). Dieses Ergebnis stimmt mit der Differenz in der Bilanz überein.</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Zwischensummen:</strong> Überschriften-Konten (z.B. «1000 Umlaufvermögen») zeigen im Kontenplan, in der Bilanz und in der Erfolgsrechnung die Summe der Konten darunter &ndash; bis zur nächsten Überschrift.</p>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Neues Geschäftsjahr (Saldovortrag)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Jedes Jahr bekommt eine eigene Buchhaltung. Auf der Seite des alten Jahres klickst du <strong>«Folgejahr eröffnen»</strong> (oder bei «Neue Buchhaltung» die Option «Folgejahr eröffnen»). Dabei wird übernommen:</p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-2">
                        <li>der ganze <strong>Kontenplan</strong> samt IBAN, auch Konten, die du im Lauf des Jahres ergänzt hast</li>
                        <li>die <strong>Schlusssalden</strong> der Aktiv- und Passivkonten als Eröffnungssaldi (Bank, Kasse, offene Forderungen …)</li>
                        <li>der <strong>Gewinn oder Verlust</strong> des Vorjahres auf das gewählte Eigenkapitalkonto (vorgeschlagen: 2801), damit die Eröffnungsbilanz aufgeht</li>
                    </ul>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Ertrags- und Aufwandkonten starten bei 0, die Regeln für den Bankabgleich gelten weiter. Bevor du eröffnest, siehst du die Eröffnungsbilanz als Vorschau.</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2"><strong>Nachträge im alten Jahr:</strong> Buchst du dort nach der Eröffnung noch etwas, zeigt die neue Buchhaltung einen Hinweis. Mit <strong>«Schlusssalden übernehmen»</strong> passt du die Eröffnungssaldi an.</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2"><strong>Jahre aus Webling:</strong> Unter Buchhaltung → <strong>«Aus Webling importieren»</strong> lädst du den Excel-Export «Bilanz und Erfolgsrechnung» hoch. Die Konten werden der Kontenplan-Vorlage zugeordnet, die Eröffnungsbilanz wird zu den Eröffnungssaldi, und pro Konto entsteht eine Sammelbuchung über das Jahr. Erfolgsrechnung und Schlussbilanz stimmen danach mit Webling überein &ndash; und aus diesem Jahr lässt sich das nächste eröffnen.</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2"><strong>Offene Posten:</strong> Rechnungen und Ausgaben, die Ende Jahr noch offen sind, findet der Bankabgleich auch im neuen Jahr. Die Zahlung wird im Jahr gebucht, in dem das Geld fliesst (z.B. Bank an Debitoren 2026). Eine Rechnung von 2025 mit Zahldatum 2026 bucht «Bezahlt» ebenfalls ins neue Jahr.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Periode abschliessen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Am Ende eines Geschäftsjahres schliesst du die Buchhaltung ab. Danach können keine neuen Buchungen mehr erfasst werden. Falls nötig, kann die Periode wieder geöffnet werden.</p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Zusammenspiel Rechnungen &amp; Buchhaltung</h4>
                    <div class="mt-2 bg-green-50 dark:bg-green-900/20 rounded-lg p-3">
                        <p class="text-sm text-green-800 dark:text-green-300 font-medium mb-2">So funktioniert der automatische Ablauf:</p>
                        <ol class="text-sm text-green-800 dark:text-green-300 list-decimal list-inside space-y-1">
                            <li>Du erstellst eine <strong>Rechnung</strong> und verknüpfst sie mit einer Buchhaltung + Konten</li>
                            <li>Das System erstellt automatisch eine <strong>Buchung</strong> (Forderung oder Verbindlichkeit)</li>
                            <li>Wenn du die Rechnung als <strong>«Bezahlt»</strong> markierst, erstellt das System automatisch die <strong>Zahlungsbuchung</strong> (Eingang oder Zahlung) &ndash; mit dem Zahlungsdatum, das du neben dem Button wählst</li>
                        </ol>
                        <p class="text-sm text-green-700 dark:text-green-400 mt-2">Du musst also nur Rechnungen erfassen und als bezahlt markieren &ndash; die Buchhaltung führt sich weitgehend von selbst!</p>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Bankabgleich (Bankauszug einlesen)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Auf der Buchhaltungs-Seite führt <strong>«Bankabgleich»</strong> zur Inbox deiner Bankbewegungen. Dort lädst du den <strong>CSV-Export aus dem E-Banking</strong> hoch (bisher Raiffeisen) und wählst das Bankkonto (z.B. 1003 Bank). Beim Einlesen wird noch nichts gebucht.
                    </p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-2">
                        <li>Jede Bewegung bekommt einen <strong>Vorschlag</strong>: eine passende Buchung, die schon im Journal steht (wird nur verknüpft, nicht doppelt gebucht), eine offene <strong>Rechnung</strong> mit gleichem Betrag (wird als bezahlt markiert) oder eine <strong>Regel</strong>.</li>
                        <li>Ohne Vorschlag wählst du das Gegenkonto selbst. Mit <strong>«Als Regel merken»</strong> ist das Konto beim nächsten Import vorausgewählt. Regeln gelten für alle Jahre derselben Organisation bzw. Person.</li>
                        <li><strong>Aufteilen</strong> verteilt eine Bewegung auf mehrere Konten (z.B. Auszahlung abzüglich Gebühren).</li>
                        <li>Zeiträume dürfen sich überschneiden &ndash; bereits eingelesene Bewegungen werden übersprungen. Die Datei muss zur IBAN des Kontos passen.</li>
                        <li>Der <strong>Saldo-Abgleich</strong> vergleicht den Bankstand vor der ersten und nach der letzten Bewegung mit der Buchhaltung. Stimmt beides, ist das Bankkonto vollständig gebucht.</li>
                        <li>Fehler korrigieren: im Reiter «Gebucht» auf <strong>«Wieder öffnen»</strong> &ndash; oder die Buchung im Journal löschen; die Bewegung landet dann wieder in der Inbox.</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Ausgaben &amp; Belege</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Unter <strong>Finanzen → Ausgaben</strong> erfasst du Kosten mit Beleg (Quittung, Rechnung, Foto), Buchhaltung und <strong>Aufwandkonto</strong>. Das Feld «Bezahlt mit» entscheidet, wie gebucht wird:</p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-2">
                        <li><strong>Bank</strong> (Standard): Die Ausgabe bleibt «offen», bis die Zahlung im Bankauszug auftaucht. Der Bankabgleich schlägt sie dann vor (gleicher Betrag) oder du ordnest sie von Hand zu &ndash; auch bei Fremdwährung.</li>
                        <li><strong>Bar / privat</strong> (z.B. Kasse oder Eigenkapital): Die Ausgabe bucht sich sofort selbst, am Datum des Belegs.</li>
                        <li>Buchst du im Bankabgleich eine Belastung auf ein Aufwandkonto, entsteht automatisch eine Ausgabe &ndash; dort kannst du den Beleg nachträglich anhängen.</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Export für die Steuererklärung</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Auf der Buchhaltungs-Seite führt <strong>«Export Steuererklärung»</strong> zur Jahresrechnung. Oben rechts prüft die Seite, ob noch Bankbewegungen offen sind, ob die Bilanz aufgeht und wie viele Belege vorhanden sind.</p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-2">
                        <li><strong>PDF:</strong> Bilanz (mit Vorjahr), Erfolgsrechnung (mit Vorjahr, wenn das Jahr aus einem Vorjahr eröffnet wurde), «Angaben für die Steuererklärung» (Jahresergebnis, Eigenkapital, Fremdkapital) und auf Wunsch Unterschriftenzeilen</li>
                        <li><strong>Excel:</strong> zusätzlich Journal mit Belegnummern, Kontoblätter mit laufendem Saldo und Belegverzeichnis</li>
                        <li><strong>ZIP:</strong> PDF, Excel, alle Belege (von Buchungen, Ausgaben und Rechnungen) und die eingelesenen Bankauszüge. Die Belege heissen nach Belegnummer und Datum, z.B. «Belege/0007_2025-03-14_Quittung.pdf» &ndash; gleiche Nummer wie im Journal.</li>
                    </ul>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Logo (aus der Rechnungsvorlage oder dem Profilbild), Adresse und Unterschriftenzeilen sind wählbar. Die Einstellungen werden pro Verein bzw. Person gespeichert und nächstes Jahr wieder vorgeschlagen.</p>
                </div>
            </div>
        </div>

        {{-- 14. Rebeat-Matcher & Künstlerabrechnungen --}}
        <div id="kuenstlerabrechnungen" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">14. Rebeat-Matcher & Künstlerabrechnungen</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Rebeat meldet, wie oft jeder Track gestreamt, heruntergeladen oder in Videos genutzt wurde &ndash; pro Monat, Land, Dienst (Spotify, Apple Music …) und Abotyp &ndash; und zahlt das Geld gesammelt aus. Das Tool liest diese Meldungen ein, ordnet sie deinen Tracks zu, teilt die Einnahmen nach den Verträgen auf, schreibt den Künstler:innen und Labels ihren Anteil gut, bucht alles und erstellt die Abrechnungen als PDF. Du findest alles unter <strong>Finanzen → Rebeat-Matcher</strong>, in den Reitern <em>Rebeat-Matcher · Verträge · Rebeat-Zahlungen · Abrechnungen</em>. Das Auszahlen ist ein eigener Bereich (<a href="#saldi" class="text-blue-600 dark:text-blue-400 hover:underline">Kapitel 15</a>).</p>

            <div class="space-y-4">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Rebeat-Matcher: Nutzung einlesen und zuordnen</h4>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-1">
                        <li><strong>Einlesen:</strong> die CSV-Datei aus Rebeat (Accounting → Export, «AccountingDataExport-…csv») hochladen &ndash; <em>direkt</em>, nicht vorher in Excel öffnen und speichern. Grosse Dateien schickt der Browser in Teilen; ein Balken zeigt den Fortschritt.</li>
                        <li><strong>Keine Doppelten:</strong> Jede Zeile trägt die ID von Rebeat. Exporte dürfen sich überschneiden &ndash; was schon da ist, wird übersprungen.</li>
                        <li><strong>Stichtag:</strong> Nutzungen bis 31.12.2022 wurden von Hand abgerechnet; solche Zeilen gelten als «schon abgerechnet» und kommen in keine Abrechnung.</li>
                        <li><strong>Zuordnen:</strong> Jede Zeile findet ihren Track über die ISRC (auch die einer Audioversion). Was übrig bleibt, steht unter «Ohne Track»: einen <em>Vorschlag</em> anklicken («Zuordnen: Titel · Band (100% Übereinstimmung)» &ndash; die Prozent sagen, wie gut der <em>Titel</em> passt, nicht wer wie viel bekommt), selbst suchen, oder mit «Neu anlegen» den Track aus den Rebeat-Daten erstellen. Album-Downloads ohne ISRC ordnest du einem Produkt zu.</li>
                        <li><strong>Gemerkt:</strong> Eine Zuordnung von Hand gilt für alle Zeilen dieses Titels und für alle späteren Importe. «Neu zuordnen» sucht offene Zeilen nochmals über die ISRC (z.B. nachdem du bei Tracks ISRCs ergänzt hast).</li>
                        <li><strong>Bestätigen:</strong> Erst ein bestätigter Import zählt für eine Abrechnung. Ein falscher Import lässt sich entfernen, solange er nicht abgerechnet ist.</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Nutzung auf Tracks und Produkten</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Auf jeder Track- und Produktseite zeigt die Karte <strong>«Nutzung bei Rebeat»</strong> Streams, Downloads, Videos und die Gutschrift. Der Link darunter führt zur Detailseite: Säulen pro Monat, Ranglisten nach Land, Dienst und Abotyp und die einzelnen Meldungen &ndash; alles filterbar nach Jahr, Art, Land, Dienst und Abotyp. Ein Klick auf einen Eintrag einer Rangliste filtert die ganze Seite.</p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Verträge: wer wie viel bekommt</h4>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-1">
                        <li><strong>Eigene Labels</strong> (Reiter «Verträge», oben): The yelling light und die Labels, die ihm gehören. Ihr Anteil bleibt Ertrag und wird niemandem gutgeschrieben. Produkte <em>anderer</em> Labels ohne Vertrag gehen zu 100 % an das Label.</li>
                        <li><strong>Übersicht pro Produkt:</strong> Nutzung in EUR, Vertrag und Streaming-Split, die grössten Beträge zuerst. Der Status zeigt, was zu tun ist: <em>abgedeckt</em>, <em>100 % ans Label</em>, <em>nur Entwurf</em>, <em>kein Streaming-Split</em>, <em>Vertrag fehlt</em>.</li>
                        <li><strong>«Vertrag erfassen»</strong> öffnet das Vertragsformular vorausgefüllt: Vorlage, Titel «Band – Produkt», Startdatum (Veröffentlichung, sonst erste Nutzung), Parteien (eigenes Label 20 %, Band 80 %), Produkt und Tracks, und &ndash; wenn die Vorlage keine Rechte hat &ndash; das Recht «Streaming & Downloads 20/80».</li>
                        <li><strong>Welcher Split gilt:</strong> Jedes Recht im Vertrag hat ein Feld «Gilt für» (Streaming & Downloads, Physische Verkäufe, Merchandising …). Für Rebeat zählt das Recht «Streaming & Downloads» mit Prozenten; die Prozente gehören der Reihe nach zu den Parteien.</li>
                        <li><strong>Welcher Vertrag zählt:</strong> Status <em>Aktiv</em>, <em>Ausgelaufen</em> oder <em>Gekündigt</em> (ein Entwurf nie), gültig im jeweiligen Nutzungsmonat (Start- und Enddatum), verknüpft mit dem Produkt oder dessen Tracks. Publishingverträge zählen nie: Sie betreffen die Werke, nicht die Aufnahmen, und erscheinen darum auch nicht in der Vertragsübersicht.</li>
                        <li><strong>Nachträge:</strong> Ändert sich ein Vertrag, erfasst du einen neuen mit «Ersetzt Vertrag». Der alte endet am Tag vor dem neuen Startdatum; die Abrechnung nimmt für jeden Monat den Vertrag, der damals galt.</li>
                        <li><strong>Vorschüsse im Überblick:</strong> <em>Finanzen → Vorschüsse</em> zeigt pro Vertrag, wann ein Vorschuss oder eine Zession eröffnet, in welcher Abrechnung er verrechnet wurde und was offen ist. Suchen lässt sich nach Künstler:in, Produkt, Vertrag und Zeitraum der Eröffnung. Eine Zession in CHF wird automatisch als Vorschuss erfasst, sobald der Vertrag aktiv ist, und zwar mit dem Startdatum des Vertrags. Das Datum lässt sich auf der Vertragsseite ändern.</li>
                        <li><strong>Vorschüsse & verrechenbare Kosten:</strong> auf der Vertragsseite erfassen (Datum, Text, Betrag) &ndash; Mastering, Pressung, Geldvorschuss. Die Abrechnung verrechnet sie zuerst mit den Anteilen der Künstler:innen <em>dieses</em> Vertrags; der Anteil von TYL bleibt unberührt.</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Rebeat-Zahlungen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Was Rebeat ausbezahlt hat, in CHF wie es auf dem Konto ankam (EUR und Kurs stehen im Buchungstext). Zahlungen aus dem Bankimport einer Buchhaltung erscheinen von selbst. Für Jahre ohne Buchhaltung im Tool lädst du die Kontoauszüge (CSV aus dem E-Banking) hoch &ndash; übernommen werden nur die Rebeat-Zeilen, gebucht wird nichts. Dieselbe Zahlung aus zwei Quellen zählt einmal.</p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Abrechnungen: so wird gerechnet</h4>
                    <ol class="text-sm text-gray-600 dark:text-gray-300 list-decimal list-inside space-y-1 mt-1">
                        <li>Verteilt wird, was Rebeat im Zeitraum in CHF ausbezahlt hat, und zwar nach der Nutzung im gleichen Zeitraum (EUR als Verteilschlüssel): «1 EUR Nutzung = CHF x». Wechselkurs, Gebühren und Abzüge tragen damit alle gleich. Darum muss die Nutzung des ganzen Zeitraums eingelesen sein &ndash; sonst warnt der Entwurf («sind die Nutzungsdaten vollständig?»). Das PDF erklärt den Künstler:innen die Rechnung: Vertriebsgebühr, durchschnittlicher Bankkurs und Verteilung.</li>
                        <li>Jeder Track und Monat geht nach dem Vertrag, der damals galt, und dessen Split für Streaming.</li>
                        <li>Der Anteil eigener Labels bleibt bei TYL. Künstler:innen und Labels bekommen ihren Anteil gutgeschrieben &ndash; abzüglich offener Vorschüsse ihres Vertrags.</li>
                        <li>Kein gültiger Vertrag: Produkte anderer Labels gehen zu 100 % ans Label; eigene bleiben bei TYL und erscheinen als Warnung. Nutzung ohne Track bleibt ebenfalls bei TYL.</li>
                    </ol>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Beim Abschliessen entstehen diese Buchungen (am Datum der Abrechnung, in der gewählten Buchhaltung):</p>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-xs text-gray-500 dark:text-gray-400 uppercase border-b border-gray-200 dark:border-gray-700">
                                    <th class="text-left py-1.5 font-medium">Was</th>
                                    <th class="text-left py-1.5 font-medium">Soll</th>
                                    <th class="text-left py-1.5 font-medium">Haben</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                <tr><td class="py-1.5 text-gray-600 dark:text-gray-300">Anteile Künstler:innen (abzüglich «bereits pauschal gebucht»)</td><td class="py-1.5 text-gray-600 dark:text-gray-300">6501 Vergütungen Streaming</td><td class="py-1.5 text-gray-600 dark:text-gray-300">2001 Kreditoren</td></tr>
                                <tr><td class="py-1.5 text-gray-600 dark:text-gray-300">Verrechnete Vorschüsse</td><td class="py-1.5 text-gray-600 dark:text-gray-300">6501 Vergütungen Streaming</td><td class="py-1.5 text-gray-600 dark:text-gray-300">3004 Kostenbeteiligungen Künstler:innen</td></tr>
                                <tr><td class="py-1.5 text-gray-600 dark:text-gray-300">Anteil eines anderen Labels</td><td class="py-1.5 text-gray-600 dark:text-gray-300">Konto des Labels (z.B. 6510 Zentrum)</td><td class="py-1.5 text-gray-600 dark:text-gray-300">2001 Kreditoren</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-2">
                        <li><strong>Bereits pauschal gebucht:</strong> Lag für den Zeitraum schon eine Pauschale auf den Kreditoren (z.B. 80 % Ende Jahr), trägst du sie hier ein. Die Verteilung ändert sich nicht &ndash; gebucht wird nur noch die Differenz, damit auf den Kreditoren am Ende genau die Summe aller Saldi liegt.</li>
                        <li><strong>Entwurf:</strong> rechnet bei jedem Öffnen neu, mit den aktuellen Verträgen und Zahlungen; zeigt Warnungen, die Buchungsvorschau und die Anteile pro Partei (aufklappbar bis auf jeden Track).</li>
                        <li><strong>Abschliessen und buchen:</strong> bucht, schreibt die Saldi gut und markiert Nutzung und Zahlungen als abgerechnet.</li>
                        <li><strong>Rückgängig machen:</strong> löscht Buchungen und Gutschriften wieder und öffnet Nutzung und Zahlungen &ndash; solange aus der Abrechnung nichts ausbezahlt ist.</li>
                        <li><strong>PDF:</strong> pro Partei («PDF» neben ihrem Namen) oder alle als ZIP («Alle herunterladen», wählbar: detailliertes PDF, einfaches PDF, CSV-Liste; das Fenster dabei offen lassen): das Deckblatt mit den Totalbeträgen pro Vertrag und dem Saldo. Ein Entwurf trägt das Wasserzeichen «ENTWURF».</li>
                        <li><strong>Details und CSV:</strong> «Details» hängt dem Deckblatt die Auswertung an: pro Track, Monat, Dienst, Abotyp, Land und Art. «CSV» ist die Liste aller Meldungen dahinter (Datum, Titel, Land, Dienst, Abotyp, Nutzungen, EUR, CHF, Anteil), z.B. für Excel. Rebeat meldet pro Monat, das Datum ist darum immer der letzte Tag des Monats.</li>
                        <li><strong>E-Mail:</strong> «Per E-Mail versenden» schickt jeder Partei ihr PDF (über Brevo, gleicher Absender wie die Kampagnen), auf Wunsch das detaillierte statt des einfachen, und mit der CSV-Liste. Die Mails gehen eine nach der anderen hinaus, das Fenster dabei offen lassen. Adressen, Betreff und Text mit Platzhaltern sind anpassbar; der <em>Probeversand</em> schickt alles an deine Adresse. Ein Entwurf geht nur als Probe hinaus. Pro Partei steht, wann sie die Abrechnung bekommen hat.</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Ablauf der Abrechnung im Detail (jährlich, normalerweise am 15. Dezember)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1"><strong>Einmal einrichten:</strong></p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-1">
                        <li>Unter «Verträge» die eigenen Labels ankreuzen und die Vorlage für neue Verträge wählen («Label Standard» mit den Rechten 20/80).</li>
                        <li>In der Buchhaltung des Jahres die Konten 6501, 2001, 3004 und ein Aufwandkonto pro anderem Label (6510 …) bereithalten.</li>
                        <li>Bei Bands, Labels und Personen IBAN, Adresse und E-Mail erfassen &ndash; die Bank verlangt Ort und Land, die E-Mail braucht es für den Versand.</li>
                    </ul>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-3"><strong>Jedes Jahr:</strong></p>
                    <ol class="text-sm text-gray-600 dark:text-gray-300 list-decimal list-inside space-y-1.5 mt-1">
                        <li><strong>Export bei Rebeat:</strong> Accounting → Export für den Zeitraum seit der letzten Abrechnung (bzw. das ganze Jahr), CSV speichern.</li>
                        <li><strong>Rebeat-Matcher:</strong> Datei hochladen, «Ohne Track» abarbeiten (zuordnen oder neu anlegen), Import bestätigen.</li>
                        <li><strong>Rebeat-Zahlungen:</strong> prüfen, ob alle Auszahlungen des Zeitraums dastehen (sie kommen aus dem Bankimport &ndash; dafür vorher den Bankabgleich des Jahres erledigen).</li>
                        <li><strong>Verträge:</strong> in der Übersicht jedes rote «Vertrag fehlt» erfassen, Entwürfe auf «Aktiv» setzen, neue Vorschüsse beim Vertrag eintragen.</li>
                        <li><strong>Abrechnung anlegen:</strong> Datum (15.12.), Nutzung von/bis (z.B. 1.1.–31.12. des Vorjahres), Buchhaltung des laufenden Jahres, «bereits pauschal gebucht» nur wenn eine Pauschale gebucht wurde.</li>
                        <li><strong>Entwurf prüfen:</strong> Warnungen abarbeiten (fehlende Verträge, Nutzung ohne Track, unplausibler Kurs), Buchungsvorschau und Konten kontrollieren, einige PDFs öffnen, eine Probe-Mail an dich schicken.</li>
                        <li><strong>Abschliessen und buchen.</strong> Danach stimmen Buchhaltung und Saldi überein.</li>
                        <li><strong>Versenden:</strong> «Per E-Mail versenden» &ndash; Adressen prüfen, senden. Wer keine Adresse hat, bekommt das PDF auf anderem Weg.</li>
                        <li><strong>Auszahlen:</strong> unter <em>Finanzen → Saldi & Auszahlungen</em> (siehe Kapitel 15).</li>
                    </ol>
                    <div class="mt-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                        <p class="text-sm text-gray-700 dark:text-gray-300"><strong>Die erste Abrechnung (2023&ndash;2025):</strong> Nutzung 1.1.2023&ndash;31.12.2025, «bereits pauschal gebucht» 815.08 (die 80-%-Pauschalen 2023&ndash;2025 auf den Kreditoren). Zahlungen und Nutzungen von 2026 gehören in die nächste Abrechnung.</p>
                    </div>
                    <div class="mt-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                        <p class="text-sm text-gray-700 dark:text-gray-300"><strong>Etwas stimmt nicht?</strong> Solange nichts ausbezahlt ist: Abrechnung rückgängig machen, korrigieren (Vertrag, Zuordnung, Zahlung), neu abschliessen. Wurde schon ausbezahlt: zuerst die Auszahlung stornieren (geht bis zum Bankabgleich).</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 15. Saldi & Auszahlungen --}}
        <div id="saldi" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">15. Saldi & Auszahlungen</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Was Künstler:innen und Labels aus den Abrechnungen zugute haben, und das Auszahlen. Unter <strong>Finanzen → Saldi & Auszahlungen</strong>. Der Bereich ist unabhängig von Rebeat: Jede Gutschrift und jede Auszahlung ist eine Bewegung pro Kontakt oder Organisation &ndash; künftige Abrechnungen (z.B. Events oder Webshop) fliessen in dieselben Saldi.</p>

            <div class="space-y-4">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Funktionen</h4>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside space-y-1 mt-1">
                        <li><strong>Saldi:</strong> alle mit einem Guthaben, mit IBAN-Prüfung (gültig, ungültig, fehlt). Auf der Seite einer Organisation oder eines Kontakts zeigt die Karte «Abrechnungen» Saldo, Gutschriften und Auszahlungen.</li>
                        <li><strong>Auszahlung vorbereiten:</strong> aus einer Buchhaltung (auch über «Auszahlungen Künstler:innen» auf der Buchhaltungsseite). Vorgeschlagen ist, wer ab <strong>CHF 100</strong> und mit gültiger IBAN dasteht; kleinere Beträge kannst du dazunehmen, Beträge anpassen (höchstens der Saldo).</li>
                        <li><strong>Buchen:</strong> pro Empfänger <em>Soll 2001 Kreditoren / Haben Bank</em> am Ausführungsdatum; der Saldo sinkt entsprechend.</li>
                        <li><strong>Zahlungsdatei (pain.001):</strong> für das E-Banking, nach den Swiss Payment Standards. Die Bank belastet jede Zahlung einzeln &ndash; so verknüpft der nächste Bankimport die Belastungen mit den Buchungen, statt sie doppelt zu buchen. Wer keine gültige IBAN hat, ist gebucht, aber nicht in der Datei; diese zahlst du von Hand.</li>
                        <li><strong>Stornieren:</strong> löscht Buchungen und Saldobewegungen wieder &ndash; bis die Zahlungen mit dem Bankauszug abgeglichen sind. Eine Abrechnung, aus der ausbezahlt wurde, lässt sich erst nach dem Stornieren der Auszahlung rückgängig machen.</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Ablauf einer Auszahlung</h4>
                    <ol class="text-sm text-gray-600 dark:text-gray-300 list-decimal list-inside space-y-1.5 mt-1">
                        <li><strong>Finanzen → Saldi & Auszahlungen</strong>, Buchhaltung wählen, «Auszahlung vorbereiten».</li>
                        <li>Empfänger und Beträge prüfen, Warnungen beachten (keine IBAN, Ort fehlt), Ausführungsdatum, Bankkonto und Mitteilung setzen.</li>
                        <li><strong>«Buchen und Zahlungsdatei erstellen»</strong>, dann «Zahlungsdatei (pain.001)» herunterladen.</li>
                        <li>Im <strong>Raiffeisen E-Banking</strong> unter Zahlungen die Datei hochladen, kontrollieren und visieren.</li>
                        <li>Beim nächsten <strong>Bankabgleich</strong> erscheinen die Belastungen einzeln und werden mit den Auszahlungsbuchungen verknüpft.</li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- 16. Settings --}}
        <div id="settings" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">16. Settings</h3>
            <p class="text-sm text-gray-600 mb-3">Unter Settings findest du drei Bereiche: <strong>Labels</strong>, <strong>Vorlagen</strong> und <strong>System</strong>.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Labels</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Verwalte die Kategorien und Typen, die im System verwendet werden:</p>
                    <ul class="text-sm text-gray-600 list-disc list-inside mt-1 space-y-0.5">
                        <li><strong>Genres:</strong> Musikgenres für Tracks</li>
                        <li><strong>Kont. Typ:</strong> Kontakttypen (Artist, Label, Venue, etc.)</li>
                        <li><strong>Org. Typen:</strong> Organisationstypen</li>
                        <li><strong>Projekt Typ:</strong> Projekttypen (Release, Event, Administration)</li>
                        <li><strong>Vertragstypen:</strong> Vertragstypen (Label, Publishing, Management, etc.)</li>
                    </ul>
                    <p class="text-sm text-gray-600 mt-1">Jeder Label-Typ hat einen Namen, eine Farbe und eine Reihenfolge. Ein Typ kann nur gelöscht werden, wenn er nicht mehr verwendet wird.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorlagen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Vorlagen beschleunigen die Erstellung neuer Einträge:</p>
                    <ul class="text-sm text-gray-600 list-disc list-inside mt-1 space-y-0.5">
                        <li><strong>Kontopläne:</strong> Vorlagen für Buchhaltungs-Konten. Beim Erstellen einer neuen Buchhaltung werden die Konten aus der Vorlage übernommen.</li>
                        <li><strong>Rechnungsvorlagen:</strong> Layout und Standardwerte für Rechnungen (Absender, Bankverbindung, Zahlungsbedingungen, optional QR-Code-Bild für den Einzahlungsschein).</li>
                        <li><strong>Vertragsvorlagen:</strong> Vertragstexte mit vordefinierten Parteien, Status und Bedingungen. Beim Erstellen eines Vertrags füllt die Vorlage automatisch alle Felder aus.</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">System</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Unter <strong>Settings &rarr; System</strong> findest du:</p>
                    <ul class="text-sm text-gray-600 list-disc list-inside mt-1 space-y-0.5">
                        <li><strong>Favicon &amp; Cursor:</strong> Lade ein eigenes Favicon hoch (wird im Browser-Tab angezeigt). Optional kann das Favicon auch als Mauszeiger verwendet werden.</li>
                        <li><strong>Systeminfo:</strong> Laravel-Version, PHP-Version, Datenbank und Umgebung.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- 17. Kampagnen & Adresskreise --}}
        <div id="adresskreise" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">17. Kampagnen & Adresskreise</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Das Kampagnen-Modul erm&ouml;glicht den Versand von E-Mail-Kampagnen an Gruppen von Kontakten und Organisationen. Der Bereich besteht aus drei Teilen: <strong>Kampagnen</strong>, <strong>Kampagnenvorlagen</strong> und <strong>Adresskreise</strong>.</p>

            <div class="space-y-4">
                {{-- Kampagnen --}}
                <div class="border-b border-gray-200 dark:border-gray-700 pb-3">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">Kampagnen</h4>
                    <div class="space-y-2">
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Kampagne erstellen</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Erstelle eine neue Kampagne mit <strong>Name</strong>, <strong>Typ</strong> (E-Mail oder Brief), <strong>Sprache</strong> (DE/FR/EN), <strong>Betreff</strong> und <strong>Inhalt</strong> (HTML). Optional kannst du Absendername, Absender-E-Mail und Reply-To-Adresse angeben.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorlage verwenden</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">W&auml;hle beim Erstellen eine <strong>Kampagnenvorlage</strong> aus, um Betreff und Inhalt automatisch zu &uuml;bernehmen. Die Inhalte k&ouml;nnen danach frei angepasst werden.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Adresskreis zuweisen</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Weise der Kampagne einen <strong>Adresskreis</strong> zu, um die Empf&auml;nger festzulegen. Die Kampagne wird an alle Mitglieder des Adresskreises gesendet, die eine E-Mail-Adresse haben.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Platzhalter</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Im Betreff und Inhalt k&ouml;nnen Platzhalter verwendet werden, die beim Versand automatisch pro Empf&auml;nger ersetzt werden: <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">{name}</code>, <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">{first_name}</code>, <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">{last_name}</code>, <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">{email}</code>, <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">{organization}</code>.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Duplizieren</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Eine bestehende Kampagne kann &uuml;ber die Detailseite dupliziert werden, um eine &auml;hnliche Kampagne schnell zu erstellen.</p>
                        </div>
                    </div>
                </div>

                {{-- E-Mail-Versand --}}
                <div class="border-b border-gray-200 dark:border-gray-700 pb-3">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">E-Mail-Versand (Brevo)</h4>
                    <div class="space-y-2">
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Voraussetzungen</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">F&uuml;r den Versand wird ein <strong>Brevo-Konto</strong> mit g&uuml;ltigem API-Key ben&ouml;tigt (Einrichtung in der <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">.env</code>-Datei). Die Kampagne muss einen <strong>Adresskreis</strong>, <strong>Betreff</strong> und <strong>Inhalt</strong> haben.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Test-Versand</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Auf der Detailseite einer Kampagne kannst du eine <strong>Test-E-Mail</strong> an eine beliebige Adresse senden. Der Betreff wird mit <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1 rounded">[TEST]</code> markiert. Platzhalter werden mit Beispielwerten gef&uuml;llt.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Kampagne senden</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">&Uuml;ber den <strong>&laquo;Kampagne senden&raquo;</strong>-Button auf der Detailseite wird die Kampagne an alle Empf&auml;nger im zugewiesenen Adresskreis gesendet. Der Versand erfolgt synchron &mdash; die Seite l&auml;dt, sobald alle E-Mails verarbeitet sind.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Versandprotokoll</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Nach dem Versand zeigt das <strong>Versandprotokoll</strong> den Status jeder einzelnen E-Mail: zugestellt, fehlgeschlagen oder ausstehend. Fehler werden mit der Fehlermeldung angezeigt.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Status</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Eine Kampagne durchl&auml;uft die Status: <strong>Entwurf</strong> &rarr; <strong>Wird gesendet</strong> &rarr; <strong>Gesendet</strong>. Falls der Versand unterbrochen wird, kann er &uuml;ber &laquo;Erneut senden&raquo; fortgesetzt werden.</p>
                        </div>
                    </div>
                </div>

                {{-- Kampagnenvorlagen --}}
                <div class="border-b border-gray-200 dark:border-gray-700 pb-3">
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">Kampagnenvorlagen</h4>
                    <div class="space-y-2">
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorlage erstellen</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Unter <strong>Settings &rarr; Kampagnenvorlagen</strong> k&ouml;nnen wiederverwendbare E-Mail-Vorlagen erstellt werden. Jede Vorlage hat einen <strong>Namen</strong>, <strong>Betreff</strong> und <strong>HTML-Inhalt</strong>.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorlagen verwenden</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Beim Erstellen oder Bearbeiten einer Kampagne kann eine Vorlage ausgew&auml;hlt werden, deren Betreff und Inhalt automatisch &uuml;bernommen werden.</p>
                        </div>
                    </div>
                </div>

                {{-- Adresskreise --}}
                <div>
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">Adresskreise</h4>
                    <div class="space-y-2">
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Adresskreis erstellen</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Erstelle einen neuen Adresskreis mit <strong>Name</strong> und <strong>Beschreibung</strong>. Optional kannst du Organisationen und Projekte verkn&uuml;pfen.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">Mitglieder hinzuf&uuml;gen</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Auf der Detailseite eines Adresskreises kannst du Kontakte und Organisationen als Mitglieder hinzuf&uuml;gen. Nutze die erweiterte Filterung nach Name, E-Mail, Ort, Typ, Genre oder Projekt, um gezielt Mitglieder auszuw&auml;hlen.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">E-Mail-Adressen &uuml;berschreiben</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Pro Mitglied kann eine alternative E-Mail-Adresse hinterlegt werden, die f&uuml;r Kampagnen anstelle der Standard-E-Mail verwendet wird.</p>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100">CSV/Excel-Export</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Exportiere die Mitgliederliste eines Adresskreises als CSV-Datei (Excel-kompatibel) mit Namen, E-Mails und Genres.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 18. Darstellung --}}
        <div id="darstellung" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">18. Darstellung (Dark Mode)</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Unter <strong>Settings &rarr; Darstellung</strong> kannst du das Farbschema des Admin Panels anpassen.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Farbschema w&auml;hlen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Drei Optionen stehen zur Verf&uuml;gung:</p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside mt-1 space-y-0.5">
                        <li><strong>Hell:</strong> Helles Design mit weissem Hintergrund</li>
                        <li><strong>Dunkel:</strong> Dunkles Design mit dunklem Hintergrund &ndash; augenschonend bei wenig Licht</li>
                        <li><strong>System:</strong> Passt sich automatisch an die Einstellung deines Betriebssystems an (Standard)</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Speicherung</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Die Einstellung wird im Browser gespeichert und bleibt &uuml;ber Sitzungen hinweg erhalten.</p>
                </div>
            </div>
        </div>

        {{-- 19. Navigation --}}
        <div id="navigation" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">19. Navigation</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Die Navigation befindet sich als horizontale Leiste am oberen Bildschirmrand.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Hauptmen&uuml;</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Die Hauptnavigation enth&auml;lt: Dashboard, Kontakte, Organisationen, Dokumente. Diese sind direkt anklickbar.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Dropdown-Men&uuml;s</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Bereiche mit Untermen&uuml;s &ouml;ffnen sich als Dropdown: <strong>Projekte</strong> (Projekte, Aufgaben, Vertr&auml;ge, Musik, Submissions, Logos, Fotos), <strong>Finanzen</strong> (Rechnungen, Ausgaben, Buchhaltung, Rebeat-Matcher, Saldi &amp; Auszahlungen), <strong>Kampagnen</strong> (Kampagnen, Adresskreise) und <strong>Settings</strong> (Labels, Vorlagen, Profil, Darstellung, System).</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Mobile Ansicht</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Auf mobilen Ger&auml;ten &ouml;ffnest du die Navigation &uuml;ber das <strong>Hamburger-Men&uuml;</strong> (drei Striche) oben links.</p>
                </div>
            </div>
        </div>

        {{-- 20. Benutzerverwaltung --}}
        <div id="benutzerverwaltung" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">20. Benutzerverwaltung</h3>
            <p class="text-sm text-gray-600 mb-3">Unter <strong>Benutzerverwaltung</strong> in der Sidebar findest du verschiedene Werkzeuge und Informationen zur Systemverwaltung.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Benutzeranleitung</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Diese Seite hier — die vollständige Dokumentation aller Funktionen des TYL Admin Panels.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Change Log</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Zeigt die Versionshistorie des Systems. Hier siehst du, welche neuen Funktionen, Änderungen und Fehlerbehebungen in jeder Version vorgenommen wurden.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Passwort ändern</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Öffnet die Profilseite, auf der du dein Passwort und deine E-Mail-Adresse ändern kannst.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Logfile (Aktivitätslog)</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Das Logfile zeigt alle &Auml;nderungen im System in chronologischer Reihenfolge. F&uuml;r jeden Eintrag siehst du:</p>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside mt-1 space-y-0.5">
                        <li><strong>Datum:</strong> Zeitpunkt der &Auml;nderung</li>
                        <li><strong>Benutzer:</strong> Wer die &Auml;nderung vorgenommen hat</li>
                        <li><strong>Aktion:</strong> Erstellt, Ge&auml;ndert oder Gel&ouml;scht</li>
                        <li><strong>Bereich:</strong> Welcher Datentyp betroffen ist (z.B. Kontakt, Vertrag, Rechnung)</li>
                        <li><strong>Eintrag:</strong> Name des betroffenen Datensatzes</li>
                        <li><strong>Feld:</strong> Welches Feld ge&auml;ndert wurde &ndash; wird auf Deutsch angezeigt (z.B. &laquo;Vorname&raquo; statt &laquo;first_name&raquo;)</li>
                        <li><strong>Alter / Neuer Wert:</strong> Der bisherige und der neue Wert des Felds</li>
                    </ul>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Du kannst das Logfile nach Aktion, Bereich, Datum und Suchbegriff filtern. Alle Aktionen &ndash; auch in Adresskreisen und Kampagnen &ndash; werden automatisch protokolliert.</p>
                </div>
            </div>
        </div>

    </div>

        {{-- 21. Content-Planer --}}
        <div id="content-planer" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 scroll-mt-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">21. Content-Planer & Vorschau</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Planung und Vorschau von Social-Media-Beiträgen für Instagram, Facebook und X/Twitter.</p>
            <div class="space-y-3">
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Beitrag erstellen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Wähle eine Plattform (Instagram, Facebook, X), setze einen optionalen internen Titel, die Caption, Hashtags und ein Planungsdatum. Status: Entwurf, Geplant oder Veröffentlicht.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Bilder hinzufügen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Lade Bilder direkt hoch, oder wähle aus der Bilddatenbank: <strong>Fotos</strong> (aus Ordnern), <strong>Artworks</strong> und <strong>Artwork-Logos</strong>. Reihenfolge per Drag &amp; Drop anpassbar.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorschau teilen</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Über <strong>«Teilen»</strong> generierst Du einen öffentlichen Link. Darüber wird der Beitrag als <strong>Feed-Simulation</strong> der gewählten Plattform gezeigt &ndash; so, wie er später im echten Feed aussehen könnte.</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-800 dark:text-gray-100">Vorschau-Features</h4>
                    <ul class="text-sm text-gray-600 dark:text-gray-300 list-disc list-inside mt-1 space-y-0.5">
                        <li><strong>Plattform-Look:</strong> Eigenes Design pro Plattform (IG dunkel mit Gradient-Avatar, FB hell, X kompakt mit Verified-Checkmark)</li>
                        <li><strong>Karussell:</strong> Bei mehreren Bildern erscheinen Pfeile, Punkte, ein Zähler (1 / 5) und das Mehrbild-Stapel-Icon</li>
                        <li><strong>Navigation:</strong> Pfeiltasten ←/→ oder Swipe auf Touch-Geräten</li>
                        <li><strong>Seitenverhältnis-Toggle:</strong> Original, 1:1, 4:5, 9:16 oder 1.91:1 &ndash; zeigt, wie die Plattform das Bild zuschneiden würde</li>
                        <li><strong>Mobile-Rahmen:</strong> Ein optischer Telefon-Rahmen, damit Du siehst, wie es am Handy aussieht</li>
                        <li><strong>Caption-Highlighting:</strong> @mentions, #hashtags und URLs werden eingefärbt, lange Captions werden mit &bdquo;… mehr&ldquo; gekürzt</li>
                        <li><strong>Scheduling-Badge:</strong> Geplantes Datum prominent über dem Feed</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    {{-- Zurück nach oben --}}
    <div class="mt-6 text-center">
        <a href="#" class="text-sm text-gray-400 hover:text-gray-600 dark:text-gray-300">Nach oben</a>
    </div>
</div>
@endsection
