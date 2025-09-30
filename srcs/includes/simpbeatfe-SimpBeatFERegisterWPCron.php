<?php
namespace SimpleBeatFilterEdit\includes;

/**
 * Handles the registration and management of custom WP-Cron events.
 *
 * This class allows scheduling of recurring and single WP-Cron events
 * with custom intervals in minutes. It also handles the removal of
 * scheduled events when necessary.
 *
 * @package SimpleBeatFilterEdit
 * @subpackage Includes
 * @since 0.1.0
 * @author Woopy Plugins
 */
class SimpBeatFERegisterWPCron
{ 
    private $days = 1;
    private $slug = 'simpbeatfe_every_n_days';

    public function __construct()
    {
        add_filter('cron_schedules', [$this, 'cronSchedule']);
    }

    public function registerCron(string $hook, int $days = 1)
    {        
        $this->days = max(1, $days);

        if (!wp_next_scheduled($hook)) {          
            wp_schedule_event(time() + DAY_IN_SECONDS, $this->slug, $hook);
        }
    }

    public function cronSchedule($schedules)
    {        
        $schedules[$this->slug] = [
            'interval' => $this->days * DAY_IN_SECONDS,
            'display'  => sprintf('Once every %d day%s', $this->days, $this->days > 1 ? 's' : ''),
        ];
        return $schedules; 
    }
    
    public function unregisterCron(string $hook)
    {
        while ($timestamp = wp_next_scheduled($hook)) {
            wp_unschedule_event($timestamp, $hook);
        }
    }    
}
