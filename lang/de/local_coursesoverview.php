<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * German strings.
 *
 * @package    local_coursesoverview
 * @copyright  2026 BSD GmbH
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accesssince'] = 'Zugang seit';
$string['actiondone'] = 'Erledigt';
$string['actionrelease'] = 'Wieder freigeben';
$string['allstartlater'] = 'Alle in dieser Gruppe beginnen später, siehe unten.';
$string['applyfilters'] = 'Filtern';
$string['backtooverview'] = 'Zurück zur Kursübersicht';
$string['certificatebold'] = 'Ohne Platzhalter: Name und Datum fett';
$string['certificatebutton'] = 'Teilnahmebestätigungen ({$a})';
$string['certificatedefault'] = 'Allgemeine Vorlage';
$string['certificatedefault_desc'] = 'Für Module ohne eigene Vorlage und für Kurse ohne Auftrag. Leer lassen, wenn es ' .
    'dort keine Bestätigungen geben soll.';
$string['certificatefailed'] = 'Die Teilnahmebestätigungen konnten nicht erstellt werden. Ist die Vorlage ein PDF?';
$string['certificatefile'] = 'Teilnahmebestätigung {$a}';
$string['certificatefontsize'] = 'Ohne Platzhalter: Schriftgröße in Punkt';
$string['certificatemodule'] = 'Vorlage für {$a}';
$string['certificatemodule_desc'] = 'Statt der allgemeinen Vorlage. Leer lassen für die allgemeine.';
$string['certificatenone'] = 'In diesem Kurs hat noch niemand abgeschlossen.';
$string['certificatenotemplate'] = 'Für diesen Kurs ist keine Vorlage für Teilnahmebestätigungen hinterlegt.';
$string['certificatepos'] = 'Ohne Platzhalter: Position von Name und Datum';
$string['certificatepos_desc'] = 'Nur für Vorlagen ohne Platzhalter. Vier Zahlen in Millimetern von der linken oberen ' .
    'Ecke: Name nach rechts und nach unten, dann Datum nach rechts und nach unten. Gemessen bis zur Grundlinie, also ' .
    'der Unterkante der Buchstaben ohne Unterlängen. Beispiel: 18,5 84,8 30,8 142,4';
$string['certificatepos_module_desc'] = 'Wie bei der allgemeinen Vorlage. Leer lassen, um deren Position zu nehmen.';
$string['certificatepreview'] = 'Vorschau mit Raster öffnen';
$string['certificatepreviewfile'] = 'Vorschau Teilnahmebestätigung';
$string['certificates'] = 'Teilnahmebestätigungen';
$string['certificates_desc'] = 'PDF-Vorlagen für die Teilnahmebestätigungen, eine Datei je Person mit ihrem eigenen ' .
    'Abschlussdatum, alle zusammen als ZIP. So entsteht eine Vorlage: In Word an die Stelle des Namens {name} und an ' .
    'die Stelle des Datums {date} schreiben, in der Schrift, Größe und Ausrichtung, die der Text haben soll, und in ' .
    'weißer Schriftfarbe, damit die Platzhalter in Word nicht stören; in den fertigen Bestätigungen sind sie ganz ' .
    'entfernt. Dann als PDF speichern und hier hochladen. ' .
    'Weitere Platzhalter: {firstname}, {lastname}, {company}, {course}, {module}, {title}. Der Text beginnt dort, wo ' .
    'der Platzhalter beginnt; {name:center} setzt ihn auf dessen Mitte, {name:right} an dessen Ende. Moodle kennt ' .
    'keine Anrede, der Text sollte also ohne „Herr“ und „Frau“ auskommen. Nach dem Speichern zeigt die Vorschau mit ' .
    'Raster, wo alles landet.';
$string['certificatesample'] = 'Beispieltext';
$string['certificatesamplefirstname'] = 'Erika';
$string['certificatesamplelastname'] = 'Mustermann';
$string['certificatesamplename'] = 'Erika Mustermann';
$string['certificateshort'] = 'TB';
$string['certificatesingle'] = 'Teilnahmebestätigung als PDF';
$string['certificatetemplate'] = 'Vorlage (PDF)';
$string['certificatezip'] = 'Teilnahmebestätigungen {$a}';
$string['colemail'] = 'E-Mail-Adresse';
$string['colfirstname'] = 'Vorname';
$string['colfullname'] = 'Vorname und Nachname';
$string['colignore'] = 'Wird nicht gebraucht';
$string['collastfirst'] = 'Nachname, Vorname';
$string['collastname'] = 'Nachname';
$string['colnamemail'] = 'Name und Adresse in einer Zelle';
$string['colrole'] = 'Rolle';
$string['colstartdate'] = 'Startdatum';
$string['completed_lastseen'] = 'Kurs abgeschlossen / Zuletzt im Kurs';
$string['completedparticipants'] = 'Abgeschlossene Teilnehmer';
$string['completiondisabled'] = 'Die Abschlussverfolgung ist in diesem Kurs deaktiviert.';
$string['completionrate'] = 'Abschlussquote (%)';
$string['completions'] = 'Letzte Abschlüsse';
$string['completions_desc'] = 'Jeder Kursabschluss einzeln, über alle Kurse, der neueste oben. Die Mail kommt erst, wenn '
    . 'ein Kurs ganz fertig ist, hier steht jeder Abschluss, sobald er passiert. Die Bearbeitungszeit ist die Zeit, die die '
    . 'Lernpakete melden, plus die Dauer der Testversuche. Ein offen gelassenes Fenster zählt mit, sie zeigt also die '
    . 'Größenordnung, nicht die Minute.';
$string['completionscount'] = '{$a} Abschlüsse';
$string['completionscount_one'] = '1 Abschluss';
$string['completionsdate'] = 'Abgeschlossen am';
$string['completionslastdays'] = 'Letzte {$a} Tage';
$string['completionsnone'] = 'In diesem Zeitraum gibt es keine Kursabschlüsse.';
$string['completionsperiod'] = 'Zeitraum';
$string['completionstatus'] = 'Abschlussstatus';
$string['completionsworktime'] = 'Bearbeitungszeit';
$string['completionsworktimeminutes'] = 'Bearbeitungszeit (min)';
$string['correct'] = 'Korrigieren';
$string['correctafter'] = 'Nachher';
$string['correctback'] = 'Zurück zur Teilnehmerseite';
$string['correctbacklist'] = 'Zurück zu den Personen des Auftrags';
$string['correctbefore'] = 'Vorher';
$string['correctcheck'] = 'Prüfen';
$string['correctheading'] = 'Angaben korrigieren: {$a}';
$string['correctheld'] = 'Die Zugangsdaten gehen weiter wie geplant am {$a->date} um {$a->time} Uhr raus, an die korrigierte '
    . 'Adresse.';
$string['correctlist_help'] = 'Alle Personen, die dieser Auftrag angelegt oder eingeschrieben hat. Falsch übermittelte Namen oder '
    . 'Adressen werden hier korrigiert, ohne das Konto zu löschen: Einschreibung, Gruppen und Fortschritt bleiben erhalten.';
$string['correctloggedin'] = 'Diese Person hat sich schon angemeldet und muss künftig den neuen Benutzernamen {$a} verwenden.';
$string['correctmailed'] = 'Neue Zugangsdaten an {$a} verschickt.';
$string['correctmailfailed'] = 'Die Mail konnte nicht verschickt werden. Der stündliche Vorgang versucht es erneut.';
$string['correctnothing'] = 'Es hat sich nichts geändert, und es sollen keine neuen Zugangsdaten raus.';
$string['correctpassword'] = 'Das Passwort unten wird nur jetzt angezeigt und nirgends gespeichert. Geben Sie es weiter, bevor Sie '
    . 'die Seite verlassen.';
$string['correctpeople'] = 'Angaben korrigieren';
$string['correctpersonheading'] = 'Angaben von {$a} korrigieren';
$string['correctresend'] = 'Zugangsdaten';
$string['correctresend_help'] = 'Neue Zugangsdaten ersetzen das bisherige Passwort. Nur behalten, wenn die alten angekommen sind.';
$string['correctresenddirect'] = 'Neue Zugangsdaten an die korrigierte Adresse senden';
$string['correctresendlist'] = 'Neue Zugangsdaten hier anzeigen';
$string['correctresendnone'] = 'Zugangsdaten behalten';
$string['correctreused'] = 'Das Konto bestand schon vor diesem Auftrag und bekommt hier keine neuen Zugangsdaten.';
$string['correctsave'] = 'Speichern';
$string['correctsaved'] = 'Angaben von {$a} korrigiert.';
$string['correctstate'] = 'Zugangsdaten';
$string['correctstatedue'] = 'Noch nicht verschickt';
$string['correctstatelist'] = 'Als Liste zurückgegeben';
$string['correctstatereused'] = 'Vorhandenes Konto';
$string['correctstatesent'] = 'Verschickt am {$a}';
$string['correctstatewaiting'] = 'Warten auf den {$a->date}, {$a->time} Uhr';
$string['correcttaken'] = 'Der Benutzername {$a} gehört bereits zu einem anderen Konto.';
$string['coursedone'] = 'Kurs „{$a}“ ist erledigt und für die Teilnehmer verborgen.';
$string['coursereleased'] = 'Kurs „{$a}“ ist wieder freigegeben.';
$string['coursesoverview:createorder'] = 'Auftrag samt zugehörigem Kurs anlegen';
$string['coursesoverview:view'] = 'Kursübersicht sehen';
$string['deletechecked'] = 'Ich habe die Liste geprüft';
$string['deleteconfirm'] = 'Kurs und aufgeführte Konten endgültig löschen';
$string['deletedone'] = 'Kurs „{$a->course}“ gelöscht, {$a->users} Nutzerkonten entfernt.';
$string['deletedone_one'] = 'Kurs „{$a->course}“ gelöscht, 1 Nutzerkonto entfernt.';
$string['deleteheading'] = 'Kurs löschen: {$a}';
$string['deleteirreversible'] = 'Das Löschen lässt sich nicht rückgängig machen. Prüfen Sie beide Listen.';
$string['deletenotdone'] = 'Nur erledigte Kurse können hier gelöscht werden. Markieren Sie den Kurs zuerst als erledigt.';
$string['deletenousers'] = 'Es wird kein Nutzerkonto gelöscht, nur der Kurs.';
$string['deleteunchecked'] = 'Bitte bestätigen Sie zuerst, dass Sie die Liste geprüft haben.';
$string['deleteusers'] = 'Diese {$a} Nutzerkonten werden endgültig gelöscht';
$string['deleteusers_one'] = 'Dieses Nutzerkonto wird endgültig gelöscht';
$string['delimiterauto'] = 'Selbst erkennen';
$string['delimitercomma'] = 'Komma';
$string['delimitersemicolon'] = 'Semikolon';
$string['delimiterspace'] = 'Leerzeichen';
$string['delimitertab'] = 'Tabulator';
$string['donedate'] = 'Erledigt am';
$string['exportexcel'] = 'Nach Excel exportieren';
$string['keepadmin'] = 'Administrator';
$string['keepcourses'] = 'noch in {$a} weiteren Kursen eingeschrieben';
$string['keepcourses_one'] = 'noch in einem weiteren Kurs eingeschrieben';
$string['keepguest'] = 'Gastzugang';
$string['keeprole'] = 'Rolle außerhalb dieses Kurses';
$string['keepself'] = 'Ihr eigenes Konto';
$string['keepusers'] = 'Diese {$a} bleiben erhalten';
$string['keepusers_one'] = 'Dieses bleibt erhalten';
$string['neworder'] = 'Auftrag anlegen';
$string['nocourses'] = 'Derzeit keine laufenden Kurse.';
$string['nocoursesmatch'] = 'Keine Kurse entsprechen dem Filter.';
$string['nocriteria'] = 'Für diesen Kurs sind keine Abschlusskriterien definiert.';
$string['nogroup'] = 'Ohne Gruppe';
$string['noparticipants'] = 'Keine Teilnehmer vorhanden.';
$string['noticebody'] = 'Text';
$string['noticebody_default'] = '<p>Guten Tag {firstname} {lastname},</p><p>für die Online-Unterweisung '
    . '<strong>{module}</strong> haben soeben folgende Personen ihre Zugangsdaten per E-Mail '
    . 'erhalten:</p>{participants}<p>Den Stand der Bearbeitung sehen Sie im Kurs unter {link}.</p><p>Mit freundlichen '
    . 'Grüßen<br>{sitename}</p>';
$string['noticebody_desc'] = 'Platzhalter wie in der Mail mit den Zugangsdaten, dazu {participants} für die Liste der '
    . 'Personen mit Name und Adresse und {count} für ihre Anzahl. {firstname} und {lastname} sind hier der Name des '
    . 'Organisators. {startdate} ist der Beginn des Kurses.';
$string['noticeheading'] = 'Info an Organisatoren';
$string['noticeheading_desc'] = 'Text der Mail an die Organisatoren. Ob sie rausgeht, wird beim Anlegen eines Auftrags und '
    . 'bei jeder Nachmeldung mit dem Haken „Organisatoren informieren“ entschieden. Sie geht raus, sobald die Zugangsdaten '
    . 'verschickt sind, eine Mail je Organisator und Versand. Organisatoren in Gruppen erfahren nur von ihren Gruppen, '
    . 'Organisatoren ohne Gruppe von allen.';
$string['noticesubject'] = 'Betreff';
$string['noticesubject_default'] = 'Zugangsdaten verschickt: {module}';
$string['noticesubject_desc'] = 'Dieselben Platzhalter wie im Text.';
$string['notifybody'] = 'Im Kurs "{$a->fullname}" ({$a->shortname}) haben alle {$a->total} Teilnehmer/innen abgeschlossen.

Kursende: {$a->enddate}

Teilnehmerliste: {$a->url}
Excel-Export: {$a->exporturl}';
$string['notifyemails'] = 'Empfänger der Abschlussmeldung';
$string['notifyemails_desc'] = 'Adressen, die eine Meldung erhalten, sobald in einem Kurs alle '
    . 'Teilnehmer/innen abgeschlossen haben. Mehrere durch Komma trennen, leer lassen schaltet die '
    . 'Meldung ab. Ein Moodle-Konto ist nicht nötig, ein Sammelpostfach genügt.';
$string['notifysubject'] = 'Kurs vollständig abgeschlossen: {$a}';
$string['orderabnr'] = 'AB-Nummer';
$string['orderadd_help'] = 'Kurs, Firma, AB-Nummer und Benutzernamen kommen aus dem Auftrag. Wie die Zugangsdaten der '
    . 'Nachgemeldeten rausgehen, lässt sich neu wählen.';
$string['orderaddcreate'] = 'Konten anlegen und einschreiben';
$string['orderaddeddone'] = 'In „{$a->course}“ nachgemeldet. Neue Konten: {$a->created}, vorhandene Konten eingeschrieben: '
    . '{$a->reused}.';
$string['orderaddheading'] = 'Teilnehmer nachmelden: {$a}';
$string['orderaddpeople'] = 'Teilnehmer nachmelden';
$string['orderallskipped'] = 'Alle Zeilen sind ausgelassen, es gibt nichts anzulegen.';
$string['orderalreadyincourse'] = '{$a} ist bereits in diesem Kurs eingeschrieben.';
$string['orderback'] = 'Zurück';
$string['orderbox'] = 'Auftrag';
$string['orderboxinfo'] = '{$a->company}, AB {$a->abnr}, angelegt am {$a->created}.';
$string['orderboxschedule'] = 'Alle Termine';
$string['orderboxscheduleentry'] = '{$a->date}: {$a->count}';
$string['orderboxwaiting'] = 'Zugangsdaten für {$a->count} Personen warten auf den {$a->date}, {$a->time} Uhr.';
$string['orderboxwaiting_one'] = 'Zugangsdaten für 1 Person warten auf den {$a->date}, {$a->time} Uhr.';
$string['orderboxwaitingspread'] = 'Zugangsdaten für {$a->count} Personen warten, verteilt auf {$a->days} Tage: als '
    . 'Nächstes {$a->firstcount} am {$a->first}, zuletzt am {$a->last}, jeweils {$a->time} Uhr.';
$string['ordercheck'] = 'Gegen Moodle prüfen';
$string['ordercheck_help'] = 'Jede Zeile ist jetzt mit den vorhandenen Konten abgeglichen. Rote Zeilen halten den Auftrag auf. '
    . 'Rollen lassen sich hier noch ändern, und Zeilen, die nicht angelegt werden sollen, lassen sich auslassen; beides gilt beim '
    . 'Anlegen sofort.';
$string['ordercheckcount'] = '{$a->total} Zeilen, davon halten {$a->blocked} den Auftrag auf.';
$string['ordercheckcount_one'] = '1 Zeile, davon halten {$a->blocked} den Auftrag auf.';
$string['ordercheckheading'] = 'Prüfung';
$string['ordercolumn'] = 'Spalte {$a}';
$string['ordercolumns'] = 'Was in den Spalten steht';
$string['ordercolumns_help'] = 'Die Zuordnung unten ist aus der eingefügten Liste geraten. Korrigieren Sie, was danebenliegt, und '
    . 'aktualisieren Sie.';
$string['ordercompany'] = 'Firma';
$string['ordercontinue'] = 'Weiter';
$string['ordercourseexists'] = 'Ein Kurs mit dem Kurznamen „{$a}“ existiert bereits.';
$string['ordercoursefailed'] = 'Der Kurs ließ sich nicht aus seiner Vorlage anlegen.';
$string['ordercreate'] = 'Kurs und Konten anlegen';
$string['ordercredentialsfile'] = 'Zugangsdaten';
$string['ordercredentialsgone'] = 'Die Liste der Zugangsdaten ist nicht mehr verfügbar. Sie wird nur in der Sitzung vorgehalten, '
    . 'in der der Auftrag angelegt wurde.';
$string['orderdelimiter'] = 'Trennzeichen';
$string['orderdelivery'] = 'Zugangsdaten';
$string['orderdelivery_help'] = 'Ob die Zugangsdaten an die Adressen aus der Liste gehen oder als Liste zum Versand von Hand '
    . 'zurückkommen. Frei wählbar, auch wenn sich mehrere Personen eine Adresse teilen.';
$string['orderdeliverydirect'] = 'An die Teilnehmer senden';
$string['orderdeliverylist'] = 'Als Liste zurückgeben';
$string['orderdone'] = 'Kurs „{$a->course}“ angelegt. Neue Konten: {$a->created}, vorhandene Konten eingeschrieben: {$a->reused}.';
$string['orderdownload'] = 'Zugangsdaten als Excel herunterladen';
$string['orderduplicateemail'] = 'Diese Adresse steht {$a}-mal in der Liste.';
$string['orderduplicateusername'] = 'Benutzername „{$a}“ kommt in dieser Liste mehrfach vor.';
$string['orderduplicateusernamehint'] = 'Bei geteilten Adressen als Benutzernamen vorname.nachname wählen.';
$string['orderemailpattern'] = 'Adressschema';
$string['orderemailpattern_help'] = 'Optional. Wie der Kunde seine Adressen bildet, zum Beispiel vorname.nachname@kunde.de. '
    . 'Verstanden werden vorname und nachname, v und n für die Anfangsbuchstaben und * für Beliebiges; nur die Domain prüft nur '
    . 'die Domain. Umlaute dürfen als ae oder a geschrieben sein. Abweichende Adressen werden in der Prüfung markiert, halten den '
    . 'Auftrag aber nicht auf.';
$string['orderenddate'] = 'Kursende';
$string['orderendfromstart'] = 'Beginn + {$a} Monate';
$string['orderendfromstart_one'] = 'Beginn + 1 Monat';
$string['ordererrorabnr'] = 'Die AB-Nummer fehlt.';
$string['ordererrorcategory'] = 'Für das Modul „{$a}“ ist kein Kursbereich hinterlegt, und der Vorlagenkurs liefert auch keinen.';
$string['ordererrorcompany'] = 'Der Firmenname fehlt oder enthält nichts, was in einen Kurzname passt.';
$string['ordererrordate'] = 'Beginn und Ende müssen beide ein Datum sein.';
$string['ordererrorlist'] = 'Die Teilnehmerliste ist leer.';
$string['ordererrormodule'] = 'Bitte wählen Sie ein Modul.';
$string['ordererrorrange'] = 'Der Kurs kann nicht enden, bevor er beginnt.';
$string['ordererrortemplate'] = 'Es gibt keinen Kurs mit dem Kurznamen „{$a}“, also nichts zum Kopieren.';
$string['orderexists'] = 'Benutzername „{$a->username}“ gehört bereits zu einem Konto: {$a->name}, angelegt am {$a->created}.';
$string['orderexistscourses'] = 'Eingeschrieben in: {$a}.';
$string['orderfullname'] = 'Vollständiger Name';
$string['ordergotocourse'] = 'Zum Kurs';
$string['ordergotoparticipants'] = 'Zur Teilnehmerliste';
$string['ordergroupentry'] = '{$a->name} ({$a->count})';
$string['ordergroupexisting'] = '{$a->name} ({$a->count}, schon im Kurs)';
$string['ordergroupfailed'] = '{$a} konnte nicht in die Gruppe eingetragen werden.';
$string['ordergroupheads'] = 'Zeilen ohne Adresse sind Gruppenüberschriften';
$string['ordergroupsdone'] = '{$a->members} Personen auf {$a->groups} Gruppen verteilt.';
$string['ordergroupsdone_one'] = '1 Person in eine Gruppe eingeteilt.';
$string['ordergroupsdone_onegroup'] = '{$a->members} Personen in eine Gruppe eingeteilt.';
$string['ordergroupsline'] = 'Gruppen: {$a}';
$string['orderhasheader'] = 'Erste Zeile benennt die Spalten';
$string['orderheld'] = 'Die Zugangsdaten für {$a->count} Personen gehen am {$a->date} um {$a->time} Uhr raus. Bis dahin '
    . 'geht keine Mail raus, und der Kurs öffnet für sie erst an diesem Tag.';
$string['orderheld_one'] = 'Die Zugangsdaten für 1 Person gehen am {$a->date} um {$a->time} Uhr raus. Bis dahin geht keine '
    . 'Mail raus, und der Kurs öffnet für sie erst an diesem Tag.';
$string['orderheldspread'] = 'Die Zugangsdaten für {$a->count} Personen gehen jeweils an ihrem Startdatum um {$a->time} '
    . 'Uhr raus, verteilt auf {$a->days} Tage vom {$a->first} bis {$a->last}. Bis dahin geht keine Mail raus, und der Kurs '
    . 'öffnet für jede Person erst an ihrem Startdatum. Alle Termine stehen im Auftragskasten auf dem Abschlussstatus.';
$string['orderinvalidemail'] = '„{$a}“ ist keine Adresse.';
$string['orderinvalidstart'] = 'Startdatum „{$a}“ nicht lesbar, erwartet wird etwa 02.12.2026.';
$string['orderlist'] = 'Teilnehmerliste';
$string['orderlist_help'] = 'Fügen Sie die Liste so ein, wie der Kunde sie geschickt hat, eine Person je Zeile.';
$string['orderlistready'] = 'Die Passwörter unten werden nur jetzt angezeigt und nirgends gespeichert. Laden Sie die Liste '
    . 'herunter, bevor Sie die Seite verlassen.';
$string['ordermailbody'] = 'Text';
$string['ordermailbody_default'] = '<p>Guten Tag {firstname} {lastname},</p><p>{company} hat Sie zur Online-Unterweisung '
    . '<strong>{module}</strong> auf {sitename} angemeldet. Die Unterweisung steht Ihnen ab sofort bis zum '
    . '<strong>{enddate}</strong> zur Verfügung.</p><p>Ihre Zugangsdaten:<br>Benutzername: '
    . '<strong>{username}</strong><br>Passwort: <strong>{password}</strong></p><p>Hier geht es direkt zur Unterweisung: '
    . '{link}<br>Beim ersten Anmelden werden Sie gebeten, ein eigenes Passwort zu vergeben.</p><p>Bitte bearbeiten Sie alle '
    . 'Lerninhalte und Teilprüfungen bis zum {enddate}. Sie müssen nicht alles an einem Stück erledigen, bereits abgeschlossene '
    . 'Inhalte bleiben erhalten.</p><p>Bei Fragen erreichen Sie uns unter {supportemail}.</p><p>Mit freundlichen '
    . 'Grüßen<br>{sitename}</p>';
$string['ordermailbody_desc'] = 'Platzhalter: {firstname}, {lastname}, {username}, {password}, {course}, {module}, {title}, '
    . '{company}, {startdate}, {enddate}, {link}, {sitename}, {supportemail}. {title} ist der Titel des Moduls aus der Modulliste, '
    . 'ohne Titel sein Name. {link} führt direkt in den Kurs, {supportemail} ist die Support-Adresse aus den '
    . 'Website-Einstellungen. Eine eigene Signatur gehört mit in diesen Text.';
$string['ordermailed'] = '{$a} Mails mit Zugangsdaten verschickt.';
$string['ordermailed_one'] = '1 Mail mit Zugangsdaten verschickt.';
$string['ordermailfailed'] = 'Nicht jede Mail ging raus. Der stündliche Versand versucht es erneut.';
$string['ordermailheading'] = 'Mail mit den Zugangsdaten';
$string['ordermailsubject'] = 'Betreff';
$string['ordermailsubject_default'] = 'Ihre Zugangsdaten zur Online-Unterweisung {module}';
$string['ordermailsubject_desc'] = 'Dieselben Platzhalter wie im Text.';
$string['ordermailtaken'] = 'Diese Adresse nutzen bereits {$a} andere Konten.';
$string['ordermailtakenone'] = 'Diese Adresse nutzt bereits ein anderes Konto.';
$string['ordermissingemail'] = 'Adresse fehlt.';
$string['ordermissingemailcolumn'] = 'Keine Spalte enthält die E-Mail-Adresse.';
$string['ordermissingname'] = 'Name unvollständig.';
$string['ordermissingnamecolumn'] = 'Keine Spalte enthält den Nachnamen.';
$string['ordermodule'] = 'Modul';
$string['ordermodules'] = 'Bestellbare Module';
$string['ordermodules_desc'] = 'Ein Modul je Zeile, Felder durch einen senkrechten Strich getrennt: Name, Kurzname des '
    . 'Vorlagenkurses, ID des Kursbereichs, Präfix des erzeugten Kurznamens und wahlweise ein Titel für die Mails. Ohne '
    . 'Kursbereich landet der neue Kurs dort, wo seine Vorlage liegt. Der Name erscheint im Formular, in der Auftragsübersicht und '
    . 'über {module} im Kursnamen, der Titel nur in den Mails über {title}.<br />Beispiel: <code>Grundmodul | OJU_Vorlage_GM | 12 '
    . '| OJU_GM | Sicheres Arbeiten an elektrischen Anlagen</code>';
$string['ordermonths'] = 'Laufzeit in Monaten';
$string['ordermonths_desc'] = 'Füllt das Kursende beim Anlegen vor und bleibt je Auftrag änderbar.';
$string['ordernolines'] = 'Aus der eingefügten Liste ließ sich nichts lesen.';
$string['ordernomanualenrol'] = 'Der neue Kurs hat keine manuelle Einschreibung, es konnte niemand eingeschrieben werden.';
$string['ordernomodules'] = 'Es ist noch kein Modul eingerichtet. Ein Auftrag braucht mindestens eines.';
$string['ordernopeople'] = 'Die Liste ergibt niemanden. Prüfen Sie das Trennzeichen und die Zuordnung.';
$string['ordernotcreated'] = 'Konto „{$a}“ wurde nicht angelegt.';
$string['ordernotes'] = 'Hinweise';
$string['ordernotify'] = 'Organisatoren informieren';
$string['ordernotify_help'] = 'Die Organisatoren des Kurses bekommen eine Mail mit den Namen, sobald die Zugangsdaten '
    . 'dieses Vorgangs per Mail verschickt sind, ohne Passwörter. Nur beim Versand an die Teilnehmer. Den Text gibt es '
    . 'unter Einstellungen, Info an Organisatoren.';
$string['ordernousername'] = 'Aus dieser Zeile lässt sich kein Benutzername bilden.';
$string['orderpattern'] = 'Muster für den vollständigen Kursnamen';
$string['orderpattern_desc'] = 'Platzhalter: {module}, {company}, {abnr}, {shortname}. Leer lassen, wenn der Kurzname für beides '
    . 'reichen soll.';
$string['orderpatterncount'] = '{$a->flagged} von {$a->total} Adressen passen nicht zum Schema {$a->pattern}.';
$string['orderpatterncount_one'] = '1 von {$a->total} Adressen passt nicht zum Schema {$a->pattern}.';
$string['orderpatterndomain'] = 'Die Domain passt nicht zum Adressschema, erwartet @{$a}.';
$string['orderpatternguess'] = 'Die meisten Adressen der Liste folgen dem Schema {$a->pattern} ({$a->hits} von {$a->total}).';
$string['orderpatternmismatch'] = 'Passt nicht zum Adressschema, erwartet etwa {$a}.';
$string['orderpatternuse'] = 'Damit prüfen';
$string['orderpeople'] = 'Was gelesen wurde';
$string['orderpeoplecount'] = '{$a->total} Personen, davon {$a->flawed} mit Hinweisen.';
$string['orderpeoplecount_one'] = '1 Person, davon {$a->flawed} mit Hinweisen.';
$string['orderrefused'] = 'Es wurde noch nichts angelegt. Die roten Zeilen unten halten den Auftrag weiter auf: in der Liste '
    . 'korrigieren oder auslassen.';
$string['orderrelease'] = 'Jetzt freischalten und senden';
$string['orderreleaseconfirm'] = 'Die Einschreibungen öffnen sofort, und die Zugangsdaten für {$a->count} Personen gehen jetzt '
    . 'raus statt am {$a->date} um {$a->time} Uhr. Fortfahren?';
$string['orderreleaseconfirm_one'] = 'Die Einschreibungen öffnen sofort, und die Zugangsdaten für 1 Person gehen jetzt raus statt '
    . 'am {$a->date} um {$a->time} Uhr. Fortfahren?';
$string['orderreleaseconfirmspread'] = 'Die Einschreibungen öffnen sofort, und die Zugangsdaten für {$a->count} Personen gehen '
    . 'jetzt raus statt an ihren Startdaten vom {$a->first} bis {$a->last}. Fortfahren?';
$string['orderreleased'] = 'Kurs freigeschaltet, Zugangsdaten für {$a} Personen verschickt.';
$string['orderreleased_one'] = 'Kurs freigeschaltet, Zugangsdaten für 1 Person verschickt.';
$string['orderreuse'] = 'Vorhandenes Konto verwenden und nur einschreiben';
$string['orderreused'] = 'Das vorhandene Konto wird weiterverwendet und bekommt keine neuen Zugangsdaten.';
$string['orderreusehint'] = 'Ein vorhandenes Konto behalten darf nur ein Organisator.';
$string['orderrow'] = 'Zeile';
$string['orderruntime'] = 'Laufzeit';
$string['orderscheme'] = 'Benutzernamen';
$string['orderscheme_help'] = 'Die Adresse ist der einfachere Weg, geht aber nur einmal je Person. Ein geteiltes Postfach braucht '
    . 'deshalb vorname.nachname.';
$string['orderschemeemail'] = 'E-Mail-Adresse';
$string['orderschemename'] = 'vorname.nachname';
$string['orderscreated'] = 'Angelegt';
$string['orderscreator'] = 'Angelegt von';
$string['ordersdeleted'] = '{$a->shortname} (gelöscht am {$a->date})';
$string['ordersdeletedundated'] = '{$a->shortname} (gelöscht)';
$string['ordersdelivery'] = 'Zugangsdaten';
$string['ordersdeliveryboth'] = 'Mail und Liste';
$string['ordersdeliverylist'] = 'Liste';
$string['ordersdeliverymail'] = 'Mail';
$string['ordersendtime'] = 'Versanduhrzeit';
$string['ordersendtime_desc'] = 'Bei einem Kursbeginn in der Zukunft gehen die Zugangsdaten am Starttag zu dieser Uhrzeit raus, '
    . 'genauer beim ersten stündlichen Lauf danach. Der Kurs selbst öffnet schon um 0 Uhr.';
$string['ordershortname'] = 'Kurzname des Kurses';
$string['orderskip'] = 'Auslassen';
$string['orderskipped'] = 'Ausgelassen, für diese Zeile wird nichts angelegt.';
$string['orderskippedcount'] = '{$a} Zeilen werden ausgelassen.';
$string['orderskippedcount_one'] = '1 Zeile wird ausgelassen.';
$string['ordersorganisers'] = 'Organisatoren';
$string['ordersremove'] = 'Eintrag entfernen';
$string['ordersremoveconfirm'] = 'Den Auftrag {$a->shortname} von {$a->company} (AB-Nummer {$a->abnr}) endgültig aus der Liste '
    . 'entfernen? Konten und Kurse sind davon nicht betroffen.';
$string['ordersremovecourse'] = 'Der Kurs dieses Auftrags existiert noch. Nur Aufträge, deren Kurs gelöscht ist, lassen sich aus '
    . 'der Liste entfernen.';
$string['ordersremoved'] = 'Auftrag {$a} aus der Liste entfernt.';
$string['ordersstarts'] = 'beginnt am {$a}';
$string['orderstart'] = 'Beginn';
$string['orderstartafterend'] = 'Startdatum {$a} liegt nach dem Kursende.';
$string['orderstartdate'] = 'Kursbeginn';
$string['orderstartdate_help'] = 'Ein Beginn in der Zukunft hält die Einschreibung zurück und die Zugangsdaten mit ihr.';
$string['orderstartmoved'] = 'Startdatum {$a->given} liegt davor, beginnt am {$a->start}.';
$string['orderstartpassword'] = 'Start-Passwort';
$string['orderupdate'] = 'Aktualisieren';
$string['orderusername'] = 'Benutzername';
$string['orderwithoutcourse'] = 'Der Kurs dieses Auftrags existiert nicht mehr.';
$string['organiser'] = 'Organisator';
$string['organisers'] = 'Organisatoren';
$string['origin'] = 'Herkunft';
$string['originnone'] = 'Ohne Auftrag';
$string['originorder'] = 'Mit Auftrag';
$string['overview'] = 'Kursübersicht';
$string['pluginname'] = 'Schulungsverwaltung';
$string['progressheader'] = 'Abschnitte abgeschlossen / Gesamt';
$string['remind_help'] = 'Erinnert werden nur Teilnehmer, die den Kurs noch nicht abgeschlossen haben. Automatische Erinnerungen '
    . 'gehen zur Versanduhrzeit der Zugangsdaten raus. Wer in den letzten zwei Tagen eine Erinnerung bekommen hat, auch eine von '
    . 'Hand, bekommt keine automatische, zwei Erinnerungen am selben Tag ergeben also eine Mail.';
$string['reminderafter'] = 'Tage nach der Einschreibung';
$string['reminderafter_desc'] = 'Zahlen mit Komma getrennt, z. B. 14, 28. Gezählt ab der Einschreibung jeder einzelnen Person, '
    . 'passend für Kurse, in die über lange Zeit nach und nach Leute kommen. Leer für keine.';
$string['reminderafter_help'] = 'Gezählt ab der Einschreibung jeder einzelnen Person. Zahlen mit Komma getrennt. Eingetragene Tage '
    . 'gelten statt der Einstellungen, ein leeres Feld ohne Haken heißt keine.';
$string['reminderbefore'] = 'Tage vor dem Kursende';
$string['reminderbefore_desc'] = 'Zahlen mit Komma getrennt, z. B. 14, 3. Gezählt vom jeweils aktuellen Kursende, ein verlängerter '
    . 'Kurs erinnert also erneut. Leer für keine.';
$string['reminderbefore_help'] = 'Gezählt vom aktuellen Kursende, nach einer Verlängerung beginnt es neu. Zahlen mit Komma '
    . 'getrennt. Eingetragene Tage gelten statt der Einstellungen, ein leeres Feld ohne Haken heißt keine.';
$string['reminderbody'] = 'Text';
$string['reminderbody_default'] = '<p>Guten Tag {firstname} {lastname},</p><p>Ihre Online-Unterweisung <strong>{module}</strong> '
    . 'auf {sitename} ist noch nicht abgeschlossen. Sie steht Ihnen noch bis zum <strong>{enddate}</strong> zur '
    . 'Verfügung.</p><p>Hier geht es direkt zur Unterweisung: {link}<br>Ihr Benutzername: <strong>{username}</strong></p><p>Falls '
    . 'Sie Ihr Passwort vergessen haben, können Sie es auf der Anmeldeseite zurücksetzen. Bei Fragen erreichen Sie uns unter '
    . '{supportemail}.</p><p>Mit freundlichen Grüßen<br>{sitename}</p>';
$string['reminderbody_desc'] = 'Platzhalter: {firstname}, {lastname}, {username}, {course}, {module}, {title}, {company}, '
    . '{startdate}, {enddate}, {daysleft}, {link}, {sitename}, {supportemail}. {title} ist der Titel des Moduls aus der '
    . 'Modulliste, ohne Titel sein Name. {daysleft} ist die Zahl der Tage bis zum Kursende.';
$string['reminderboxafter'] = '{$a} Tage nach der Einschreibung';
$string['reminderboxbefore'] = '{$a} Tage vor Kursende';
$string['reminderboxinfo'] = 'Erinnerungen: {$a}.';
$string['reminderboxnone'] = 'Keine automatischen Erinnerungen.';
$string['remindercompleted'] = 'Abgeschlossen';
$string['reminderconfirm'] = '{$a} Personen bekommen jetzt eine Erinnerung.';
$string['reminderconfirm_one'] = '1 Person bekommt jetzt eine Erinnerung.';
$string['reminderdefault'] = 'Wie in den Einstellungen ({$a})';
$string['reminderfailed'] = 'Nicht jede Mail ging raus.';
$string['reminderhad'] = 'Erinnert';
$string['reminderheading'] = 'Erinnerungen';
$string['reminderheading_desc'] = 'Erinnerungen an Teilnehmer, die ihren Kurs noch nicht abgeschlossen haben, nur in Kursen aus '
    . 'Aufträgen. Jeder Kurs kann auf seiner Erinnerungsseite eigene Tage bekommen. Aufträge von vor den Erinnerungen haben keine, '
    . 'bis sie dort eingeschaltet werden.';
$string['reminderinvaliddays'] = '„{$a}“ ist keine Liste von Tagen. Erlaubt sind Zahlen von 1 bis 999, mit Komma getrennt.';
$string['reminderjoined'] = 'Eingeschrieben';
$string['reminderkindafter'] = '{$a->date}, {$a->days} Tage nach der Einschreibung';
$string['reminderkindafter_one'] = '{$a->date}, 1 Tag nach der Einschreibung';
$string['reminderkindbefore'] = '{$a->date}, {$a->days} Tage vor Kursende';
$string['reminderkindbefore_one'] = '{$a->date}, 1 Tag vor Kursende';
$string['reminderkindmanual'] = '{$a->date}, von Hand';
$string['remindernext'] = 'Nächste Erinnerung';
$string['remindernextat'] = '{$a->date}, {$a->time} Uhr';
$string['remindernobody'] = 'Niemand ausgewählt, der noch offen ist.';
$string['remindernoend'] = 'keins';
$string['remindernone'] = 'keine';
$string['remindernopeople'] = 'Niemand zu erinnern: Der Kurs hat keine Teilnehmer oder keine Abschlussverfolgung.';
$string['reminderopen'] = 'offen';
$string['reminderpeople'] = 'Teilnehmer';
$string['reminderpreview'] = 'So sieht die Mail für {$a} aus:';
$string['reminders'] = 'Erinnerungen';
$string['reminderschedule'] = 'Zeitplan';
$string['reminderscheduled'] = 'Erinnerungen gespeichert.';
$string['remindersend'] = 'Erinnerung senden';
$string['remindersendnow'] = 'Jetzt senden';
$string['remindersent'] = '{$a} Erinnerungen verschickt.';
$string['remindersent_one'] = '1 Erinnerung verschickt.';
$string['remindersubject'] = 'Betreff';
$string['remindersubject_default'] = 'Erinnerung: Online-Unterweisung {module}';
$string['remindersubject_desc'] = 'Dieselben Platzhalter wie im Text.';
$string['remindheading'] = 'Erinnerungen: {$a}';
$string['roleboth'] = 'Organisator und Teilnehmer';
$string['roleorganiser'] = 'Organisator';
$string['roleparticipant'] = 'Teilnehmer';
$string['settings'] = 'Einstellungen';
$string['settingsorders'] = 'Aufträge und Module';
$string['startlaterheading'] = 'Beginnen später ({$a})';
$string['startlaterinfo'] = 'Diese Personen sind schon angemeldet, ihr Zugang öffnet aber erst an ihrem Startdatum. Bis '
    . 'dahin können sie nichts bearbeiten. Für den Abschluss des Kurses zählen sie bereits mit.';
$string['startslater'] = 'Beginnt am {$a}';
$string['statusactive'] = 'Laufend';
$string['statuscompleted'] = 'Abgeschlossen';
$string['statusdeleted'] = 'Gelöscht';
$string['statusdone'] = 'Erledigt';
$string['statusdoneon'] = 'Erledigt am {$a}';
$string['statusendingsoon'] = 'Endet demnächst, nicht abgeschlossen';
$string['statushidden'] = 'Verborgen';
$string['statusinprogress'] = 'Begonnen, nicht abgeschlossen';
$string['statusnotstarted'] = 'Nicht begonnen';
$string['statusoverdue'] = 'Beendet, nicht abgeschlossen';
$string['statuspast'] = 'Beendet';
$string['statustodo'] = 'Handlungsbedarf';
$string['statustosettle'] = 'Abgeschlossen, noch nicht erledigt';
$string['statusupcoming'] = 'Beginnt später';
$string['tasknotifycompleted'] = 'Meldung über vollständig abgeschlossene Kurse';
$string['tasksendcredentials'] = 'Fällige Zugangsdaten aus Aufträgen verschicken';
$string['tasksendreminders'] = 'Fällige Erinnerungen aus Aufträgen verschicken';
$string['totalparticipants'] = 'Gesamtteilnehmer';
$string['withoutparticipants'] = 'Kurse ohne Teilnehmer anzeigen';
