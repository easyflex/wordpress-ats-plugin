<?php

class Ats_Hook_Service extends Ats_Base_Singleton
{
    public function register(): void
    {
        $config = Ats_Hook_Config_Provider::get_config();
        $loader = new Ats_Loader();

        foreach ($this->filter_depends_on_values($config['actions']) as $action) {
            $loader->add_action(
                $action['name'],
                $action['component'],
                $action['callback'],
                isset($action['priority']) ? $action['priority'] : 10
            );
        }

        foreach ($this->filter_depends_on_values($config['filters']) as $filter) {
            $loader->add_filter(
                $filter['name'],
                $filter['component'],
                $filter['callback'],
                isset($filter['priority']) ? $filter['priority'] : 10
            );
        }
        $loader->run();
    }

    /**
     * @param array<int, array<string, mixed>> $config
     * @return array<int, array<string, mixed>>
     * @throws WP_Exception
     */
    private function filter_depends_on_values(array $config): array
    {
        $settingService = Ats_Setting_Service::get_instance();
        return array_filter($config, function ($value) use ($settingService) {
            if (!isset($value['depend_on'])) {
                return true;
            }

            return $settingService->has_depend_on_value_set($value['depend_on']);
        });
    }
}