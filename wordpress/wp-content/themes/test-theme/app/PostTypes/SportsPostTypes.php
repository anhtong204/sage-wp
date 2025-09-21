<?php

namespace App\PostTypes;

/**
 * Sports Custom Post Types Registration
 * 
 * This class handles the registration of custom post types for the sports application.
 * It integrates with WordPress to provide admin interfaces for managing sports data.
 */
class SportsPostTypes
{
    public function __construct()
    {
        \add_action('init', [$this, 'registerPostTypes'], 20); // Higher priority to ensure menu is registered first
        \add_action('init', [$this, 'registerTaxonomies'], 20);
        \add_action('add_meta_boxes', [$this, 'addMetaBoxes']);
        \add_action('save_post', [$this, 'saveMetaBoxes']);
    }

    public function registerPostTypes()
    {
        $this->registerCountries();
        $this->registerCompetitions();
        $this->registerTeams();
        $this->registerMatches();
    }

    /**
     * Register Countries Custom Post Type
     */
    private function registerCountries()
    {
        $labels = [
            'name'                  => __('Countries', 'sage'),
            'singular_name'         => __('Country', 'sage'),
            'menu_name'             => __('Countries', 'sage'),
            'name_admin_bar'        => __('Country', 'sage'),
            'archives'              => __('Country Archives', 'sage'),
            'attributes'            => __('Country Attributes', 'sage'),
            'parent_item_colon'     => __('Parent Country:', 'sage'),
            'all_items'             => __('All Countries', 'sage'),
            'add_new_item'          => __('Add New Country', 'sage'),
            'add_new'               => __('Add New', 'sage'),
            'new_item'              => __('New Country', 'sage'),
            'edit_item'             => __('Edit Country', 'sage'),
            'update_item'           => __('Update Country', 'sage'),
            'view_item'             => __('View Country', 'sage'),
            'view_items'            => __('View Countries', 'sage'),
            'search_items'          => __('Search Country', 'sage'),
        ];

        $args = [
            'label'                 => __('Country', 'sage'),
            'description'           => __('Countries for sports teams and competitions', 'sage'),
            'labels'                => $labels,
            'supports'              => ['title', 'editor', 'thumbnail', 'custom-fields'],
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true, // Changed to true to show in main menu
            'menu_position'         => 20,
            'menu_icon'             => 'dashicons-flag',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'show_in_rest'          => true,
            'rest_base'             => 'countries',
        ];

        \register_post_type('country', $args);
    }

    /**
     * Register Competitions Custom Post Type
     */
    private function registerCompetitions()
    {
        $labels = [
            'name'                  => __('Competitions', 'sage'),
            'singular_name'         => __('Competition', 'sage'),
            'menu_name'             => __('Competitions', 'sage'),
            'name_admin_bar'        => __('Competition', 'sage'),
            'archives'              => __('Competition Archives', 'sage'),
            'attributes'            => __('Competition Attributes', 'sage'),
            'parent_item_colon'     => __('Parent Competition:', 'sage'),
            'all_items'             => __('All Competitions', 'sage'),
            'add_new_item'          => __('Add New Competition', 'sage'),
            'add_new'               => __('Add New', 'sage'),
            'new_item'              => __('New Competition', 'sage'),
            'edit_item'             => __('Edit Competition', 'sage'),
            'update_item'           => __('Update Competition', 'sage'),
            'view_item'             => __('View Competition', 'sage'),
            'view_items'            => __('View Competitions', 'sage'),
            'search_items'          => __('Search Competition', 'sage'),
        ];

        $args = [
            'label'                 => __('Competition', 'sage'),
            'description'           => __('Sports competitions and tournaments', 'sage'),
            'labels'                => $labels,
            'supports'              => ['title', 'editor', 'thumbnail', 'custom-fields'],
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true, // Changed to true to show in main menu
            'menu_position'         => 21,
            'menu_icon'             => 'dashicons-awards',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'show_in_rest'          => true,
            'rest_base'             => 'competitions',
        ];

        \register_post_type('competition', $args);
    }

    /**
     * Register Teams Custom Post Type
     */
    private function registerTeams()
    {
        $labels = [
            'name'                  => __('Teams', 'sage'),
            'singular_name'         => __('Team', 'sage'),
            'menu_name'             => __('Teams', 'sage'),
            'name_admin_bar'        => __('Team', 'sage'),
            'archives'              => __('Team Archives', 'sage'),
            'attributes'            => __('Team Attributes', 'sage'),
            'parent_item_colon'     => __('Parent Team:', 'sage'),
            'all_items'             => __('All Teams', 'sage'),
            'add_new_item'          => __('Add New Team', 'sage'),
            'add_new'               => __('Add New', 'sage'),
            'new_item'              => __('New Team', 'sage'),
            'edit_item'             => __('Edit Team', 'sage'),
            'update_item'           => __('Update Team', 'sage'),
            'view_item'             => __('View Team', 'sage'),
            'view_items'            => __('View Teams', 'sage'),
            'search_items'          => __('Search Team', 'sage'),
        ];

        $args = [
            'label'                 => __('Team', 'sage'),
            'description'           => __('Sports teams', 'sage'),
            'labels'                => $labels,
            'supports'              => ['title', 'editor', 'thumbnail', 'custom-fields'],
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true, // Changed to true to show in main menu
            'menu_position'         => 22,
            'menu_icon'             => 'dashicons-groups',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'show_in_rest'          => true,
            'rest_base'             => 'teams',
        ];

        \register_post_type('team', $args);
    }

    /**
     * Register Matches Custom Post Type
     */
    private function registerMatches()
    {
        $labels = [
            'name'                  => __('Matches', 'sage'),
            'singular_name'         => __('Match', 'sage'),
            'menu_name'             => __('Matches', 'sage'),
            'name_admin_bar'        => __('Match', 'sage'),
            'archives'              => __('Match Archives', 'sage'),
            'attributes'            => __('Match Attributes', 'sage'),
            'parent_item_colon'     => __('Parent Match:', 'sage'),
            'all_items'             => __('All Matches', 'sage'),
            'add_new_item'          => __('Add New Match', 'sage'),
            'add_new'               => __('Add New', 'sage'),
            'new_item'              => __('New Match', 'sage'),
            'edit_item'             => __('Edit Match', 'sage'),
            'update_item'           => __('Update Match', 'sage'),
            'view_item'             => __('View Match', 'sage'),
            'view_items'            => __('View Matches', 'sage'),
            'search_items'          => __('Search Match', 'sage'),
        ];

        $args = [
            'label'                 => __('Match', 'sage'),
            'description'           => __('Sports matches and fixtures', 'sage'),
            'labels'                => $labels,
            'supports'              => ['title', 'editor', 'custom-fields'],
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true, // Changed to true to show in main menu
            'menu_position'         => 23,
            'menu_icon'             => 'dashicons-calendar-alt',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'show_in_rest'          => true,
            'rest_base'             => 'matches',
        ];

        \register_post_type('match', $args);
    }

    /**
     * Register Custom Taxonomies
     */
    public function registerTaxonomies()
    {
        // Competition Type taxonomy
        \register_taxonomy('competition_type', 'competition', [
            'labels' => [
                'name' => __('Competition Types', 'sage'),
                'singular_name' => __('Competition Type', 'sage'),
            ],
            'public' => true,
            'hierarchical' => true,
            'show_in_rest' => true,
        ]);

        // Season taxonomy
        \register_taxonomy('season', ['competition', 'match'], [
            'labels' => [
                'name' => __('Seasons', 'sage'),
                'singular_name' => __('Season', 'sage'),
            ],
            'public' => true,
            'hierarchical' => false,
            'show_in_rest' => true,
        ]);
    }

    /**
     * Add Meta Boxes
     */
    public function addMetaBoxes()
    {
        // Country meta boxes
        add_meta_box(
            'country_details',
            __('Country Details', 'sage'),
            [$this, 'countryMetaBox'],
            'country',
            'normal',
            'high'
        );

        // Competition meta boxes
        add_meta_box(
            'competition_details',
            __('Competition Details', 'sage'),
            [$this, 'competitionMetaBox'],
            'competition',
            'normal',
            'high'
        );

        // Team meta boxes
        add_meta_box(
            'team_details',
            __('Team Details', 'sage'),
            [$this, 'teamMetaBox'],
            'team',
            'normal',
            'high'
        );

        // Match meta boxes
        add_meta_box(
            'match_details',
            __('Match Details', 'sage'),
            [$this, 'matchMetaBox'],
            'match',
            'normal',
            'high'
        );
    }

    /**
     * Country Meta Box
     */
    public function countryMetaBox($post)
    {
        wp_nonce_field('country_meta_box', 'country_meta_box_nonce');
        
        $country_code = get_post_meta($post->ID, '_country_code', true);
        $flag_url = get_post_meta($post->ID, '_flag_url', true);
        
        echo '<table class="form-table">';
        echo '<tr><th scope="row"><label for="country_code">' . __('Country Code (ISO 3166-1)', 'sage') . '</label></th>';
        echo '<td><input type="text" id="country_code" name="country_code" value="' . esc_attr($country_code) . '" maxlength="3" style="text-transform: uppercase;" /></td></tr>';
        echo '<tr><th scope="row"><label for="flag_url">' . __('Flag URL', 'sage') . '</label></th>';
        echo '<td><input type="url" id="flag_url" name="flag_url" value="' . esc_attr($flag_url) . '" class="regular-text" /></td></tr>';
        echo '</table>';
    }

    /**
     * Competition Meta Box
     */
    public function competitionMetaBox($post)
    {
        wp_nonce_field('competition_meta_box', 'competition_meta_box_nonce');
        
        $competition_type = get_post_meta($post->ID, '_competition_type', true);
        $season = get_post_meta($post->ID, '_season', true);
        $start_date = get_post_meta($post->ID, '_start_date', true);
        $end_date = get_post_meta($post->ID, '_end_date', true);
        $logo_url = get_post_meta($post->ID, '_logo_url', true);
        $country_id = get_post_meta($post->ID, '_country_id', true);
        
        echo '<table class="form-table">';
        echo '<tr><th scope="row"><label for="competition_type">' . __('Competition Type', 'sage') . '</label></th>';
        echo '<td><select id="competition_type" name="competition_type">';
        echo '<option value="league"' . selected($competition_type, 'league', false) . '>' . __('League', 'sage') . '</option>';
        echo '<option value="cup"' . selected($competition_type, 'cup', false) . '>' . __('Cup', 'sage') . '</option>';
        echo '<option value="international"' . selected($competition_type, 'international', false) . '>' . __('International', 'sage') . '</option>';
        echo '</select></td></tr>';
        echo '<tr><th scope="row"><label for="season">' . __('Season', 'sage') . '</label></th>';
        echo '<td><input type="text" id="season" name="season" value="' . esc_attr($season) . '" placeholder="2023-24" /></td></tr>';
        echo '<tr><th scope="row"><label for="start_date">' . __('Start Date', 'sage') . '</label></th>';
        echo '<td><input type="date" id="start_date" name="start_date" value="' . esc_attr($start_date) . '" /></td></tr>';
        echo '<tr><th scope="row"><label for="end_date">' . __('End Date', 'sage') . '</label></th>';
        echo '<td><input type="date" id="end_date" name="end_date" value="' . esc_attr($end_date) . '" /></td></tr>';
        echo '<tr><th scope="row"><label for="logo_url">' . __('Logo URL', 'sage') . '</label></th>';
        echo '<td><input type="url" id="logo_url" name="logo_url" value="' . esc_attr($logo_url) . '" class="regular-text" /></td></tr>';
        echo '<tr><th scope="row"><label for="country_id">' . __('Country', 'sage') . '</label></th>';
        echo '<td><select id="country_id" name="country_id"><option value="">' . __('Select Country', 'sage') . '</option>';
        
        $countries = get_posts(['post_type' => 'country', 'numberposts' => -1, 'post_status' => 'publish']);
        foreach ($countries as $country) {
            echo '<option value="' . $country->ID . '"' . selected($country_id, $country->ID, false) . '>' . esc_html($country->post_title) . '</option>';
        }
        echo '</select></td></tr>';
        echo '</table>';
    }

    /**
     * Team Meta Box
     */
    public function teamMetaBox($post)
    {
        wp_nonce_field('team_meta_box', 'team_meta_box_nonce');
        
        $short_name = get_post_meta($post->ID, '_short_name', true);
        $founded_year = get_post_meta($post->ID, '_founded_year', true);
        $stadium = get_post_meta($post->ID, '_stadium', true);
        $logo_url = get_post_meta($post->ID, '_logo_url', true);
        $website_url = get_post_meta($post->ID, '_website_url', true);
        $country_id = get_post_meta($post->ID, '_country_id', true);
        
        echo '<table class="form-table">';
        echo '<tr><th scope="row"><label for="short_name">' . __('Short Name', 'sage') . '</label></th>';
        echo '<td><input type="text" id="short_name" name="short_name" value="' . esc_attr($short_name) . '" maxlength="50" /></td></tr>';
        echo '<tr><th scope="row"><label for="founded_year">' . __('Founded Year', 'sage') . '</label></th>';
        echo '<td><input type="number" id="founded_year" name="founded_year" value="' . esc_attr($founded_year) . '" min="1800" max="' . date('Y') . '" /></td></tr>';
        echo '<tr><th scope="row"><label for="stadium">' . __('Stadium', 'sage') . '</label></th>';
        echo '<td><input type="text" id="stadium" name="stadium" value="' . esc_attr($stadium) . '" class="regular-text" /></td></tr>';
        echo '<tr><th scope="row"><label for="logo_url">' . __('Logo URL', 'sage') . '</label></th>';
        echo '<td><input type="url" id="logo_url" name="logo_url" value="' . esc_attr($logo_url) . '" class="regular-text" /></td></tr>';
        echo '<tr><th scope="row"><label for="website_url">' . __('Website URL', 'sage') . '</label></th>';
        echo '<td><input type="url" id="website_url" name="website_url" value="' . esc_attr($website_url) . '" class="regular-text" /></td></tr>';
        echo '<tr><th scope="row"><label for="country_id">' . __('Country', 'sage') . '</label></th>';
        echo '<td><select id="country_id" name="country_id"><option value="">' . __('Select Country', 'sage') . '</option>';
        
        $countries = get_posts(['post_type' => 'country', 'numberposts' => -1, 'post_status' => 'publish']);
        foreach ($countries as $country) {
            echo '<option value="' . $country->ID . '"' . selected($country_id, $country->ID, false) . '>' . esc_html($country->post_title) . '</option>';
        }
        echo '</select></td></tr>';
        echo '</table>';
    }

    /**
     * Match Meta Box
     */
    public function matchMetaBox($post)
    {
        wp_nonce_field('match_meta_box', 'match_meta_box_nonce');
        
        $competition_id = get_post_meta($post->ID, '_competition_id', true);
        $home_team_id = get_post_meta($post->ID, '_home_team_id', true);
        $away_team_id = get_post_meta($post->ID, '_away_team_id', true);
        $match_date = get_post_meta($post->ID, '_match_date', true);
        $venue = get_post_meta($post->ID, '_venue', true);
        $round = get_post_meta($post->ID, '_round', true);
        $status = get_post_meta($post->ID, '_status', true);
        $home_score = get_post_meta($post->ID, '_home_score', true);
        $away_score = get_post_meta($post->ID, '_away_score', true);
        $referee = get_post_meta($post->ID, '_referee', true);
        
        echo '<table class="form-table">';
        echo '<tr><th scope="row"><label for="competition_id">' . __('Competition', 'sage') . '</label></th>';
        echo '<td><select id="competition_id" name="competition_id" required><option value="">' . __('Select Competition', 'sage') . '</option>';
        
        $competitions = get_posts(['post_type' => 'competition', 'numberposts' => -1, 'post_status' => 'publish']);
        foreach ($competitions as $competition) {
            echo '<option value="' . $competition->ID . '"' . selected($competition_id, $competition->ID, false) . '>' . esc_html($competition->post_title) . '</option>';
        }
        echo '</select></td></tr>';
        
        echo '<tr><th scope="row"><label for="home_team_id">' . __('Home Team', 'sage') . '</label></th>';
        echo '<td><select id="home_team_id" name="home_team_id" required><option value="">' . __('Select Home Team', 'sage') . '</option>';
        
        $teams = get_posts(['post_type' => 'team', 'numberposts' => -1, 'post_status' => 'publish']);
        foreach ($teams as $team) {
            echo '<option value="' . $team->ID . '"' . selected($home_team_id, $team->ID, false) . '>' . esc_html($team->post_title) . '</option>';
        }
        echo '</select></td></tr>';
        
        echo '<tr><th scope="row"><label for="away_team_id">' . __('Away Team', 'sage') . '</label></th>';
        echo '<td><select id="away_team_id" name="away_team_id" required><option value="">' . __('Select Away Team', 'sage') . '</option>';
        
        foreach ($teams as $team) {
            echo '<option value="' . $team->ID . '"' . selected($away_team_id, $team->ID, false) . '>' . esc_html($team->post_title) . '</option>';
        }
        echo '</select></td></tr>';
        
        echo '<tr><th scope="row"><label for="match_date">' . __('Match Date & Time', 'sage') . '</label></th>';
        echo '<td><input type="datetime-local" id="match_date" name="match_date" value="' . esc_attr($match_date) . '" required /></td></tr>';
        echo '<tr><th scope="row"><label for="venue">' . __('Venue', 'sage') . '</label></th>';
        echo '<td><input type="text" id="venue" name="venue" value="' . esc_attr($venue) . '" class="regular-text" /></td></tr>';
        echo '<tr><th scope="row"><label for="round">' . __('Round', 'sage') . '</label></th>';
        echo '<td><input type="text" id="round" name="round" value="' . esc_attr($round) . '" placeholder="Matchday 15, Quarter Final" /></td></tr>';
        echo '<tr><th scope="row"><label for="status">' . __('Status', 'sage') . '</label></th>';
        echo '<td><select id="status" name="status">';
        $statuses = ['scheduled', 'live', 'halftime', 'finished', 'postponed', 'cancelled'];
        foreach ($statuses as $status_option) {
            echo '<option value="' . $status_option . '"' . selected($status, $status_option, false) . '>' . ucfirst($status_option) . '</option>';
        }
        echo '</select></td></tr>';
        echo '<tr><th scope="row"><label for="home_score">' . __('Home Score', 'sage') . '</label></th>';
        echo '<td><input type="number" id="home_score" name="home_score" value="' . esc_attr($home_score) . '" min="0" /></td></tr>';
        echo '<tr><th scope="row"><label for="away_score">' . __('Away Score', 'sage') . '</label></th>';
        echo '<td><input type="number" id="away_score" name="away_score" value="' . esc_attr($away_score) . '" min="0" /></td></tr>';
        echo '<tr><th scope="row"><label for="referee">' . __('Referee', 'sage') . '</label></th>';
        echo '<td><input type="text" id="referee" name="referee" value="' . esc_attr($referee) . '" class="regular-text" /></td></tr>';
        echo '</table>';
    }

    /**
     * Save Meta Boxes
     */
    public function saveMetaBoxes($post_id)
    {
        // Security checks
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $post_type = get_post_type($post_id);

        switch ($post_type) {
            case 'country':
                if (isset($_POST['country_meta_box_nonce']) && wp_verify_nonce($_POST['country_meta_box_nonce'], 'country_meta_box')) {
                    $this->saveCountryMeta($post_id);
                }
                break;
            case 'competition':
                if (isset($_POST['competition_meta_box_nonce']) && wp_verify_nonce($_POST['competition_meta_box_nonce'], 'competition_meta_box')) {
                    $this->saveCompetitionMeta($post_id);
                }
                break;
            case 'team':
                if (isset($_POST['team_meta_box_nonce']) && wp_verify_nonce($_POST['team_meta_box_nonce'], 'team_meta_box')) {
                    $this->saveTeamMeta($post_id);
                }
                break;
            case 'match':
                if (isset($_POST['match_meta_box_nonce']) && wp_verify_nonce($_POST['match_meta_box_nonce'], 'match_meta_box')) {
                    $this->saveMatchMeta($post_id);
                }
                break;
        }
    }

    private function saveCountryMeta($post_id)
    {
        $fields = ['country_code', 'flag_url'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
    }

    private function saveCompetitionMeta($post_id)
    {
        $fields = ['competition_type', 'season', 'start_date', 'end_date', 'logo_url', 'country_id'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
    }

    private function saveTeamMeta($post_id)
    {
        $fields = ['short_name', 'founded_year', 'stadium', 'logo_url', 'website_url', 'country_id'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
    }

    private function saveMatchMeta($post_id)
    {
        $fields = ['competition_id', 'home_team_id', 'away_team_id', 'match_date', 'venue', 'round', 'status', 'home_score', 'away_score', 'referee'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}