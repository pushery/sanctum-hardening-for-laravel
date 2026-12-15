<?php

declare(strict_types=1);

return [
    // The detail of the problem document a throttled request is answered with.
    'throttled' => 'Te veel verzoeken. Een nieuw verzoek kan worden verstuurd zodra de tijd in de header Retry-After voorbij is.',
    // The detail of the problem document a write is answered with where the tier allows no writes.
    'writes_refused' => 'Dit niveau staat geen verzoeken toe die schrijven of verwijderen.',
    // The self-service screen of a user's tokens.
    'screen' => [
        'heading' => 'API-tokens',
        'intro' => 'Een token kan wat zijn bevoegdheden noemen, en nooit meer dan je account.',
        'name' => 'Naam',
        'abilities' => 'Bevoegdheden',
        'lifetime' => 'Looptijd',
        'days' => '{1} :count dag|[2,*] :count dagen',
        'no_expiry' => 'Geen vervaldatum',
        'mint' => 'Token aanmaken',
        'copy_now' => 'Kopieer het token nu. Het wordt alleen deze ene keer getoond.',
        // The label of the field that shows a new token once. WireKit names the copy button beside it after it.
        'new_token' => 'Token',
        'minted' => 'Het token is aangemaakt.',
        'revoke' => 'Intrekken',
        'revoke_named' => ':name intrekken',
        'confirm_revoke' => 'Dit token intrekken? Verzoeken die het gebruiken, werken dan niet meer.',
        'revoked' => 'Het token is ingetrokken.',
        'not_revoked' => 'Er is geen token ingetrokken.',
        'rotate' => 'Vernieuwen',
        'rotate_named' => ':name vernieuwen',
        'confirm_rotate' => 'Dit token door een nieuw vervangen? Het werkt nog :overlap, zodat wat het gebruikt het nieuwe kan overnemen.',
        'overlap' => 'Na het vernieuwen werkt het oude token nog',
        'hours' => '{1} :count uur|[2,*] :count uur',
        'rotated' => 'Een nieuw token vervangt het. Het oude werkt tot het tijdstip dat ernaast staat.',
        'not_rotated' => 'Er is geen token vervangen.',
        'replaced_until' => 'Vervangen, werkt tot :date',
        'none' => 'Nog geen tokens.',
        'prefix' => 'Prefix',
        'expires' => 'Verloopt',
        'last_used' => 'Laatst gebruikt',
        'recent' => 'Recente verzoeken',
        // The requests a gateway in front of the API refused for a token, listed under its latest requests where the
        // application counts them: the line that heads them, with the period counted, and one line for each reason.
        'refusals' => [
            'heading_hours' => '{1} Door de gateway geweigerd in het afgelopen uur|[2,*] Door de gateway geweigerd in de afgelopen :count uur',
            'heading_days' => '{1} Door de gateway geweigerd in de afgelopen 24 uur|[2,*] Door de gateway geweigerd in de afgelopen :count dagen',
            'unauthenticated' => 'Geen geldige sleutel: :count',
            'forbidden' => 'Niet toegestaan voor deze sleutel: :count',
            'rate_limited' => 'Boven een limiet: :count',
            'overloaded' => 'Server overbelast: :count',
            'unavailable' => 'Dienst niet beschikbaar: :count',
            'blocked' => 'Route geblokkeerd: :count',
            'unknown_route' => 'Onbekende route: :count',
            'malformed' => 'Ongeldig verzoek: :count',
        ],
        'never' => 'Nooit',
        'not_recorded' => 'Niet bijgehouden',
        'networks' => 'Netwerken',
        'networks_hint' => 'Optioneel. Eén adres of netwerk per regel, zoals 203.0.113.7 of 10.0.0.0/8. Het token werkt dan alleen vanaf daar.',
        'only_from' => 'Alleen vanaf :networks',
        // How a date and a moment read on the screen, in the reader's language. German writes
        // "Uhr" after a clock time.
        'formats' => [
            'date' => 'll',
            'moment' => 'll LT',
        ],
        'quickstart' => 'Snelstart',
        'quickstart_endpoint' => 'Stuur een verzoek met het token naar',
        'quickstart_limits' => 'Elk token doet tot :token verzoeken per minuut, en een account tot :user over al zijn tokens.',
        'quickstart_token_limit' => 'Elk token doet tot :token verzoeken per minuut.',
        'quickstart_user_limit' => 'Een account doet tot :user verzoeken per minuut over al zijn tokens.',
        // The parts of the screen, each with its name and one sentence on what it is for, as the WireKit view heads the
        // card each part stands in. The quickstart takes its name from `quickstart` above.
        'parts' => [
            'mint' => 'Nieuw token',
            'mint_description' => 'Een token met de bevoegdheden, de looptijd en de netwerken die je kiest.',
            'tokens' => 'Tokens',
            'tokens_description' => 'Elk token, het nieuwste eerst, met zijn bevoegdheden, zijn vervaldatum en zijn laatste gebruik.',
            'quickstart_description' => 'Waar een programma zijn verzoeken met een token naartoe stuurt, en hoeveel het er mag sturen.',
        ],
        // Asking for the password on the screen itself, where it was not confirmed a moment ago.
        'confirm_intro' => 'Bevestig je wachtwoord voordat je een token aanmaakt.',
        'password' => 'Wachtwoord',
        'confirm' => 'Wachtwoord bevestigen',
        'confirmed' => 'Je wachtwoord is bevestigd.',
        'not_confirmed' => 'Dat is niet je wachtwoord.',
        'confirm_too_fast' => 'Te veel verkeerde wachtwoorden. Probeer het over een minuut opnieuw.',
        // The lines that speak of the account, for a screen that manages the tokens of another holder,
        // a workspace for instance. An application names its holder by publishing these lines.
        'holder' => [
            'intro' => 'Een token kan wat zijn bevoegdheden noemen, en nooit meer dan de houder waartoe het behoort.',
            'none' => 'Nog geen tokens.',
            'quickstart_limits' => 'Elk token doet tot :token verzoeken per minuut, en de tokens van deze houder samen tot :user.',
            'quickstart_user_limit' => 'De tokens van deze houder doen samen tot :user verzoeken per minuut.',
            'refused' => [
                'not_tokenable' => 'Voor deze houder kunnen geen tokens worden aangemaakt.',
                'limit_reached' => 'Deze houder heeft zoveel tokens als toegestaan. Trek er eerst een in.',
            ],
        ],
        // Why a token was not minted, by the reason of the refusal.
        'refused' => [
            'none' => 'Kies minstens één bevoegdheid.',
            'wildcard' => 'Een token kan niet alle bevoegdheden tegelijk dragen.',
            'unknown' => 'Een van de bevoegdheden wordt niet aangeboden.',
            'reserved' => 'Een van de bevoegdheden wordt hier niet aangeboden.',
            'holder' => 'Een van de bevoegdheden wordt voor deze houder niet aangeboden.',
            'malformed' => 'Een van de bevoegdheden wordt niet aangeboden.',
            'not_tokenable' => 'Voor dit account kunnen geen tokens worden aangemaakt.',
            'not_allowed' => 'Je mag de tokens van deze houder niet beheren.',
            'password_not_confirmed' => 'Bevestig je wachtwoord voordat je een token aanmaakt.',
            'too_fast' => 'Er worden te snel tokens aangemaakt. Probeer het zo opnieuw.',
            'limit_reached' => 'Je hebt zoveel tokens als toegestaan. Trek er eerst een in.',
            'lifetime' => 'Deze looptijd wordt niet aangeboden.',
            'overlap' => 'Kies uit de lijst hoe lang het oude token nog werkt.',
            'name' => 'Geef het token een naam van hoogstens 255 tekens.',
            'network' => 'Een token kan niet worden beperkt tot ‘:network’: dat is geen adres en geen netwerk.',
            'too_many_networks' => 'Een token kan worden beperkt tot hoogstens :limit adressen en netwerken.',
            'refused_by_holder' => ':refusal',
        ],
    ],
    // The mails to the holder of a token before it expires and once it has gone unused.
    'alerts' => [
        'prefix' => 'Het token begint met :prefix.',
        'revoke' => 'Heb je het niet meer nodig, trek het dan in op de pagina met je API-tokens.',
        'open' => 'Je API-tokens openen',
        'expiring' => [
            'subject' => 'Je API-token ‘:name’ verloopt op :date',
            'line' => 'Je API-token ‘:name’ verloopt op :date. Verzoeken die het gebruiken, werken dan niet meer, dus maak er vooraf een nieuw aan als je het nog nodig hebt.',
        ],
        'inactive' => [
            'subject_used' => 'Je API-token ‘:name’ is sinds :date niet meer gebruikt',
            'line_used' => 'Je API-token ‘:name’ is voor het laatst gebruikt op :date.',
            'subject_never' => 'Je API-token ‘:name’ is nog nooit gebruikt',
            'line_never' => 'Je API-token ‘:name’ is op :date aangemaakt en nog nooit gebruikt.',
            'risk' => 'Een token dat niemand gebruikt, werkt nog steeds voor wie het heeft.',
        ],
    ],
];
