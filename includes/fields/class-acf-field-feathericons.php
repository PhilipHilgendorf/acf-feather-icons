<?php

if( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'acf_field_feather_icon' ) ) :
    
/**
 * Class acf_field_feather_icon.
 */
class acf_field_feather_icon extends acf_field {
    /**
     * Initialize icon picker field
     *
     * @since 1.0.0
     *
     * @return void
     */
    public function initialize() {
        $this->name          = 'feather_icon';
        $this->label         = __( 'Feather Icon', 'secure-custom-fields' );
        $this->public        = true;
        $this->category      = 'advanced';
        $this->description   = __( 'An interactive UI for selecting an icon. Select from Dashicons, the media library, or a standalone URL input.', 'secure-custom-fields' );
        $this->preview_image = acf_get_url() . '/assets/images/field-type-previews/field-preview-icon-picker.png';
        $this->doc_url       = 'https://www.advancedcustomfields.com/resources/icon-picker/';
        $this->defaults      = array(
            'library'       => 'all',
            'return_format' => 'string',
            'default_value' => array(
                'type'  => null,
                'value' => null,
            ),
        );
    }

    /**
     * Renders icon picker field
     *
     * @since 1.0.0
     *
     * @param object $field The ACF Field
     * @return void
     */
    public function render_field( $field ) {

        $div = array(
            'id'    => $field['id'],
            'class' => $field['class'] . ' acf-icon-picker ',
        );

        echo '<div ' . acf_esc_attrs( $div ) . '>';
        $atts = ['type' => 'hidden', 'class' => 'acf-feathericons-hidden-input'];
        $atts['name'] = $field['name'];
        $atts['value'] = $selected_icon = $field['value'] ?? '';

        echo '<div class="acf-feathericons-search-wrap">';
        acf_hidden_input(
            $atts
        );

        acf_text_input(
            array(
                'class'       => 'acf-feathericons-search-input',
                'placeholder' => esc_html__( 'Search icons...', 'secure-custom-fields' ),
                'type'        => 'search',
            )
        );
        echo '<div class="acf-feathericons-list">';
        $list ="";
        foreach ( $this->get_feathericons() as $icon => $label ) {
            $iconname = 'feather-'.$icon;
            if($selected_icon == $iconname) {
                $list = sprintf('<div class="acf-feathericons-container selected" name="%s" title="%s"><i class="%s"></i></div>',strtolower($label), $label, $iconname). $list;
            }
            $list .= sprintf('<div class="acf-feathericons-container" name="%s" title="%s"><i class="%s"></i></div>',strtolower($label), $label, $iconname);
        }
        echo $list;
        echo '</div>';
        ?>
        <div class="acf-feathericons-list-empty">
            <img src="<?php echo esc_url( acf_get_url( 'assets/images/face-sad.svg' ) ); ?>" />
            <p class="acf-no-results-text">
                <?php
                printf(
                    /* translators: %s: The invalid search term */
                    esc_html__( "No search results for '%s'", 'secure-custom-fields' ),
                    '<span class="acf-invalid-feathericons-search-term"></span>'
                );
                ?>
            </p>
        </div>

                <?php

        echo '</div>';
        echo '</div>';

    }

    /**
     * Localizes text for Feather Icon
     *
     * @since 6.3
     *
     * @return void
     */
    public function input_admin_enqueue_scripts() {
        wp_enqueue_script('feather-icons-selector-acf', ACF_FEATHERICONS_PLUGIN_URL . 'assets/js/feather-icon-selector.js', ['jquery','acf-input'], rand(0, 9999), true);
        wp_enqueue_style('feather-icons-acf', ACF_FEATHERICONS_PLUGIN_URL . 'assets/css/feather.css');
        wp_enqueue_style('feather-icons-selector-acf', ACF_FEATHERICONS_PLUGIN_URL . 'assets/css/feather-icon-selector.css', [], rand(0, 9999));
    }

    /**
     * get_feathericons()
     *
     * This function will return an array of dashicons.
     *
     * @since 6.3
     *
     * @return  array $dashicons an array of dashicons.
     */
    public function get_feathericons() {
        $dashicons = [
            'book-open' => esc_html__( 'Book Open', 'secure-custom-fields' ),
            'box' => esc_html__( 'Box', 'secure-custom-fields' ),
            'briefcase' => esc_html__( 'Briefcase', 'secure-custom-fields' ),
            'align-center' => esc_html__( 'Align Center', 'secure-custom-fields' ),
            'align-justify' => esc_html__( 'Align Justify', 'secure-custom-fields' ),
            'align-left' => esc_html__( 'Align Left', 'secure-custom-fields' ),
            'align-right' => esc_html__( 'Align Right', 'secure-custom-fields' ),
            'anchor' => esc_html__( 'Anchor', 'secure-custom-fields' ),
            'aperture' => esc_html__( 'Aperture', 'secure-custom-fields' ),
            'archive' => esc_html__( 'Archive', 'secure-custom-fields' ),
            'arrow-down' => esc_html__( 'Arrow Down', 'secure-custom-fields' ),
            'arrow-down-circle' => esc_html__( 'Arrow Down Circle', 'secure-custom-fields' ),
            'arrow-down-left' => esc_html__( 'Arrow Down Left', 'secure-custom-fields' ),
            'arrow-down-right' => esc_html__( 'Arrow Down Right', 'secure-custom-fields' ),
            'arrow-left' => esc_html__( 'Arrow Left', 'secure-custom-fields' ),
            'arrow-left-circle' => esc_html__( 'Arrow Left Circle', 'secure-custom-fields' ),
            'arrow-right' => esc_html__( 'Arrow Right', 'secure-custom-fields' ),
            'arrow-right-circle' => esc_html__( 'Arrow Right Circle', 'secure-custom-fields' ),
            'arrow-up' => esc_html__( 'Arrow Up', 'secure-custom-fields' ),
            'arrow-up-circle' => esc_html__( 'Arrow Up Circle', 'secure-custom-fields' ),
            'arrow-up-left' => esc_html__( 'Arrow Up Left', 'secure-custom-fields' ),
            'arrow-up-right' => esc_html__( 'Arrow Up Right', 'secure-custom-fields' ),
            'at-sign' => esc_html__( 'At Sign', 'secure-custom-fields' ),
            'award' => esc_html__( 'Award', 'secure-custom-fields' ),
            'bar-chart' => esc_html__( 'Bar Chart', 'secure-custom-fields' ),
            'battery' => esc_html__( 'Battery', 'secure-custom-fields' ),
            'battery-charging' => esc_html__( 'Battery Charging', 'secure-custom-fields' ),
            'bell' => esc_html__( 'Bell', 'secure-custom-fields' ),
            'bell-off' => esc_html__( 'Bell Off', 'secure-custom-fields' ),
            'bluetooth' => esc_html__( 'Bluetooth', 'secure-custom-fields' ),
            'bold' => esc_html__( 'Bold', 'secure-custom-fields' ),
            'book' => esc_html__( 'Book', 'secure-custom-fields' ),
            'bookmark' => esc_html__( 'Bookmark', 'secure-custom-fields' ),
            'activity' => esc_html__( 'Activity', 'secure-custom-fields' ),
            'airplay' => esc_html__( 'Airplay', 'secure-custom-fields' ),
            'alert-circle' => esc_html__( 'Alert Circle', 'secure-custom-fields' ),
            'alert-octagon' => esc_html__( 'Alert Octagon', 'secure-custom-fields' ),
            'alert-triangle' => esc_html__( 'Alert Triangle', 'secure-custom-fields' ),
            'cloud' => esc_html__( 'Cloud', 'secure-custom-fields' ),
            'cloud-drizzle' => esc_html__( 'Cloud Drizzle', 'secure-custom-fields' ),
            'cloud-lightning' => esc_html__( 'Cloud Lightning', 'secure-custom-fields' ),
            'cloud-off' => esc_html__( 'Cloud Off', 'secure-custom-fields' ),
            'cloud-rain' => esc_html__( 'Cloud Rain', 'secure-custom-fields' ),
            'cloud-snow' => esc_html__( 'Cloud Snow', 'secure-custom-fields' ),
            'code' => esc_html__( 'Code', 'secure-custom-fields' ),
            'codepen' => esc_html__( 'Codepen', 'secure-custom-fields' ),
            'codesandbox' => esc_html__( 'Codesandbox', 'secure-custom-fields' ),
            'coffee' => esc_html__( 'Coffee', 'secure-custom-fields' ),
            'columns' => esc_html__( 'Columns', 'secure-custom-fields' ),
            'command' => esc_html__( 'Command', 'secure-custom-fields' ),
            'compass' => esc_html__( 'Compass', 'secure-custom-fields' ),
            'copy' => esc_html__( 'Copy', 'secure-custom-fields' ),
            'corner-down-left' => esc_html__( 'Corner Down Left', 'secure-custom-fields' ),
            'corner-down-right' => esc_html__( 'Corner Down Right', 'secure-custom-fields' ),
            'corner-left-down' => esc_html__( 'Corner Left Down', 'secure-custom-fields' ),
            'corner-left-up' => esc_html__( 'Corner Left Up', 'secure-custom-fields' ),
            'calendar' => esc_html__( 'Calendar', 'secure-custom-fields' ),
            'camera' => esc_html__( 'Camera', 'secure-custom-fields' ),
            'camera-off' => esc_html__( 'Camera Off', 'secure-custom-fields' ),
            'cast' => esc_html__( 'Cast', 'secure-custom-fields' ),
            'check' => esc_html__( 'Check', 'secure-custom-fields' ),
            'check-circle' => esc_html__( 'Check Circle', 'secure-custom-fields' ),
            'check-square' => esc_html__( 'Check Square', 'secure-custom-fields' ),
            'chevron-down' => esc_html__( 'Chevron Down', 'secure-custom-fields' ),
            'chevron-left' => esc_html__( 'Chevron Left', 'secure-custom-fields' ),
            'chevron-right' => esc_html__( 'Chevron Right', 'secure-custom-fields' ),
            'chevrons-down' => esc_html__( 'Chevrons Down', 'secure-custom-fields' ),
            'chevrons-left' => esc_html__( 'Chevrons Left', 'secure-custom-fields' ),
            'chevrons-right' => esc_html__( 'Chevrons Right', 'secure-custom-fields' ),
            'chevrons-up' => esc_html__( 'Chevrons Up', 'secure-custom-fields' ),
            'chevron-up' => esc_html__( 'Chevron Up', 'secure-custom-fields' ),
            'chrome' => esc_html__( 'Chrome', 'secure-custom-fields' ),
            'circle' => esc_html__( 'Circle', 'secure-custom-fields' ),
            'clipboard' => esc_html__( 'Clipboard', 'secure-custom-fields' ),
            'clock' => esc_html__( 'Clock', 'secure-custom-fields' ),
            'file-text' => esc_html__( 'File Text', 'secure-custom-fields' ),
            'film' => esc_html__( 'Film', 'secure-custom-fields' ),
            'filter' => esc_html__( 'Filter', 'secure-custom-fields' ),
            'flag' => esc_html__( 'Flag', 'secure-custom-fields' ),
            'folder' => esc_html__( 'Folder', 'secure-custom-fields' ),
            'folder-minus' => esc_html__( 'Folder Minus', 'secure-custom-fields' ),
            'folder-plus' => esc_html__( 'Folder Plus', 'secure-custom-fields' ),
            'framer' => esc_html__( 'Framer', 'secure-custom-fields' ),
            'cpu' => esc_html__( 'Cpu', 'secure-custom-fields' ),
            'credit-card' => esc_html__( 'Credit Card', 'secure-custom-fields' ),
            'crop' => esc_html__( 'Crop', 'secure-custom-fields' ),
            'crosshair' => esc_html__( 'Crosshair', 'secure-custom-fields' ),
            'database' => esc_html__( 'Database', 'secure-custom-fields' ),
            'delete' => esc_html__( 'Delete', 'secure-custom-fields' ),
            'disc' => esc_html__( 'Disc', 'secure-custom-fields' ),
            'divide' => esc_html__( 'Divide', 'secure-custom-fields' ),
            'divide-circle' => esc_html__( 'Divide Circle', 'secure-custom-fields' ),
            'divide-square' => esc_html__( 'Divide Square', 'secure-custom-fields' ),
            'dollar-sign' => esc_html__( 'Dollar Sign', 'secure-custom-fields' ),
            'download' => esc_html__( 'Download', 'secure-custom-fields' ),
            'download-cloud' => esc_html__( 'Download Cloud', 'secure-custom-fields' ),
            'dribbble' => esc_html__( 'Dribbble', 'secure-custom-fields' ),
            'droplet' => esc_html__( 'Droplet', 'secure-custom-fields' ),
            'edit' => esc_html__( 'Edit', 'secure-custom-fields' ),
            'external-link' => esc_html__( 'External Link', 'secure-custom-fields' ),
            'eye' => esc_html__( 'Eye', 'secure-custom-fields' ),
            'eye-off' => esc_html__( 'Eye Off', 'secure-custom-fields' ),
            'facebook' => esc_html__( 'Facebook', 'secure-custom-fields' ),
            'fast-forward' => esc_html__( 'Fast Forward', 'secure-custom-fields' ),
            'feather' => esc_html__( 'Feather', 'secure-custom-fields' ),
            'figma' => esc_html__( 'Figma', 'secure-custom-fields' ),
            'file' => esc_html__( 'File', 'secure-custom-fields' ),
            'file-minus' => esc_html__( 'File Minus', 'secure-custom-fields' ),
            'file-plus' => esc_html__( 'File Plus', 'secure-custom-fields' ),
            'corner-right-down' => esc_html__( 'Corner Right Down', 'secure-custom-fields' ),
            'corner-right-up' => esc_html__( 'Corner Right Up', 'secure-custom-fields' ),
            'corner-up-left' => esc_html__( 'Corner Up Left', 'secure-custom-fields' ),
            'corner-up-right' => esc_html__( 'Corner Up Right', 'secure-custom-fields' ),
            'heart' => esc_html__( 'Heart', 'secure-custom-fields' ),
            'help-circle' => esc_html__( 'Help Circle', 'secure-custom-fields' ),
            'hexagon' => esc_html__( 'Hexagon', 'secure-custom-fields' ),
            'home' => esc_html__( 'Home', 'secure-custom-fields' ),
            'image' => esc_html__( 'Image', 'secure-custom-fields' ),
            'inbox' => esc_html__( 'Inbox', 'secure-custom-fields' ),
            'info' => esc_html__( 'Info', 'secure-custom-fields' ),
            'instagram' => esc_html__( 'Instagram', 'secure-custom-fields' ),
            'italic' => esc_html__( 'Italic', 'secure-custom-fields' ),
            'key' => esc_html__( 'Key', 'secure-custom-fields' ),
            'layers' => esc_html__( 'Layers', 'secure-custom-fields' ),
            'layout' => esc_html__( 'Layout', 'secure-custom-fields' ),
            'life-buoy' => esc_html__( 'Life Buoy', 'secure-custom-fields' ),
            'link' => esc_html__( 'Link', 'secure-custom-fields' ),
            'linkedin' => esc_html__( 'Linkedin', 'secure-custom-fields' ),
            'list' => esc_html__( 'List', 'secure-custom-fields' ),
            'loader' => esc_html__( 'Loader', 'secure-custom-fields' ),
            'lock' => esc_html__( 'Lock', 'secure-custom-fields' ),
            'log-in' => esc_html__( 'Log In', 'secure-custom-fields' ),
            'log-out' => esc_html__( 'Log Out', 'secure-custom-fields' ),
            'mail' => esc_html__( 'Mail', 'secure-custom-fields' ),
            'map' => esc_html__( 'Map', 'secure-custom-fields' ),
            'map-pin' => esc_html__( 'Map Pin', 'secure-custom-fields' ),
            'frown' => esc_html__( 'Frown', 'secure-custom-fields' ),
            'gift' => esc_html__( 'Gift', 'secure-custom-fields' ),
            'git-branch' => esc_html__( 'Git Branch', 'secure-custom-fields' ),
            'git-commit' => esc_html__( 'Git Commit', 'secure-custom-fields' ),
            'github' => esc_html__( 'Github', 'secure-custom-fields' ),
            'gitlab' => esc_html__( 'Gitlab', 'secure-custom-fields' ),
            'git-merge' => esc_html__( 'Git Merge', 'secure-custom-fields' ),
            'git-pull-request' => esc_html__( 'Git Pull Request', 'secure-custom-fields' ),
            'globe' => esc_html__( 'Globe', 'secure-custom-fields' ),
            'grid' => esc_html__( 'Grid', 'secure-custom-fields' ),
            'hard-drive' => esc_html__( 'Hard Drive', 'secure-custom-fields' ),
            'hash' => esc_html__( 'Hash', 'secure-custom-fields' ),
            'headphones' => esc_html__( 'Headphones', 'secure-custom-fields' ),
            'octagon' => esc_html__( 'Octagon', 'secure-custom-fields' ),
            'package' => esc_html__( 'Package', 'secure-custom-fields' ),
            'paperclip' => esc_html__( 'Paperclip', 'secure-custom-fields' ),
            'pause' => esc_html__( 'Pause', 'secure-custom-fields' ),
            'pause-circle' => esc_html__( 'Pause Circle', 'secure-custom-fields' ),
            'pen-tool' => esc_html__( 'Pen Tool', 'secure-custom-fields' ),
            'percent' => esc_html__( 'Percent', 'secure-custom-fields' ),
            'phone' => esc_html__( 'Phone', 'secure-custom-fields' ),
            'phone-call' => esc_html__( 'Phone Call', 'secure-custom-fields' ),
            'phone-forwarded' => esc_html__( 'Phone Forwarded', 'secure-custom-fields' ),
            'phone-incoming' => esc_html__( 'Phone Incoming', 'secure-custom-fields' ),
            'phone-missed' => esc_html__( 'Phone Missed', 'secure-custom-fields' ),
            'phone-off' => esc_html__( 'Phone Off', 'secure-custom-fields' ),
            'phone-outgoing' => esc_html__( 'Phone Outgoing', 'secure-custom-fields' ),
            'pie-chart' => esc_html__( 'Pie Chart', 'secure-custom-fields' ),
            'play' => esc_html__( 'Play', 'secure-custom-fields' ),
            'play-circle' => esc_html__( 'Play Circle', 'secure-custom-fields' ),
            'maximize' => esc_html__( 'Maximize', 'secure-custom-fields' ),
            'meh' => esc_html__( 'Meh', 'secure-custom-fields' ),
            'menu' => esc_html__( 'Menu', 'secure-custom-fields' ),
            'message-circle' => esc_html__( 'Message Circle', 'secure-custom-fields' ),
            'message-square' => esc_html__( 'Message Square', 'secure-custom-fields' ),
            'mic' => esc_html__( 'Mic', 'secure-custom-fields' ),
            'mic-off' => esc_html__( 'Mic Off', 'secure-custom-fields' ),
            'minimize' => esc_html__( 'Minimize', 'secure-custom-fields' ),
            'minus' => esc_html__( 'Minus', 'secure-custom-fields' ),
            'minus-circle' => esc_html__( 'Minus Circle', 'secure-custom-fields' ),
            'minus-square' => esc_html__( 'Minus Square', 'secure-custom-fields' ),
            'monitor' => esc_html__( 'Monitor', 'secure-custom-fields' ),
            'moon' => esc_html__( 'Moon', 'secure-custom-fields' ),
            'more-horizontal' => esc_html__( 'More Horizontal', 'secure-custom-fields' ),
            'more-vertical' => esc_html__( 'More Vertical', 'secure-custom-fields' ),
            'mouse-pointer' => esc_html__( 'Mouse Pointer', 'secure-custom-fields' ),
            'move' => esc_html__( 'Move', 'secure-custom-fields' ),
            'music' => esc_html__( 'Music', 'secure-custom-fields' ),
            'navigation' => esc_html__( 'Navigation', 'secure-custom-fields' ),
            'skip-back' => esc_html__( 'Skip Back', 'secure-custom-fields' ),
            'skip-forward' => esc_html__( 'Skip Forward', 'secure-custom-fields' ),
            'slack' => esc_html__( 'Slack', 'secure-custom-fields' ),
            'slash' => esc_html__( 'Slash', 'secure-custom-fields' ),
            'sliders' => esc_html__( 'Sliders', 'secure-custom-fields' ),
            'smartphone' => esc_html__( 'Smartphone', 'secure-custom-fields' ),
            'smile' => esc_html__( 'Smile', 'secure-custom-fields' ),
            'speaker' => esc_html__( 'Speaker', 'secure-custom-fields' ),
            'plus' => esc_html__( 'Plus', 'secure-custom-fields' ),
            'plus-circle' => esc_html__( 'Plus Circle', 'secure-custom-fields' ),
            'plus-square' => esc_html__( 'Plus Square', 'secure-custom-fields' ),
            'pocket' => esc_html__( 'Pocket', 'secure-custom-fields' ),
            'power' => esc_html__( 'Power', 'secure-custom-fields' ),
            'printer' => esc_html__( 'Printer', 'secure-custom-fields' ),
            'radio' => esc_html__( 'Radio', 'secure-custom-fields' ),
            'refresh-ccw' => esc_html__( 'Refresh Ccw', 'secure-custom-fields' ),
            'refresh-cw' => esc_html__( 'Refresh Cw', 'secure-custom-fields' ),
            'repeat' => esc_html__( 'Repeat', 'secure-custom-fields' ),
            'rewind' => esc_html__( 'Rewind', 'secure-custom-fields' ),
            'rotate-ccw' => esc_html__( 'Rotate Ccw', 'secure-custom-fields' ),
            'rotate-cw' => esc_html__( 'Rotate Cw', 'secure-custom-fields' ),
            'rss' => esc_html__( 'Rss', 'secure-custom-fields' ),
            'save' => esc_html__( 'Save', 'secure-custom-fields' ),
            'scissors' => esc_html__( 'Scissors', 'secure-custom-fields' ),
            'search' => esc_html__( 'Search', 'secure-custom-fields' ),
            'send' => esc_html__( 'Send', 'secure-custom-fields' ),
            'server' => esc_html__( 'Server', 'secure-custom-fields' ),
            'settings' => esc_html__( 'Settings', 'secure-custom-fields' ),
            'share' => esc_html__( 'Share', 'secure-custom-fields' ),
            'shield' => esc_html__( 'Shield', 'secure-custom-fields' ),
            'shield-off' => esc_html__( 'Shield Off', 'secure-custom-fields' ),
            'shopping-bag' => esc_html__( 'Shopping Bag', 'secure-custom-fields' ),
            'shopping-cart' => esc_html__( 'Shopping Cart', 'secure-custom-fields' ),
            'shuffle' => esc_html__( 'Shuffle', 'secure-custom-fields' ),
            'sidebar' => esc_html__( 'Sidebar', 'secure-custom-fields' ),
            'square' => esc_html__( 'Square', 'secure-custom-fields' ),
            'star' => esc_html__( 'Star', 'secure-custom-fields' ),
            'stop-circle' => esc_html__( 'Stop Circle', 'secure-custom-fields' ),
            'sun' => esc_html__( 'Sun', 'secure-custom-fields' ),
            'sunrise' => esc_html__( 'Sunrise', 'secure-custom-fields' ),
            'sunset' => esc_html__( 'Sunset', 'secure-custom-fields' ),
            'table' => esc_html__( 'Table', 'secure-custom-fields' ),
            'tablet' => esc_html__( 'Tablet', 'secure-custom-fields' ),
            'tag' => esc_html__( 'Tag', 'secure-custom-fields' ),
            'target' => esc_html__( 'Target', 'secure-custom-fields' ),
            'terminal' => esc_html__( 'Terminal', 'secure-custom-fields' ),
            'thermometer' => esc_html__( 'Thermometer', 'secure-custom-fields' ),
            'thumbs-down' => esc_html__( 'Thumbs Down', 'secure-custom-fields' ),
            'thumbs-up' => esc_html__( 'Thumbs Up', 'secure-custom-fields' ),
            'toggle-left' => esc_html__( 'Toggle Left', 'secure-custom-fields' ),
            'toggle-right' => esc_html__( 'Toggle Right', 'secure-custom-fields' ),
            'tool' => esc_html__( 'Tool', 'secure-custom-fields' ),
            'trash' => esc_html__( 'Trash', 'secure-custom-fields' ),
            'trello' => esc_html__( 'Trello', 'secure-custom-fields' ),
            'trending-down' => esc_html__( 'Trending Down', 'secure-custom-fields' ),
            'trending-up' => esc_html__( 'Trending Up', 'secure-custom-fields' ),
            'triangle' => esc_html__( 'Triangle', 'secure-custom-fields' ),
            'truck' => esc_html__( 'Truck', 'secure-custom-fields' ),
            'tv' => esc_html__( 'Tv', 'secure-custom-fields' ),
            'twitch' => esc_html__( 'Twitch', 'secure-custom-fields' ),
            'twitter' => esc_html__( 'Twitter', 'secure-custom-fields' ),
            'type' => esc_html__( 'Type', 'secure-custom-fields' ),
            'umbrella' => esc_html__( 'Umbrella', 'secure-custom-fields' ),
            'underline' => esc_html__( 'Underline', 'secure-custom-fields' ),
            'unlock' => esc_html__( 'Unlock', 'secure-custom-fields' ),
            'upload' => esc_html__( 'Upload', 'secure-custom-fields' ),
            'upload-cloud' => esc_html__( 'Upload Cloud', 'secure-custom-fields' ),
            'user-check' => esc_html__( 'User Check', 'secure-custom-fields' ),
            'user-minus' => esc_html__( 'User Minus', 'secure-custom-fields' ),
            'user' => esc_html__( 'User', 'secure-custom-fields' ),
            'user-plus' => esc_html__( 'User Plus', 'secure-custom-fields' ),
            'users' => esc_html__( 'Users', 'secure-custom-fields' ),
            'user-x' => esc_html__( 'User X', 'secure-custom-fields' ),
            'video' => esc_html__( 'Video', 'secure-custom-fields' ),
            'video-off' => esc_html__( 'Video Off', 'secure-custom-fields' ),
            'voicemail' => esc_html__( 'Voicemail', 'secure-custom-fields' ),
            'volume' => esc_html__( 'Volume', 'secure-custom-fields' ),
            'volume-x' => esc_html__( 'Volume X', 'secure-custom-fields' ),
            'watch' => esc_html__( 'Watch', 'secure-custom-fields' ),
            'wifi' => esc_html__( 'Wifi', 'secure-custom-fields' ),
            'wifi-off' => esc_html__( 'Wifi Off', 'secure-custom-fields' ),
            'wind' => esc_html__( 'Wind', 'secure-custom-fields' ),
            'x' => esc_html__( 'X', 'secure-custom-fields' ),
            'x-circle' => esc_html__( 'X Circle', 'secure-custom-fields' ),
            'x-octagon' => esc_html__( 'X Octagon', 'secure-custom-fields' ),
            'x-square' => esc_html__( 'X Square', 'secure-custom-fields' ),
            'youtube' => esc_html__( 'Youtube', 'secure-custom-fields' ),
            'zap' => esc_html__( 'Zap', 'secure-custom-fields' ),
            'zap-off' => esc_html__( 'Zap Off', 'secure-custom-fields' ),
            'zoom-in' => esc_html__( 'Zoom In', 'secure-custom-fields' ),
            'zoom-out' => esc_html__( 'Zoom Out', 'secure-custom-fields' ),
        ];

        return  $dashicons;
    }

    /**
     * Returns the schema used by the REST API.
     *
     * @since 1.0.0
     *
     * @param array $field The main field array.
     * @return array
     */
    public function get_rest_schema( array $field ): array {
        return array(
            'type'       => array( 'object', 'null' ),
            'required'   => ! empty( $field['required'] ),
            'description' => esc_html__( 'The type of icon to save.', 'secure-custom-fields' ),
        );
    }

    /**
     * Validates a value sent via the REST API.
     *
     * @since 1.0.0
     *
     * @param boolean    $valid The current validity boolean.
     * @param array|null $value The value of the field.
     * @param array      $field The main field array.
     * @return boolean|WP_Error
     */
    public function validate_rest_value( $valid, $value, $field ) {
        if ( is_null( $value ) ) {
            if ( ! empty( $field['required'] ) ) {
                return new WP_Error(
                    'rest_property_required',
                    /* translators: %s - field name */
                    sprintf( __( '%s is a required property of acf.', 'secure-custom-fields' ), $field['name'] )
                );
            } else {
                return $valid;
            }
        }

        if ( ! empty( $value['type'] ) && 'media_library' === $value['type'] ) {
            $param = sprintf( '%s[%s][value]', $field['prefix'], $field['name'] );
            $data  = array(
                'param' => $param,
                'value' => (int) $value['value'],
            );

            if ( ! is_int( $value['value'] ) || 'attachment' !== get_post_type( $value['value'] ) ) {
                /* translators: %s - field/param name */
                $error = sprintf( __( '%s requires a valid attachment ID when type is set to media_library.', 'secure-custom-fields' ), $param );
                return new WP_Error( 'rest_invalid_param', $error, $data );
            }
        }

        return $valid;
    }
}

acf_register_field_type( 'acf_field_feather_icon' );
endif;
