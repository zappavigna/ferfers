<?php
/**
 * Email Templates per Feri Fers
 * File: includes/email-templates.php
 * 
 * Tutti i template email del plugin in un unico file
 */

class Feri_Fers_Email_Templates {
    
    /**
     * Ottieni le impostazioni del negozio
     */
    private static function get_shop_settings() {
        $settings = get_option('feri_fers_settings', array());
        return array(
            'address' => $settings['address'] ?? '',
            'phone' => $settings['phone'] ?? '',
            'email' => $settings['email'] ?? '',
            'facebook' => $settings['facebook'] ?? '#',
            'instagram' => $settings['instagram'] ?? '#',
            'tiktok' => $settings['tiktok'] ?? '#'
        );
    }
    
    /**
     * Header comune per tutte le email
     */
    private static function get_email_header() {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <!--[if mso]>
            <noscript>
                <xml>
                    <o:OfficeDocumentSettings>
                        <o:PixelsPerInch>96</o:PixelsPerInch>
                    </o:OfficeDocumentSettings>
                </xml>
            </noscript>
            <![endif]-->
            <style>
                @media screen and (max-width: 600px) {
                    .container { width: 100% !important; }
                    .content-padding { padding: 20px !important; }
                    .hide-mobile { display: none !important; }
                    .text-center-mobile { text-align: center !important; }
                    .button { width: 100% !important; }
                    .discount-percentage { font-size: 60px !important; }
                    .discount-code { font-size: 24px !important; }
                }
            </style>
        </head>
        <body style="margin: 0; padding: 0; background-color: #f5f5f5; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, \'Helvetica Neue\', Arial, sans-serif;">';
    }
    
    /**
     * Footer comune per tutte le email
     */
    private static function get_email_footer() {
        $settings = self::get_shop_settings();
        $year = date('Y');
        
        return '
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #1a1a1a; padding: 50px 40px; text-align: center;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding-bottom: 25px;">
                                        <p style="margin: 0 0 20px; font-size: 16px; color: #999;">
                                            Seguici sui social per non perdere le novità
                                        </p>
                                        <a href="' . $settings['facebook'] . '" style="display: inline-block; margin: 0 10px;">
                                            <img src="https://img.icons8.com/ios-filled/50/D4AF37/facebook-new.png" alt="Facebook" width="35" height="35">
                                        </a>
                                        <a href="' . $settings['instagram'] . '" style="display: inline-block; margin: 0 10px;">
                                            <img src="https://img.icons8.com/ios-filled/50/D4AF37/instagram-new.png" alt="Instagram" width="35" height="35">
                                        </a>
                                        <a href="' . $settings['tiktok'] . '" style="display: inline-block; margin: 0 10px;">
                                            <img src="https://img.icons8.com/ios-filled/50/D4AF37/tiktok.png" alt="TikTok" width="35" height="35">
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h3 style="margin: 0 0 15px; font-size: 20px; color: #D4AF37; font-family: Georgia, serif;">
                                            FERI FERS GIOIELLI
                                        </h3>
                                        <p style="margin: 0 0 15px; font-size: 14px; color: #999; line-height: 1.8;">
                                            ' . $settings['address'] . '<br>
                                            Tel: <a href="tel:' . $settings['phone'] . '" style="color: #D4AF37; text-decoration: none;">' . $settings['phone'] . '</a> • 
                                            <a href="mailto:' . $settings['email'] . '" style="color: #D4AF37; text-decoration: none;">' . $settings['email'] . '</a>
                                        </p>
                                        <p style="margin: 0; font-size: 12px; color: #666;">
                                            © ' . $year . ' Feri Fers. Tutti i diritti riservati.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }
    
    /**
     * Template Email Credenziali (Welcome)
     */
    public static function get_credentials_email($username, $password) {
        $myaccount_url = wc_get_page_permalink('myaccount');
        
        $html = self::get_email_header();
        $html .= '
        <!-- Preheader Text -->
        <div style="display: none; font-size: 1px; color: #333333; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
            I tuoi dati di accesso per Feri Fers Gioielli ✨ Scopri le nostre collezioni esclusive
        </div>
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f5f5f5;">
            <tr>
                <td align="center" style="padding: 40px 0;">
                    <table class="container" border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        
                        <!-- Header Image -->
                        <tr>
                            <td align="center" style="padding: 0; background-color: #ffffff;">
                                <img src="https://ferifers.francescozappavigna.it/wp-content/uploads/2025/08/logo__email__feri-fers.webp" 
                                     alt="Feri Fers" 
                                     width="600" 
                                     style="display: block; width: 100%; max-width: 600px; height: auto; border-bottom: 3px solid #D4AF37;">
                            </td>
                        </tr>
                        
                        <!-- Welcome Section -->
                        <tr>
                            <td style="background: linear-gradient(135deg, #AD1736 0%, #8a122b 100%); padding: 60px 40px;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td align="center">
                                            <div style="width: 80px; height: 80px; background-color: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 20px; display: table;">
                                                <div style="display: table-cell; vertical-align: middle; font-size: 40px;">✨</div>
                                            </div>
                                            <h1 style="margin: 0 0 10px; font-size: 36px; font-weight: 300; color: #ffffff; font-family: Georgia, serif; line-height: 1.2;">
                                                Benvenuto nella famiglia
                                            </h1>
                                            <p style="margin: 0; font-size: 48px; font-weight: 700; color: #D4AF37; font-family: Georgia, serif; text-transform: uppercase; letter-spacing: 2px;">
                                                Feri Fers
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        
                        <!-- Personal Message -->
                        <tr>
                            <td class="content-padding" style="padding: 40px 40px 20px;">
                                <p style="margin: 0; font-size: 18px; line-height: 1.6; color: #333; text-align: center;">
                                    Caro/a <strong style="color: #AD1736;">' . $username . '</strong>,
                                </p>
                                <p style="margin: 15px 0 0; font-size: 16px; line-height: 1.6; color: #666; text-align: center;">
                                    Siamo felici di darti il benvenuto nel mondo esclusivo di Feri Fers.<br>
                                    Il tuo account è stato creato con successo!
                                </p>
                            </td>
                        </tr>
                        
                        <!-- Credentials Box -->
                        <tr>
                            <td style="padding: 20px 40px 40px;">
                                <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #FFF8F0 0%, #FFF5E8 100%); border: 2px solid #D4AF37; border-radius: 12px; overflow: hidden;">
                                    <tr>
                                        <td style="background-color: #D4AF37; padding: 15px; text-align: center;">
                                            <h2 style="margin: 0; font-size: 20px; color: #1a1a1a; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
                                                I tuoi dati di accesso
                                            </h2>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 30px;">
                                            <table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td style="padding-bottom: 20px;">
                                                        <div style="background-color: #ffffff; padding: 15px; border-radius: 8px; border-left: 4px solid #AD1736;">
                                                            <label style="display: block; font-size: 12px; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Username</label>
                                                            <div style="font-size: 18px; color: #333; font-weight: 600;">' . $username . '</div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div style="background-color: #ffffff; padding: 15px; border-radius: 8px; border-left: 4px solid #AD1736;">
                                                            <label style="display: block; font-size: 12px; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Password</label>
                                                            <div style="font-size: 18px; color: #333; font-weight: 600; font-family: monospace; letter-spacing: 1px;">' . $password . '</div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                            <p style="margin: 20px 0 0; font-size: 13px; color: #999; text-align: center; font-style: italic;">
                                                <img src="https://img.icons8.com/material-outlined/24/999999/lock.png" width="16" height="16" style="vertical-align: middle; margin-right: 5px;">
                                                Ti consigliamo di cambiare la password dopo il primo accesso
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        
                        <!-- CTA Button -->
                        <tr>
                            <td align="center" style="padding: 0 40px 40px;">
                                <a href="' . $myaccount_url . '" 
                                   style="display: inline-block; padding: 18px 50px; background: linear-gradient(135deg, #AD1736 0%, #8a122b 100%); color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 700; border-radius: 50px; text-transform: uppercase; letter-spacing: 1.5px; box-shadow: 0 4px 15px rgba(173, 23, 54, 0.3);">
                                    Accedi al tuo Account
                                </a>
                            </td>
                        </tr>
                        
                        <!-- Next Steps -->
                        <tr>
                            <td style="background-color: #f8f8f8; padding: 40px;">
                                <h3 style="margin: 0 0 20px; font-size: 20px; color: #333; text-align: center;">
                                    Cosa ti aspetta?
                                </h3>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td align="center" style="padding: 0 20px;">
                                            <div style="text-align: center;">
                                                <div style="width: 60px; height: 60px; background-color: #AD1736; border-radius: 50%; margin: 0 auto 10px; display: table;">
                                                    <div style="display: table-cell; vertical-align: middle; color: white; font-size: 24px;">🎁</div>
                                                </div>
                                                <h4 style="margin: 0 0 5px; font-size: 16px; color: #333;">Sconto Benvenuto</h4>
                                                <p style="margin: 0; font-size: 14px; color: #666;">Riceverai a breve<br>il tuo regalo speciale</p>
                                            </div>
                                        </td>
                                        <td align="center" style="padding: 0 20px;">
                                            <div style="text-align: center;">
                                                <div style="width: 60px; height: 60px; background-color: #D4AF37; border-radius: 50%; margin: 0 auto 10px; display: table;">
                                                    <div style="display: table-cell; vertical-align: middle; color: white; font-size: 24px;">💎</div>
                                                </div>
                                                <h4 style="margin: 0 0 5px; font-size: 16px; color: #333;">Collezioni Esclusive</h4>
                                                <p style="margin: 0; font-size: 14px; color: #666;">Scopri i nostri<br>gioielli unici</p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>';
        
        $html .= self::get_email_footer();
        return $html;
    }
    
    /**
     * Template Email Sconto Benvenuto
     */
    public static function get_welcome_discount_email($user_name, $discount_percentage, $coupon_code) {
        $shop_url = get_permalink(wc_get_page_id('shop'));
        
        $html = self::get_email_header();
        $html .= '
        <!-- Preheader -->
        <div style="display: none; font-size: 1px; color: #333333; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
            ' . $discount_percentage . '% di sconto ti aspetta! Codice: ' . $coupon_code . ' - Scopri le nostre collezioni esclusive
        </div>
        
        <table width="100%" style="background-color: #f5f5f5;">
            <tr>
                <td align="center" style="padding: 40px 0;">
                    <table class="container" width="600" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        
                        <!-- Header -->
                        <tr>
                            <td>
                                <img src="https://ferifers.francescozappavigna.it/wp-content/uploads/2025/08/logo__email__feri-fers.webp" 
                                     alt="Feri Fers" 
                                     width="600" 
                                     style="display: block; width: 100%; max-width: 600px; height: auto;">
                            </td>
                        </tr>
                        
                        <!-- Hero Section -->
                        <tr>
                            <td style="background: linear-gradient(180deg, #ffffff 0%, #FFF8F0 100%); padding: 50px 40px 30px; text-align: center;">
                                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); border-radius: 50%; margin: 0 auto 25px; display: table; box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);">
                                    <div style="display: table-cell; vertical-align: middle; font-size: 50px;">🎁</div>
                                </div>
                                <h1 style="margin: 0 0 10px; font-size: 36px; font-weight: 300; color: #AD1736; font-family: Georgia, serif;">
                                    Il tuo regalo di benvenuto
                                </h1>
                                <p style="margin: 0; font-size: 22px; color: #D4AF37; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">
                                    è arrivato!
                                </p>
                            </td>
                        </tr>
                        
                        <!-- Personal Message -->
                        <tr>
                            <td class="content-padding" style="padding: 0 40px 30px; text-align: center;">
                                <p style="margin: 0; font-size: 18px; line-height: 1.6; color: #333;">
                                    Ciao <strong style="color: #AD1736;">' . $user_name . '</strong>,
                                </p>
                                <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #666;">
                                    Per ringraziarti della fiducia, abbiamo preparato<br>
                                    uno sconto speciale per il tuo primo acquisto!
                                </p>
                            </td>
                        </tr>
                        
                        <!-- Discount Box -->
                        <tr>
                            <td style="padding: 0 40px 40px;">
                                <div style="background: linear-gradient(135deg, #AD1736 0%, #8a122b 100%); border-radius: 15px; padding: 40px; text-align: center; box-shadow: 0 10px 30px rgba(173, 23, 54, 0.3); position: relative; overflow: hidden;">
                                    <!-- Decorative Pattern -->
                                    <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background-color: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                                    <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background-color: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                                    
                                    <p style="margin: 0 0 15px; font-size: 16px; color: #F4E5B2; text-transform: uppercase; letter-spacing: 3px; font-weight: 600;">
                                        Sconto Esclusivo
                                    </p>
                                    <p class="discount-percentage" style="margin: 0 0 25px; font-size: 80px; color: #ffffff; font-weight: 700; line-height: 1; text-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                                        ' . $discount_percentage . '<span style="font-size: 40px;">%</span>
                                    </p>
                                    <div style="background-color: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border: 2px dashed rgba(255,255,255,0.5); padding: 20px 30px; border-radius: 10px; display: inline-block;">
                                        <p style="margin: 0 0 8px; font-size: 14px; color: #F4E5B2; text-transform: uppercase; letter-spacing: 1px;">
                                            Il tuo codice:
                                        </p>
                                        <p class="discount-code" style="margin: 0; font-size: 32px; color: #ffffff; font-weight: 700; letter-spacing: 4px; font-family: monospace; text-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                                            ' . $coupon_code . '
                                        </p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <!-- CTA Section -->
                        <tr>
                            <td align="center" style="padding: 0 40px 50px;">
                                <p style="margin: 0 0 25px; font-size: 16px; color: #666; line-height: 1.6;">
                                    Scopri le nostre collezioni esclusive e approfitta<br>
                                    subito del tuo sconto di benvenuto!
                                </p>
                                <a href="' . $shop_url . '" 
                                   style="display: inline-block; padding: 18px 60px; background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); color: #1a1a1a; text-decoration: none; font-size: 16px; font-weight: 700; border-radius: 50px; text-transform: uppercase; letter-spacing: 2px; box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);">
                                    Inizia lo Shopping
                                </a>
                            </td>
                        </tr>
                        
                        <!-- Features Section -->
                        <tr>
                            <td style="background-color: #f8f8f8; padding: 50px 40px;">
                                <h3 style="margin: 0 0 30px; font-size: 24px; color: #333; text-align: center; font-family: Georgia, serif;">
                                    Perché scegliere Feri Fers?
                                </h3>
                                <table width="100%">
                                    <tr>
                                        <td width="33%" align="center" style="padding: 0 15px;">
                                            <div style="width: 70px; height: 70px; background-color: #ffffff; border-radius: 50%; margin: 0 auto 15px; display: table; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                                <div style="display: table-cell; vertical-align: middle; font-size: 30px;">📦</div>
                                            </div>
                                            <h4 style="margin: 0 0 8px; font-size: 16px; color: #333;">Spedizione Gratuita</h4>
                                            <p style="margin: 0; font-size: 14px; color: #666; line-height: 1.4;">
                                                Per ordini<br>sopra €50
                                            </p>
                                        </td>
                                        <td width="33%" align="center" style="padding: 0 15px;">
                                            <div style="width: 70px; height: 70px; background-color: #ffffff; border-radius: 50%; margin: 0 auto 15px; display: table; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                                <div style="display: table-cell; vertical-align: middle; font-size: 30px;">💎</div>
                                            </div>
                                            <h4 style="margin: 0 0 8px; font-size: 16px; color: #333;">Qualità Garantita</h4>
                                            <p style="margin: 0; font-size: 14px; color: #666; line-height: 1.4;">
                                                Gioielli certificati<br>e autentici
                                            </p>
                                        </td>
                                        <td width="33%" align="center" style="padding: 0 15px;">
                                            <div style="width: 70px; height: 70px; background-color: #ffffff; border-radius: 50%; margin: 0 auto 15px; display: table; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                                <div style="display: table-cell; vertical-align: middle; font-size: 30px;">🎁</div>
                                            </div>
                                            <h4 style="margin: 0 0 8px; font-size: 16px; color: #333;">Confezione Regalo</h4>
                                            <p style="margin: 0; font-size: 14px; color: #666; line-height: 1.4;">
                                                Elegante e<br>sempre inclusa
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        
                        <!-- Terms Box -->
                        <tr>
                            <td style="padding: 0 40px 40px;">
                                <div style="background-color: #FFF8F0; border: 1px solid #F4E5B2; border-radius: 10px; padding: 20px; text-align: center;">
                                    <p style="margin: 0; font-size: 13px; color: #666; line-height: 1.6;">
                                        <strong style="color: #AD1736;">Termini e condizioni:</strong><br>
                                        Codice valido per un singolo utilizzo sul primo ordine • Non cumulabile con altre promozioni<br>
                                        Valido su tutti i prodotti del catalogo • Nessun importo minimo richiesto
                                    </p>
                                </div>
                            </td>
                        </tr>';
        
        $html .= self::get_email_footer();
        return $html;
    }
    
    /**
     * Template Email Compleanno
     */
    public static function get_birthday_discount_email($user_name, $discount_percentage, $coupon_code) {
        $shop_url = get_permalink(wc_get_page_id('shop'));
        
        $html = self::get_email_header();
        $html .= '
        <table width="100%" style="background-color: #f5f5f5;">
            <tr>
                <td align="center" style="padding: 40px 0;">
                    <table width="600" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                        
                        <!-- Header -->
                        <tr>
                            <td>
                                <img src="https://ferifers.francescozappavigna.it/wp-content/uploads/2025/08/logo__email__feri-fers.webp" 
                                     width="600" style="display: block;">
                            </td>
                        </tr>
                        
                        <!-- Birthday Hero -->
                        <tr>
                            <td style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); padding: 60px 40px; text-align: center;">
                                <div style="font-size: 80px; margin-bottom: 20px;">🎂</div>
                                <h1 style="margin: 0 0 10px; font-size: 42px; color: #ffffff; font-family: Georgia, serif;">
                                    Buon Compleanno
                                </h1>
                                <p style="margin: 0; font-size: 36px; color: #1a1a1a; font-weight: 700;">
                                    ' . $user_name . '!
                                </p>
                            </td>
                        </tr>
                        
                        <!-- Message -->
                        <tr>
                            <td style="padding: 40px; text-align: center;">
                                <p style="margin: 0 0 30px; font-size: 18px; color: #333; line-height: 1.6;">
                                    In questo giorno speciale, vogliamo farti<br>
                                    un regalo altrettanto speciale!
                                </p>
                                
                                <!-- Gift Box -->
                                <div style="background: linear-gradient(135deg, #AD1736 0%, #8a122b 100%); padding: 40px; border-radius: 15px; display: inline-block; box-shadow: 0 10px 30px rgba(173, 23, 54, 0.3);">
                                    <p style="margin: 0 0 10px; font-size: 16px; color: #F4E5B2; text-transform: uppercase; letter-spacing: 2px;">
                                        Il tuo regalo
                                    </p>
                                    <p style="margin: 0 0 20px; font-size: 60px; color: #ffffff; font-weight: 700;">
                                        ' . $discount_percentage . '%
                                    </p>
                                    <p style="margin: 0 0 10px; font-size: 16px; color: #F4E5B2;">DI SCONTO</p>
                                    <div style="background-color: rgba(255,255,255,0.2); padding: 15px 25px; border-radius: 8px; display: inline-block;">
                                        <p style="margin: 0; font-size: 24px; color: #ffffff; font-weight: 700; letter-spacing: 3px;">
                                            ' . $coupon_code . '
                                        </p>
                                    </div>
                                </div>
                                
                                <p style="margin: 30px 0 0; font-size: 16px; color: #666;">
                                    Valido su tutto il catalogo per festeggiare insieme!
                                </p>
                            </td>
                        </tr>
                        
                        <!-- CTA -->
                        <tr>
                            <td align="center" style="padding: 0 40px 50px;">
                                <a href="' . $shop_url . '" 
                                   style="display: inline-block; padding: 18px 50px; background: linear-gradient(135deg, #AD1736 0%, #8a122b 100%); color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 700; border-radius: 50px; text-transform: uppercase; letter-spacing: 1.5px;">
                                    Scegli il tuo Regalo
                                </a>
                            </td>
                        </tr>
                        
                        <!-- Birthday Footer -->
                        <tr>
                            <td style="background-color: #1a1a1a; padding: 40px; text-align: center;">
                                <p style="margin: 0 0 20px; font-size: 18px; color: #D4AF37;">
                                    Ti auguriamo una giornata indimenticabile! 🌟
                                </p>
                                <p style="margin: 0; font-size: 14px; color: #999;">
                                    — Con affetto, il team di Feri Fers
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        </body>
        </html>';
        
        return $html;
    }
}