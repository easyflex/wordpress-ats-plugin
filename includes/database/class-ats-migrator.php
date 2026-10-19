<?php


class Ats_Migrator extends Ats_Base_Singleton
{

    protected string $table_name = 'ats_migrations';

    /**
     * Set up the table needed for storing the migrations.
     *
     * @return bool
     */
    public function setup() {
        global $wpdb;

        $table = $wpdb->prefix . $this->table_name;
        $this->require_updater();

        if ( $wpdb->get_var( "SHOW TABLES LIKE '$table'" ) === $table ) {
            return false;
        }

        $collation = ! $wpdb->has_cap( 'collation' ) ? '' : $wpdb->get_charset_collate();

        // Create migrations table
        $sql = "CREATE TABLE " . $table . " (
			id bigint(20) NOT NULL auto_increment,
			name varchar(255) NOT NULL,
			date_ran datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
			PRIMARY KEY  (id)
			) {$collation};";

        dbDelta( $sql );

        return true;
    }

    /**
     * Get all the migration files
     *
     * @param array<string> $exclude   Filenames without extension to exclude
     * @param string|null   $migration Single migration class name to only perform the migration for
     * @param bool          $rollback
     *
     * @return array<string>
     */
    protected function get_migrations(array $exclude = [], ?string $migration = null, bool $rollback = false ): array
    {
        $all_migrations = array();

        $path  = $this->get_migrations_path();
        $paths = apply_filters( 'dbi_wp_migrations_paths', array( $path ) );

        $migrations = array();

        foreach ( $paths as $path ) {
            $path_migrations = glob( trailingslashit( $path ) . '*.php' );
            $migrations      = array_merge( $migrations, $path_migrations );
        }

        if ( empty( $migrations ) ) {
            return $all_migrations;
        }

        foreach ( $migrations as $filename ) {
            $name = basename( $filename, '.php' );
            if ( ! $rollback && in_array( $name, $exclude ) ) {
                // The migration can't have been run before
                continue;
            }

            if ( $rollback && ! in_array( $name, $exclude ) ) {
                // As we are rolling back, it must have been run before
                continue;
            }

            if ( !empty($migration) && $this->get_class_name( $name ) !== $migration ) {
                continue;
            }

            $all_migrations[ $filename ] = $name;
        }
        return $all_migrations;
    }

    /**
     * Get the default migrations folder path.
     *
     * @return string
     */
    protected function get_migrations_path() {
        return plugin_dir_path(__FILE__) . 'migrations';
    }

    /**
     * Get all the migrations to be run
     *
     * @param string|null $migration
     * @param bool        $rollback
     * @return array<string>
     */
    protected function get_migrations_to_run(?string $migration = null, ?bool $rollback = false ): array
    {
        global $wpdb;
        $table = $wpdb->prefix . $this->table_name;
        $ran_migrations = $wpdb->get_col( "SELECT name FROM $table");
        return $this->get_migrations( $ran_migrations, $migration, $rollback );
    }

    /**
     * Run the migrations
     *
     * @param string|null $migration
     * @param bool        $rollback
     *
     * @return int
     */
    public function run(?string $migration = null, ?bool $rollback = false ) {
        global $wpdb;
        $table = $wpdb->prefix . $this->table_name;
        $count      = 0;

        $migrations = $this->get_migrations_to_run( $migration, $rollback );
        if ( empty( $migrations ) ) {
            return $count;
        }

        foreach ( $migrations as $file => $name ) {
            require_once $file;
            $class = $this->get_class_name( $name );
            $migration = new $class;
            $method    = $rollback ? 'rollback' : 'run';
            if ( ! method_exists( $migration, $method ) ) {
                continue;
            }

            $this->require_updater();

            $migration->{$method}();
            $count ++;

            if ( $rollback ) {
                $wpdb->delete( $table, array( 'name' => $name ) );
                continue;
            }

            $wpdb->insert( $table, array( 'name' => $name, 'date_ran' => date("Y-m-d H:i:s") ) );
        }

        return $count;
    }

    protected function get_class_name(string $name): string
    {
        $subString = substr( $name, 11 );
        $string = ucwords( str_replace( array( '-', '_' ), ' ', $subString ) );
        return str_replace( ' ', '_', $string );

    }

    /**
     * Scaffold a new migration using the stub from the `stubs` directory.
     *
     * @param string $migration_name Camel cased migration name, e.g. myMigration.
     *
     * @return string|WP_Error Name of created migration file on success, WP_Error
     *                         instance on failure.
     */
    public function scaffold( $migration_name ) {
        $migrations_path = $this->get_migrations_path();

        // Create migrations dir if it doesn't exist already.
        if ( ! is_dir( $migrations_path ) ) {
            if ( ! mkdir( $migrations_path, 0755 ) ) {
                return new \WP_Error(
                    'migrations_folder_error',
                    "Unable to create migrations folder {$migrations_path}"
                );
            }
        }

        $stub_dir  = dirname( dirname( __DIR__ ) ) . '/stubs';
        $stub_path = apply_filters( 'dbi_migration_stub_path', "{$stub_dir}/migration.stub" );
        $stub      = file_get_contents( $stub_path );

        if ( ! $stub ) {
            return new \WP_Error(
                'stub_file_error',
                "Unable to create migration file: Couldn't read from stub {$stub_path}."
            );
        }

        $date        = date( 'Y_m_d' );
        $filename    = "{$date}_{$migration_name}.php";
        $file_path   = "{$migrations_path}/{$filename}";
        $boilerplate = str_replace( '{{ class }}', $migration_name, $stub );

        if ( ! file_put_contents( $file_path, $boilerplate ) ) {
            return new \WP_Error(
                'file_creation_error',
                "Unable to create migration file {$migrations_path}."
            );
        }

        return $filename;
    }

    private function require_updater(): void
    {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php'; // @phpstan-ignore-line
    }

    /**
     * As this class is a singleton it should not be clone-able
     */
    protected function __clone() {
    }

    /**
     * As this class is a singleton it should not be able to be unserialized
     */
    public function __wakeup() {
    }
}