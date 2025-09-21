<?php

namespace App\Admin;

/**
 * Sports Admin Menu
 * 
 * Creates the admin menu structure for the sports management system
 */
class SportsAdminMenu
{
    public function __construct()
    {
        \add_action('admin_menu', [$this, 'addAdminMenu']);
        \add_action('admin_enqueue_scripts', [$this, 'enqueueAdminScripts']);
    }

    /**
     * Add the main sports management menu
     */
    public function addAdminMenu()
    {
        // Main menu page
        \add_menu_page(
            __('Sports Management', 'sage'),
            __('Sports Management', 'sage'),
            'manage_options',
            'sports-management',
            [$this, 'dashboardPage'],
            'dashicons-awards',
            30
        );

        // Dashboard submenu (same as main page)
        \add_submenu_page(
            'sports-management',
            __('Dashboard', 'sage'),
            __('Dashboard', 'sage'),
            'manage_options',
            'sports-management',
            [$this, 'dashboardPage']
        );

        // Countries submenu
        \add_submenu_page(
            'sports-management',
            __('Countries', 'sage'),
            __('Countries', 'sage'),
            'manage_options',
            'edit.php?post_type=country'
        );

        // Competitions submenu
        \add_submenu_page(
            'sports-management',
            __('Competitions', 'sage'),
            __('Competitions', 'sage'),
            'manage_options',
            'edit.php?post_type=competition'
        );

        // Teams submenu
        \add_submenu_page(
            'sports-management',
            __('Teams', 'sage'),
            __('Teams', 'sage'),
            'manage_options',
            'edit.php?post_type=team'
        );

        // Matches submenu
        \add_submenu_page(
            'sports-management',
            __('Matches', 'sage'),
            __('Matches', 'sage'),
            'manage_options',
            'edit.php?post_type=match'
        );

        // Statistics submenu
        \add_submenu_page(
            'sports-management',
            __('Statistics', 'sage'),
            __('Statistics', 'sage'),
            'manage_options',
            'sports-statistics',
            [$this, 'statisticsPage']
        );

        // Import/Export submenu
        \add_submenu_page(
            'sports-management',
            __('Import/Export', 'sage'),
            __('Import/Export', 'sage'),
            'manage_options',
            'sports-import-export',
            [$this, 'importExportPage']
        );
    }

    /**
     * Dashboard page content
     */
    public function dashboardPage()
    {
        $countries_count = \wp_count_posts('country')->publish ?? 0;
        $competitions_count = \wp_count_posts('competition')->publish ?? 0;
        $teams_count = \wp_count_posts('team')->publish ?? 0;
        $matches_count = \wp_count_posts('match')->publish ?? 0;

        ?>
        <div class="wrap">
            <h1><?php echo __('Sports Management Dashboard', 'sage'); ?></h1>
            
            <div class="sports-dashboard-stats">
                <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
                    
                    <div class="stat-card" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;">
                        <h3><?php echo __('Countries', 'sage'); ?></h3>
                        <p style="font-size: 2em; margin: 10px 0; color: #0073aa;"><?php echo $countries_count; ?></p>
                        <a href="<?php echo \admin_url('edit.php?post_type=country'); ?>" class="button">
                            <?php echo __('Manage Countries', 'sage'); ?>
                        </a>
                    </div>

                    <div class="stat-card" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;">
                        <h3><?php echo __('Competitions', 'sage'); ?></h3>
                        <p style="font-size: 2em; margin: 10px 0; color: #00a32a;"><?php echo $competitions_count; ?></p>
                        <a href="<?php echo \admin_url('edit.php?post_type=competition'); ?>" class="button">
                            <?php echo __('Manage Competitions', 'sage'); ?>
                        </a>
                    </div>

                    <div class="stat-card" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;">
                        <h3><?php echo __('Teams', 'sage'); ?></h3>
                        <p style="font-size: 2em; margin: 10px 0; color: #d63638;"><?php echo $teams_count; ?></p>
                        <a href="<?php echo \admin_url('edit.php?post_type=team'); ?>" class="button">
                            <?php echo __('Manage Teams', 'sage'); ?>
                        </a>
                    </div>

                    <div class="stat-card" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;">
                        <h3><?php echo __('Matches', 'sage'); ?></h3>
                        <p style="font-size: 2em; margin: 10px 0; color: #f56e28;"><?php echo $matches_count; ?></p>
                        <a href="<?php echo \admin_url('edit.php?post_type=match'); ?>" class="button">
                            <?php echo __('Manage Matches', 'sage'); ?>
                        </a>
                    </div>

                </div>
            </div>

            <div class="sports-recent-activity" style="margin-top: 30px;">
                <h2><?php echo __('Recent Activity', 'sage'); ?></h2>
                <?php $this->displayRecentActivity(); ?>
            </div>

            <div class="sports-quick-actions" style="margin-top: 30px;">
                <h2><?php echo __('Quick Actions', 'sage'); ?></h2>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="<?php echo \admin_url('post-new.php?post_type=country'); ?>" class="button button-primary">
                        <?php echo __('Add New Country', 'sage'); ?>
                    </a>
                    <a href="<?php echo \admin_url('post-new.php?post_type=competition'); ?>" class="button button-primary">
                        <?php echo __('Add New Competition', 'sage'); ?>
                    </a>
                    <a href="<?php echo \admin_url('post-new.php?post_type=team'); ?>" class="button button-primary">
                        <?php echo __('Add New Team', 'sage'); ?>
                    </a>
                    <a href="<?php echo \admin_url('post-new.php?post_type=match'); ?>" class="button button-primary">
                        <?php echo __('Add New Match', 'sage'); ?>
                    </a>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Statistics page content
     */
    public function statisticsPage()
    {
        ?>
        <div class="wrap">
            <h1><?php echo __('Sports Statistics', 'sage'); ?></h1>
            
            <div class="statistics-content">
                <h2><?php echo __('Competition Statistics', 'sage'); ?></h2>
                <?php $this->displayCompetitionStats(); ?>

                <h2><?php echo __('Team Performance', 'sage'); ?></h2>
                <?php $this->displayTeamStats(); ?>

                <h2><?php echo __('Match Statistics', 'sage'); ?></h2>
                <?php $this->displayMatchStats(); ?>
            </div>
        </div>
        <?php
    }

    /**
     * Import/Export page content
     */
    public function importExportPage()
    {
        ?>
        <div class="wrap">
            <h1><?php echo __('Import/Export Data', 'sage'); ?></h1>
            
            <div class="import-export-content">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div class="import-section">
                        <h2><?php echo __('Import Data', 'sage'); ?></h2>
                        <form method="post" enctype="multipart/form-data">
                            <?php \wp_nonce_field('sports_import_data', 'sports_import_nonce'); ?>
                            
                            <table class="form-table">
                                <tr>
                                    <th scope="row"><?php echo __('Data Type', 'sage'); ?></th>
                                    <td>
                                        <select name="import_type">
                                            <option value="countries"><?php echo __('Countries', 'sage'); ?></option>
                                            <option value="competitions"><?php echo __('Competitions', 'sage'); ?></option>
                                            <option value="teams"><?php echo __('Teams', 'sage'); ?></option>
                                            <option value="matches"><?php echo __('Matches', 'sage'); ?></option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row"><?php echo __('CSV File', 'sage'); ?></th>
                                    <td>
                                        <input type="file" name="import_file" accept=".csv" required />
                                        <p class="description">
                                            <?php echo __('Upload a CSV file with the data to import.', 'sage'); ?>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <p class="submit">
                                <input type="submit" name="import_data" class="button button-primary" 
                                       value="<?php echo __('Import Data', 'sage'); ?>" />
                            </p>
                        </form>
                    </div>

                    <div class="export-section">
                        <h2><?php echo __('Export Data', 'sage'); ?></h2>
                        <form method="post">
                            <?php \wp_nonce_field('sports_export_data', 'sports_export_nonce'); ?>
                            
                            <table class="form-table">
                                <tr>
                                    <th scope="row"><?php echo __('Data Type', 'sage'); ?></th>
                                    <td>
                                        <select name="export_type">
                                            <option value="countries"><?php echo __('Countries', 'sage'); ?></option>
                                            <option value="competitions"><?php echo __('Competitions', 'sage'); ?></option>
                                            <option value="teams"><?php echo __('Teams', 'sage'); ?></option>
                                            <option value="matches"><?php echo __('Matches', 'sage'); ?></option>
                                            <option value="all"><?php echo __('All Data', 'sage'); ?></option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row"><?php echo __('Format', 'sage'); ?></th>
                                    <td>
                                        <select name="export_format">
                                            <option value="csv"><?php echo __('CSV', 'sage'); ?></option>
                                            <option value="json"><?php echo __('JSON', 'sage'); ?></option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                            
                            <p class="submit">
                                <input type="submit" name="export_data" class="button button-primary" 
                                       value="<?php echo __('Export Data', 'sage'); ?>" />
                            </p>
                        </form>
                    </div>
                </div>

                <div class="database-sync" style="margin-top: 30px; padding: 20px; background: #f1f1f1; border-radius: 4px;">
                    <h2><?php echo __('Database Synchronization', 'sage'); ?></h2>
                    <p><?php echo __('Sync WordPress posts with the sports database tables for better performance.', 'sage'); ?></p>
                    
                    <form method="post">
                        <?php \wp_nonce_field('sports_sync_database', 'sports_sync_nonce'); ?>
                        <p class="submit">
                            <input type="submit" name="sync_to_database" class="button button-secondary" 
                                   value="<?php echo __('Sync to Database Tables', 'sage'); ?>" />
                            <input type="submit" name="sync_from_database" class="button button-secondary" 
                                   value="<?php echo __('Sync from Database Tables', 'sage'); ?>" />
                        </p>
                    </form>
                </div>
            </div>
        </div>
        <?php

        // Handle form submissions
        $this->handleImportExport();
    }

    /**
     * Display recent activity
     */
    private function displayRecentActivity()
    {
        $recent_posts = \get_posts([
            'post_type' => ['country', 'competition', 'team', 'match'],
            'numberposts' => 10,
            'post_status' => ['publish', 'draft'],
            'orderby' => 'date',
            'order' => 'DESC'
        ]);

        if (empty($recent_posts)) {
            echo '<p>' . __('No recent activity.', 'sage') . '</p>';
            return;
        }

        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr>';
        echo '<th>' . __('Title', 'sage') . '</th>';
        echo '<th>' . __('Type', 'sage') . '</th>';
        echo '<th>' . __('Status', 'sage') . '</th>';
        echo '<th>' . __('Date', 'sage') . '</th>';
        echo '<th>' . __('Actions', 'sage') . '</th>';
        echo '</tr></thead>';
        echo '<tbody>';

        foreach ($recent_posts as $post) {
            echo '<tr>';
            echo '<td><strong>' . \esc_html($post->post_title) . '</strong></td>';
            echo '<td>' . \ucfirst($post->post_type) . '</td>';
            echo '<td>' . \ucfirst($post->post_status) . '</td>';
            echo '<td>' . \get_the_date('Y-m-d H:i', $post) . '</td>';
            echo '<td>';
            echo '<a href="' . \get_edit_post_link($post->ID) . '">' . __('Edit', 'sage') . '</a> | ';
            echo '<a href="' . \get_permalink($post->ID) . '">' . __('View', 'sage') . '</a>';
            echo '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    /**
     * Display competition statistics
     */
    private function displayCompetitionStats()
    {
        global $wpdb;
        
        $competitions = \get_posts([
            'post_type' => 'competition',
            'numberposts' => -1,
            'post_status' => 'publish'
        ]);

        if (empty($competitions)) {
            echo '<p>' . __('No competitions found.', 'sage') . '</p>';
            return;
        }

        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr>';
        echo '<th>' . __('Competition', 'sage') . '</th>';
        echo '<th>' . __('Type', 'sage') . '</th>';
        echo '<th>' . __('Season', 'sage') . '</th>';
        echo '<th>' . __('Total Matches', 'sage') . '</th>';
        echo '<th>' . __('Completed Matches', 'sage') . '</th>';
        echo '</tr></thead>';
        echo '<tbody>';

        foreach ($competitions as $competition) {
            $type = \get_post_meta($competition->ID, '_competition_type', true);
            $season = \get_post_meta($competition->ID, '_season', true);
            
            // Count matches for this competition
            $total_matches = \get_posts([
                'post_type' => 'match',
                'meta_query' => [
                    [
                        'key' => '_competition_id',
                        'value' => $competition->ID,
                        'compare' => '='
                    ]
                ],
                'numberposts' => -1,
                'fields' => 'ids'
            ]);

            $completed_matches = \get_posts([
                'post_type' => 'match',
                'meta_query' => [
                    [
                        'key' => '_competition_id',
                        'value' => $competition->ID,
                        'compare' => '='
                    ],
                    [
                        'key' => '_status',
                        'value' => 'finished',
                        'compare' => '='
                    ]
                ],
                'numberposts' => -1,
                'fields' => 'ids'
            ]);

            echo '<tr>';
            echo '<td><strong>' . \esc_html($competition->post_title) . '</strong></td>';
            echo '<td>' . \ucfirst($type) . '</td>';
            echo '<td>' . \esc_html($season) . '</td>';
            echo '<td>' . \count($total_matches) . '</td>';
            echo '<td>' . \count($completed_matches) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    /**
     * Display team statistics
     */
    private function displayTeamStats()
    {
        $teams = \get_posts([
            'post_type' => 'team',
            'numberposts' => 10,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC'
        ]);

        if (empty($teams)) {
            echo '<p>' . __('No teams found.', 'sage') . '</p>';
            return;
        }

        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr>';
        echo '<th>' . __('Team', 'sage') . '</th>';
        echo '<th>' . __('Country', 'sage') . '</th>';
        echo '<th>' . __('Stadium', 'sage') . '</th>';
        echo '<th>' . __('Total Matches', 'sage') . '</th>';
        echo '<th>' . __('Home Matches', 'sage') . '</th>';
        echo '<th>' . __('Away Matches', 'sage') . '</th>';
        echo '</tr></thead>';
        echo '<tbody>';

        foreach ($teams as $team) {
            $country_id = \get_post_meta($team->ID, '_country_id', true);
            $stadium = \get_post_meta($team->ID, '_stadium', true);
            
            $country_name = '';
            if ($country_id) {
                $country = \get_post($country_id);
                $country_name = $country ? $country->post_title : '';
            }

            // Count matches
            $home_matches = \get_posts([
                'post_type' => 'match',
                'meta_query' => [
                    [
                        'key' => '_home_team_id',
                        'value' => $team->ID,
                        'compare' => '='
                    ]
                ],
                'numberposts' => -1,
                'fields' => 'ids'
            ]);

            $away_matches = \get_posts([
                'post_type' => 'match',
                'meta_query' => [
                    [
                        'key' => '_away_team_id',
                        'value' => $team->ID,
                        'compare' => '='
                    ]
                ],
                'numberposts' => -1,
                'fields' => 'ids'
            ]);

            echo '<tr>';
            echo '<td><strong>' . \esc_html($team->post_title) . '</strong></td>';
            echo '<td>' . \esc_html($country_name) . '</td>';
            echo '<td>' . \esc_html($stadium) . '</td>';
            echo '<td>' . (\count($home_matches) + \count($away_matches)) . '</td>';
            echo '<td>' . \count($home_matches) . '</td>';
            echo '<td>' . \count($away_matches) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    /**
     * Display match statistics
     */
    private function displayMatchStats()
    {
        $status_counts = [];
        $statuses = ['scheduled', 'live', 'halftime', 'finished', 'postponed', 'cancelled'];

        foreach ($statuses as $status) {
            $matches = \get_posts([
                'post_type' => 'match',
                'meta_query' => [
                    [
                        'key' => '_status',
                        'value' => $status,
                        'compare' => '='
                    ]
                ],
                'numberposts' => -1,
                'fields' => 'ids'
            ]);
            $status_counts[$status] = \count($matches);
        }

        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr>';
        echo '<th>' . __('Status', 'sage') . '</th>';
        echo '<th>' . __('Count', 'sage') . '</th>';
        echo '<th>' . __('Percentage', 'sage') . '</th>';
        echo '</tr></thead>';
        echo '<tbody>';

        $total = \array_sum($status_counts);

        foreach ($status_counts as $status => $count) {
            $percentage = $total > 0 ? \round(($count / $total) * 100, 1) : 0;
            echo '<tr>';
            echo '<td>' . \ucfirst($status) . '</td>';
            echo '<td>' . $count . '</td>';
            echo '<td>' . $percentage . '%</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    /**
     * Handle import/export form submissions
     */
    private function handleImportExport()
    {
        // Handle import
        if (isset($_POST['import_data']) && \wp_verify_nonce($_POST['sports_import_nonce'], 'sports_import_data')) {
            // Import logic would go here
            echo '<div class="notice notice-success"><p>' . __('Import functionality coming soon!', 'sage') . '</p></div>';
        }

        // Handle export
        if (isset($_POST['export_data']) && \wp_verify_nonce($_POST['sports_export_nonce'], 'sports_export_data')) {
            // Export logic would go here
            echo '<div class="notice notice-success"><p>' . __('Export functionality coming soon!', 'sage') . '</p></div>';
        }

        // Handle database sync
        if (isset($_POST['sync_to_database']) && \wp_verify_nonce($_POST['sports_sync_nonce'], 'sports_sync_database')) {
            // Database sync logic would go here
            echo '<div class="notice notice-success"><p>' . __('Database sync functionality coming soon!', 'sage') . '</p></div>';
        }
    }

    /**
     * Enqueue admin scripts and styles
     */
    public function enqueueAdminScripts($hook)
    {
        // Only load on our admin pages
        if (strpos($hook, 'sports-') === false) {
            return;
        }

        \wp_enqueue_style('sports-admin', \get_template_directory_uri() . '/resources/css/sports-admin.css');
        \wp_enqueue_script('sports-admin', \get_template_directory_uri() . '/resources/js/sports-admin.js', ['jquery'], '1.0.0', true);
    }
}