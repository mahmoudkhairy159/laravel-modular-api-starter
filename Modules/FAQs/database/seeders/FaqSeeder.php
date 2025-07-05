<?php

namespace Modules\FAQs\database\seeders;

use Illuminate\Database\Seeder;
use Modules\FAQs\App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            // FAQs related to 'Account Management'
            [
                'question_en' => 'How do I edit my profile information?',
                'answer_en' => 'You can edit your profile information by going to the account settings and selecting the "Profile Information" tab.',
                'question_sv' => 'Hur redigerar jag min profilinformation?',
                'answer_sv' => 'Du kan redigera din profilinformation genom att gå till kontoinställningarna och välja fliken "Profilinformation".',
                'question_de' => 'Wie bearbeite ich meine Profilinformationen?',
                'answer_de' => 'Sie können Ihre Profilinformationen bearbeiten, indem Sie zu den Kontoeinstellungen gehen und die Registerkarte "Profilinformationen" auswählen.',
                'question_nb' => 'Hvordan redigerer jeg profilinformasjonen min?',
                'answer_nb' => 'Du kan redigere profilinformasjonen din ved å gå til kontoinnstillingene og velge fanen "Profilinformasjon".',
                'question_nn' => 'Korleis redigerer eg profilinformasjonen min?',
                'answer_nn' => 'Du kan redigere profilinformasjonen din ved å gå til kontoinnstillingane og velje fana "Profilinformasjon".',
                'question_da' => 'Hvordan redigerer jeg mine profiloplysninger?',
                'answer_da' => 'Du kan redigere dine profiloplysninger ved at gå til kontoindstillinger og vælge fanen "Profiloplysninger".',
                'question_fi' => 'Miten muokkaan profiilitietojani?',
                'answer_fi' => 'Voit muokata profiilitietojasi menemällä tilin asetuksiin ja valitsemalla "Profiilitiedot" -välilehden.',
                'topic_id' => 1,  // Account Management
            ],

            [
                'question_en' => 'How do I reset my password?',
                'answer_en' => 'You can reset your password by going to the account settings and selecting the "Reset Password" option.',
                'question_sv' => 'Hur återställer jag mitt lösenord?',
                'answer_sv' => 'Du kan återställa ditt lösenord genom att gå till kontoinställningarna och välja alternativet "Återställ lösenord".',
                'question_de' => 'Wie setze ich mein Passwort zurück?',
                'answer_de' => 'Sie können Ihr Passwort zurücksetzen, indem Sie zu den Kontoeinstellungen gehen und die Option "Passwort zurücksetzen" auswählen.',
                'question_nb' => 'Hvordan tilbakestiller jeg passordet mitt?',
                'answer_nb' => 'Du kan tilbakestille passordet ditt ved å gå til kontoinnstillingene og velge alternativet "Tilbakestill passord".',
                'question_nn' => 'Korleis tilbakestiller eg passordet mitt?',
                'answer_nn' => 'Du kan tilbakestille passordet ditt ved å gå til kontoinnstillingane og velje alternativet "Tilbakestill passord".',
                'question_da' => 'Hvordan nulstiller jeg min adgangskode?',
                'answer_da' => 'Du kan nulstille din adgangskode ved at gå til kontoindstillinger og vælge muligheden "Nulstil adgangskode".',
                'question_fi' => 'Miten nollaan salasanani?',
                'answer_fi' => 'Voit nollata salasanasi menemällä tilin asetuksiin ja valitsemalla "Nollaa salasana" -vaihtoehdon.',
                'topic_id' => 1,  // Account Management
            ],
            [
                'question_en' => 'How do I change my account activity status?',
                'answer_en' => 'To change your account activity status, go to the account settings and find the "Change Account Activity" option at the bottom.',
                'question_sv' => 'Hur ändrar jag min kontoaktivitetsstatus?',
                'answer_sv' => 'För att ändra din kontoaktivitetsstatus, gå till kontoinställningarna och hitta alternativet "Ändra kontoaktivitet" längst ner.',
                'question_de' => 'Wie ändere ich meinen Kontoaktivitätsstatus?',
                'answer_de' => 'Um Ihren Kontoaktivitätsstatus zu ändern, gehen Sie zu den Kontoeinstellungen und suchen Sie die Option "Kontoaktivität ändern" am unteren Rand.',
                'question_nb' => 'Hvordan endrer jeg kontoaktivitetsstatusen min?',
                'answer_nb' => 'For å endre kontoaktivitetsstatusen din, gå til kontoinnstillingene og finn alternativet "Endre kontoaktivitet" nederst.',
                'question_nn' => 'Korleis endrar eg kontoaktivitetsstatusen min?',
                'answer_nn' => 'For å endre kontoaktivitetsstatusen din, gå til kontoinnstillingane og finn alternativet "Endre kontoaktivitet" nedst.',
                'question_da' => 'Hvordan ændrer jeg min kontoaktivitetsstatus?',
                'answer_da' => 'For at ændre din kontoaktivitetsstatus, gå til kontoindstillinger og find muligheden "Skift kontoaktivitet" i bunden.',
                'question_fi' => 'Miten muutan tilini aktiivisuustilaa?',
                'answer_fi' => 'Muuttaaksesi tilisi aktiivisuustilaa, mene tilin asetuksiin ja etsi "Muuta tilin aktiivisuutta" -vaihtoehto alhaalta.',
                'topic_id' => 1,  // Account Management
            ],

            // FAQs related to 'Privacy and Security'
            [
                'question_en' => 'How can I protect my account from being hacked?',
                'answer_en' => 'Use a strong password, and be cautious of suspicious links or emails.',
                'question_sv' => 'Hur kan jag skydda mitt konto från att bli hackat?',
                'answer_sv' => 'Använd ett starkt lösenord och var försiktig med misstänkta länkar eller e-postmeddelanden.',
                'question_de' => 'Wie kann ich mein Konto vor Hackern schützen?',
                'answer_de' => 'Verwenden Sie ein sicheres Passwort und seien Sie vorsichtig bei verdächtigen Links oder E-Mails.',
                'question_nb' => 'Hvordan kan jeg beskytte kontoen min mot å bli hacket?',
                'answer_nb' => 'Bruk et sterkt passord og vær forsiktig med mistenkelige lenker eller e-poster.',
                'question_nn' => 'Korleis kan eg beskytte kontoen min mot å bli hacka?',
                'answer_nn' => 'Bruk eit sterkt passord og ver forsiktig med mistenkjelege lenker eller e-postar.',
                'question_da' => 'Hvordan kan jeg beskytte min konto mod at blive hacket?',
                'answer_da' => 'Brug en stærk adgangskode og vær forsigtig med mistænkelige links eller e-mails.',
                'question_fi' => 'Miten voin suojata tilini hakkereilta?',
                'answer_fi' => 'Käytä vahvaa salasanaa ja ole varovainen epäilyttävien linkkien tai sähköpostien kanssa.',
                'topic_id' => 2,  // Privacy and Security
            ],

            // FAQs related to 'Posting Content'
            [
                'question_en' => 'How do I add a new Thought?',
                'answer_en' => 'Click the "Share your ideas" button, write your thought and choose "Photo", and select the image you want to upload.',
                'question_sv' => 'Hur lägger jag till en ny tanke?',
                'answer_sv' => 'Klicka på knappen "Dela dina idéer", skriv din tanke och välj "Foto", och välj bilden du vill ladda upp.',
                'question_de' => 'Wie füge ich einen neuen Gedanken hinzu?',
                'answer_de' => 'Klicken Sie auf die Schaltfläche "Teilen Sie Ihre Ideen", schreiben Sie Ihren Gedanken und wählen Sie "Foto", und wählen Sie das Bild aus, das Sie hochladen möchten.',
                'question_nb' => 'Hvordan legger jeg til en ny tanke?',
                'answer_nb' => 'Klikk på "Del ideene dine"-knappen, skriv tanken din og velg "Bilde", og velg bildet du vil laste opp.',
                'question_nn' => 'Korleis legg eg til ein ny tanke?',
                'answer_nn' => 'Klikk på "Del ideane dine"-knappen, skriv tanken din og vel "Bilete", og vel biletet du vil laste opp.',
                'question_da' => 'Hvordan tilføjer jeg en ny tanke?',
                'answer_da' => 'Klik på knappen "Del dine idéer", skriv din tanke og vælg "Foto", og vælg det billede, du vil uploade.',
                'question_fi' => 'Miten lisään uuden ajatuksen?',
                'answer_fi' => 'Napsauta "Jaa ideasi" -painiketta, kirjoita ajatuksesi ja valitse "Kuva", ja valitse kuva, jonka haluat ladata.',
                'topic_id' => 3,  // Posting Content
            ],
            [
                'question_en' => 'How do I start a new Initiative?',
                'answer_en' => 'Click the "Start an initiative" button, fill your initiative form data, and click on the "Next" button.',
                'question_sv' => 'Hur startar jag ett nytt initiativ?',
                'answer_sv' => 'Klicka på knappen "Starta ett initiativ", fyll i ditt initiativformulär och klicka på knappen "Nästa".',
                'question_de' => 'Wie starte ich eine neue Initiative?',
                'answer_de' => 'Klicken Sie auf die Schaltfläche "Initiative starten", füllen Sie Ihr Initiativeformular aus und klicken Sie auf die Schaltfläche "Weiter".',
                'question_nb' => 'Hvordan starter jeg et nytt initiativ?',
                'answer_nb' => 'Klikk på "Start et initiativ"-knappen, fyll ut initiativskjemaet ditt og klikk på "Neste"-knappen.',
                'question_nn' => 'Korleis startar eg eit nytt initiativ?',
                'answer_nn' => 'Klikk på "Start eit initiativ"-knappen, fyll ut initiativskjemaet ditt og klikk på "Neste"-knappen.',
                'question_da' => 'Hvordan starter jeg et nyt initiativ?',
                'answer_da' => 'Klik på knappen "Start et initiativ", udfyld dit initiativformular og klik på knappen "Næste".',
                'question_fi' => 'Miten aloitan uuden aloitteen?',
                'answer_fi' => 'Napsauta "Aloita aloite" -painiketta, täytä aloitelomakkeesi tiedot ja napsauta "Seuraava" -painiketta.',
                'topic_id' => 3,  // Posting Content
            ],
            [
                'question_en' => 'How do I create a new Group?',
                'answer_en' => 'Click the "Community" Icon, and navigate to the groups button, then click "Create new Group" button, fill your group form data, and click on the "Next" button.',
                'question_sv' => 'Hur skapar jag en ny grupp?',
                'answer_sv' => 'Klicka på ikonen "Gemenskap" och navigera till gruppknappen, klicka sedan på knappen "Skapa ny grupp", fyll i ditt gruppformulär och klicka på knappen "Nästa".',
                'question_de' => 'Wie erstelle ich eine neue Gruppe?',
                'answer_de' => 'Klicken Sie auf das Symbol "Gemeinschaft" und navigieren Sie zur Gruppenschaltfläche, klicken Sie dann auf die Schaltfläche "Neue Gruppe erstellen", füllen Sie Ihr Gruppenformular aus und klicken Sie auf die Schaltfläche "Weiter".',
                'question_nb' => 'Hvordan oppretter jeg en ny gruppe?',
                'answer_nb' => 'Klikk på "Fellesskap"-ikonet og naviger til gruppeknappen, klikk deretter på "Opprett ny gruppe"-knappen, fyll ut gruppeskjemaet ditt og klikk på "Neste"-knappen.',
                'question_nn' => 'Korleis opprettar eg ei ny gruppe?',
                'answer_nn' => 'Klikk på "Fellesskap"-ikonet og naviger til gruppeknappen, klikk deretter på "Opprett ny gruppe"-knappen, fyll ut gruppeskjemaet ditt og klikk på "Neste"-knappen.',
                'question_da' => 'Hvordan opretter jeg en ny gruppe?',
                'answer_da' => 'Klik på "Fællesskab"-ikonet og naviger til gruppeknappen, klik derefter på knappen "Opret ny gruppe", udfyld dit gruppeformular og klik på knappen "Næste".',
                'question_fi' => 'Miten luon uuden ryhmän?',
                'answer_fi' => 'Napsauta "Yhteisö"-kuvaketta ja siirry ryhmät-painikkeeseen, napsauta sitten "Luo uusi ryhmä" -painiketta, täytä ryhmälomakkeesi tiedot ja napsauta "Seuraava" -painiketta.',
                'topic_id' => 3,  // Posting Content
            ],

            [
                'question_en' => 'How do I add a new Event on the map?',
                'answer_en' => 'Click the "Mark on map" button, fill in your event form data, and click the "Next" button.',
                'question_sv' => 'Hur lägger jag till ett nytt evenemang på kartan?',
                'answer_sv' => 'Klicka på knappen "Markera på kartan", fyll i ditt evenemangsformulär och klicka på knappen "Nästa".',
                'question_de' => 'Wie füge ich ein neues Ereignis auf der Karte hinzu?',
                'answer_de' => 'Klicken Sie auf die Schaltfläche "Auf Karte markieren", füllen Sie Ihr Ereignisformular aus und klicken Sie auf die Schaltfläche "Weiter".',
                'question_nb' => 'Hvordan legger jeg til en ny hendelse på kartet?',
                'answer_nb' => 'Klikk på "Merk på kart"-knappen, fyll ut hendelsesformularet ditt og klikk på "Neste"-knappen.',
                'question_nn' => 'Korleis legg eg til ei ny hending på kartet?',
                'answer_nn' => 'Klikk på "Merk på kart"-knappen, fyll ut hendingsskjemaet ditt og klikk på "Neste"-knappen.',
                'question_da' => 'Hvordan tilføjer jeg en ny begivenhed på kortet?',
                'answer_da' => 'Klik på knappen "Markér på kort", udfyld dit begivenhedsformular og klik på knappen "Næste".',
                'question_fi' => 'Miten lisään uuden tapahtuman kartalle?',
                'answer_fi' => 'Napsauta "Merkitse kartalle" -painiketta, täytä tapahtumalomakkeesi tiedot ja napsauta "Seuraava" -painiketta.',
                'topic_id' => 3,  // Posting Content
            ],

            // FAQs related to 'Notifications'
            [
                'question_en' => 'How do I turn off notifications?',
                'answer_en' => 'Go to your account settings and disable notifications from the "Notifications" tab.',
                'question_sv' => 'Hur stänger jag av aviseringar?',
                'answer_sv' => 'Gå till dina kontoinställningar och inaktivera aviseringar från fliken "Aviseringar".',
                'question_de' => 'Wie schalte ich Benachrichtigungen aus?',
                'answer_de' => 'Gehen Sie zu Ihren Kontoeinstellungen und deaktivieren Sie Benachrichtigungen auf der Registerkarte "Benachrichtigungen".',
                'question_nb' => 'Hvordan slår jeg av varsler?',
                'answer_nb' => 'Gå til kontoinnstillingene dine og deaktiver varsler fra "Varsler"-fanen.',
                'question_nn' => 'Korleis slår eg av varsel?',
                'answer_nn' => 'Gå til kontoinnstillingane dine og deaktiver varsel frå "Varsel"-fana.',
                'question_da' => 'Hvordan slår jeg notifikationer fra?',
                'answer_da' => 'Gå til dine kontoindstillinger og deaktiver notifikationer fra fanen "Notifikationer".',
                'question_fi' => 'Miten kytken ilmoitukset pois päältä?',
                'answer_fi' => 'Mene tilisi asetuksiin ja poista ilmoitukset käytöstä "Ilmoitukset"-välilehdestä.',
                'topic_id' => 4,  // Notifications
            ],

            // FAQs related to 'Community Guidelines'
            [
                'question_en' => 'What kind of content is not allowed?',
                'answer_en' => 'Content that violates our community guidelines, such as hate speech or illegal activities, is not allowed.',
                'question_sv' => 'Vilken typ av innehåll är inte tillåtet?',
                'answer_sv' => 'Innehåll som bryter mot våra gemenskapsriktlinjer, såsom hatprat eller olagliga aktiviteter, är inte tillåtet.',
                'question_de' => 'Welche Art von Inhalten ist nicht erlaubt?',
                'answer_de' => 'Inhalte, die gegen unsere Gemeinschaftsrichtlinien verstoßen, wie Hassreden oder illegale Aktivitäten, sind nicht erlaubt.',
                'question_nb' => 'Hvilken type innhold er ikke tillatt?',
                'answer_nb' => 'Innhold som bryter med retningslinjene for fellesskapet vårt, som hatefulle ytringer eller ulovlige aktiviteter, er ikke tillatt.',
                'question_nn' => 'Kva slags innhald er ikkje tillate?',
                'answer_nn' => 'Innhald som bryt med retningslinjene for fellesskapet vårt, som hatefulle ytringar eller ulovlege aktivitetar, er ikkje tillate.',
                'question_da' => 'Hvilken slags indhold er ikke tilladt?',
                'answer_da' => 'Indhold, der overtræder vores fællesskabsretningslinjer, såsom hadefuld tale eller ulovlige aktiviteter, er ikke tilladt.',
                'question_fi' => 'Millainen sisältö ei ole sallittua?',
                'answer_fi' => 'Sisältö, joka rikkoo yhteisöohjeita, kuten vihapuhe tai laittomat toimet, ei ole sallittua.',
                'topic_id' => 5,  // Community Guidelines
            ],
        ];


        foreach ($faqs as $faq) {
            Faq::create([
                'topic_id' => $faq['topic_id'],
                'en' => [
                    'question' => $faq['question_en'],
                    'answer' => $faq['answer_en'],
                ],

                'sv' => [
                    'question' => $faq['question_sv'],
                    'answer' => $faq['answer_sv'],
                ],
                'de' => [
                    'question' => $faq['question_de'],
                    'answer' => $faq['answer_de'],
                ],
                'nb' => [
                    'question' => $faq['question_nb'],
                    'answer' => $faq['answer_nb'],
                ],
                'nn' => [
                    'question' => $faq['question_nn'],
                    'answer' => $faq['answer_nn'],
                ],
                'da' => [
                    'question' => $faq['question_da'],
                    'answer' => $faq['answer_da'],
                ],
                'fi' => [
                    'question' => $faq['question_fi'],
                    'answer' => $faq['answer_fi'],
                ],

            ]);
        }
        
    }
}
