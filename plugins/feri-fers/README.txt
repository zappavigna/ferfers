# Feri-Fers - Plugin WordPress

## Descrizione
Plugin WordPress personalizzato per creare pagine account eleganti e moderne per Feri-Fers gioielli. Include pagine di login, registrazione e gestione account con supporto per regali di compleanno.

## Struttura del Plugin

```
feri-fers/
├── feri-fers.php                 # File principale del plugin
├── assets/
│   ├── css/
│   │   └── styles.css            # Stili CSS con variabili personalizzabili
│   └── js/
│       └── scripts.js            # JavaScript per funzionalità AJAX
├── templates/
│   ├── login.php                 # Template pagina login
│   ├── register.php              # Template pagina registrazione
│   ├── account-dashboard.php     # Template dashboard account
│   ├── account-details.php       # Template dettagli account
│   ├── account-orders.php        # Template ordini (da creare)
│   └── account-addresses.php     # Template indirizzi (da creare)
└── includes/
    └── template-functions.php    # Funzioni helper (da creare)
```

## Installazione

1. **Carica il plugin**
   - Crea una cartella chiamata `feri-fers` in `wp-content/plugins/`
   - Carica tutti i file nella struttura indicata sopra

2. **Attiva il plugin**
   - Vai su WordPress Admin → Plugin
   - Trova "Feri-Fers" e clicca "Attiva"
   - Il plugin creerà automaticamente le pagine necessarie

3. **Configura Font Awesome**
   - Aggiungi Font Awesome al tuo tema per le icone:
   ```html
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   ```

## Personalizzazione

### Variabili CSS
Le variabili CSS principali si trovano in `assets/css/styles.css`:

```css
:root {
    /* Colore principale (già impostato) */
    --jap-primary: #AD1736;
    
    /* Font - Modifica questi con i tuoi font preferiti */
    --jap-font-titles: 'Playfair Display', serif;      /* Per titoli */
    --jap-font-buttons: 'Montserrat', sans-serif;      /* Per bottoni */
    --jap-font-text: 'Open Sans', sans-serif;          /* Per testo normale */
}
```

### Font Consigliati per Gioielleria
- **Titoli eleganti**: Playfair Display, Bodoni, Didot, Cormorant Garamond
- **Bottoni moderni**: Montserrat, Raleway, Josefin Sans
- **Testo leggibile**: Open Sans, Lato, Source Sans Pro

### Aggiungere Google Fonts
Aggiungi questo al tuo tema:
```php
function add_google_fonts() {
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;500;600&family=Open+Sans:wght@400;600&display=swap');
}
add_action('wp_enqueue_scripts', 'add_google_fonts');
```

## Shortcodes Disponibili

- `[jap_login]` - Pagina di login
- `[jap_register]` - Pagina di registrazione
- `[jap_account]` - Dashboard account
- `[jap_account_details]` - Dettagli e modifica account
- `[jap_account_orders]` - Lista ordini
- `[jap_account_addresses]` - Gestione indirizzi

## Funzionalità

### 1. Registrazione con Data di Nascita
Gli utenti devono inserire la data di nascita durante la registrazione per ricevere regali di compleanno.

### 2. Regalo di Compleanno Automatico
Il sistema mostra automaticamente un messaggio e codice sconto nel giorno del compleanno dell'utente.

### 3. Gestione Account Completa
- Modifica informazioni personali
- Cambio password
- Gestione preferenze comunicazioni
- Visualizzazione ordini (integrato con WooCommerce)

### 4. Design Responsive
Completamente ottimizzato per dispositivi mobili con Bootstrap 5.

## Integrazione WooCommerce

Il plugin rileva automaticamente se WooCommerce è installato e mostra:
- Ordini recenti nella dashboard
- Stati ordini con stili personalizzati
- Link al negozio se non ci sono ordini

## Sicurezza

- Tutti i form utilizzano nonce di WordPress per la sicurezza
- Sanitizzazione completa degli input
- Validazione lato client e server
- Password hashate con WordPress

## Estensioni Future

Il plugin è strutturato per essere facilmente estendibile:
- Sistema di punti fedeltà
- Notifiche email personalizzate per compleanni
- Integrazione con sistemi di newsletter
- Gestione wishlist avanzata
- Programma referral

## Supporto

Per personalizzazioni avanzate o assistenza, il plugin è ben commentato e segue gli standard WordPress.

## Note per lo Sviluppatore

- Il plugin usa il prefisso `jap_` per tutte le funzioni e classi
- Compatibile con WordPress 5.0+
- Richiede PHP 7.2+
- Bootstrap 5 viene caricato dal CDN (può essere sostituito con versione locale)