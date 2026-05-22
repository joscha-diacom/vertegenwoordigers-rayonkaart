<?php
/**
 * Plugin Name: Vertegenwoordigers Rayonkaart
 * Description: Toont een interactieve kaart van Nederland met regio's en vertegenwoordigers via shortcode.
 * Version: 1.0.0
 * Author: Team Website
 */

if (! defined('ABSPATH')) {
    exit;
}

final class Vertegenwoordigers_Rayonkaart
{
    public function __construct()
    {
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);
        add_shortcode('vertegenwoordigers_kaart', [$this, 'render_shortcode']);
    }

    public function register_assets(): void
    {
        wp_register_style(
            'vertegenwoordigers-rayonkaart',
            plugin_dir_url(__FILE__) . 'assets/vertegenwoordigers-rayonkaart.css',
            [],
            '1.0.0'
        );

        wp_register_script(
            'vertegenwoordigers-rayonkaart',
            plugin_dir_url(__FILE__) . 'assets/vertegenwoordigers-rayonkaart.js',
            [],
            '1.0.0',
            true
        );
    }

    public function render_shortcode($atts = []): string
    {
        wp_enqueue_style('vertegenwoordigers-rayonkaart');
        wp_enqueue_script('vertegenwoordigers-rayonkaart');

        $regios = [
            [
                'id' => 'noord',
                'label' => 'Noord-Nederland',
                'vertegenwoordiger' => 'Anja de Vries',
                'email' => 'noord@voorbeeld.nl',
                'telefoon' => '+31 6 12 34 56 78',
                'provinces' => 'Groningen, Friesland, Drenthe',
            ],
            [
                'id' => 'oost',
                'label' => 'Oost-Nederland',
                'vertegenwoordiger' => 'Mark Jansen',
                'email' => 'oost@voorbeeld.nl',
                'telefoon' => '+31 6 22 33 44 55',
                'provinces' => 'Overijssel, Gelderland',
            ],
            [
                'id' => 'west',
                'label' => 'West-Nederland',
                'vertegenwoordiger' => 'Sophie Bakker',
                'email' => 'west@voorbeeld.nl',
                'telefoon' => '+31 6 78 90 12 34',
                'provinces' => 'Noord-Holland, Zuid-Holland, Utrecht, Flevoland',
            ],
            [
                'id' => 'zuid',
                'label' => 'Zuid-Nederland',
                'vertegenwoordiger' => 'Tom Vermeer',
                'email' => 'zuid@voorbeeld.nl',
                'telefoon' => '+31 6 56 78 90 12',
                'provinces' => 'Zeeland, Noord-Brabant, Limburg',
            ],
        ];

        $container_id = 'vrk-' . wp_rand(1000, 9999);

        ob_start();
        ?>
        <section class="vrk-wrapper" id="<?php echo esc_attr($container_id); ?>">
            <header class="vrk-header">
                <h2>Onze vertegenwoordigers per regio</h2>
                <p>Klik op een regio op de kaart van Nederland om contactgegevens te bekijken.</p>
            </header>

            <div class="vrk-grid">
                <figure class="vrk-map" aria-label="Kaart van Nederland met regioverdeling">
                    <svg viewBox="0 0 380 520" role="img" aria-labelledby="vrk-title vrk-desc">
                        <title id="vrk-title">Kaart Nederland per verkoopregio</title>
                        <desc id="vrk-desc">Interactieve regioverdeling met Noord, Oost, West en Zuid.</desc>

                        <path class="vrk-region" data-region="noord" d="M122 26 L198 18 L248 58 L266 112 L236 158 L172 150 L132 104 L112 58 Z" />
                        <path class="vrk-region" data-region="west" d="M72 152 L132 104 L172 150 L170 214 L136 260 L88 264 L56 216 Z" />
                        <path class="vrk-region" data-region="oost" d="M172 150 L236 158 L286 212 L270 284 L224 322 L170 214 Z" />
                        <path class="vrk-region" data-region="zuid" d="M88 264 L136 260 L170 214 L224 322 L184 436 L126 470 L96 430 L74 340 Z" />

                        <text x="165" y="92">Noord</text>
                        <text x="102" y="208">West</text>
                        <text x="222" y="246">Oost</text>
                        <text x="138" y="364">Zuid</text>
                    </svg>
                </figure>

                <aside class="vrk-panel" aria-live="polite">
                    <?php foreach ($regios as $index => $regio): ?>
                        <article class="vrk-card <?php echo 0 === $index ? 'is-active' : ''; ?>" data-region-card="<?php echo esc_attr($regio['id']); ?>">
                            <h3><?php echo esc_html($regio['label']); ?></h3>
                            <p><strong>Vertegenwoordiger:</strong> <?php echo esc_html($regio['vertegenwoordiger']); ?></p>
                            <p><strong>Werkgebied:</strong> <?php echo esc_html($regio['provinces']); ?></p>
                            <p><strong>E-mail:</strong> <a href="mailto:<?php echo esc_attr($regio['email']); ?>"><?php echo esc_html($regio['email']); ?></a></p>
                            <p><strong>Telefoon:</strong> <a href="tel:<?php echo esc_attr(str_replace(' ', '', $regio['telefoon'])); ?>"><?php echo esc_html($regio['telefoon']); ?></a></p>
                        </article>
                    <?php endforeach; ?>
                </aside>
            </div>

            <p class="vrk-help">Tip: vervang de voorbeeldnamen en contactgegevens in de plugin door jouw eigen vertegenwoordigers.</p>
        </section>
        <script type="application/json" class="vrk-data"><?php echo wp_json_encode($regios); ?></script>
        <?php

        return (string) ob_get_clean();
    }
}

new Vertegenwoordigers_Rayonkaart();
