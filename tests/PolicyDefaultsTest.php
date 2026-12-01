<?php

use PHPUnit\Framework\TestCase;

/**
 * Los defaults de politica remota son la superficie de ataque del agente.
 *
 * `remote_allow_cron` ejecuta `wp_cron()` desde el backend: es una accion con
 * efectos, así que no puede venir activa de fabrica. `remote_allow_read` es solo
 * lectura (ping, snapshot, listados) y es el proposito del agente.
 *
 * Se lee el archivo real del plugin, no el bootstrap de tests, porque el
 * bootstrap redefine la funcion y probarlo seria probar el mock. CLE-692.
 */
final class PolicyDefaultsTest extends TestCase {
    private string $fuente;

    protected function setUp(): void {
        $this->fuente = (string) file_get_contents(dirname(__DIR__) . '/clevers-remote.php');
    }

    private function defaultDe(string $clave): bool {
        $this->assertSame(
            1,
            preg_match("/'" . preg_quote($clave, '/') . "'\s*=>\s*(true|false)/", $this->fuente, $matches),
            "No se encontro el default de {$clave}."
        );

        return $matches[1] === 'true';
    }

    public function test_ejecutar_cron_no_viene_activo_por_defecto(): void {
        $this->assertFalse(
            $this->defaultDe('remote_allow_cron'),
            'remote_allow_cron no debe venir activo: ejecuta wp_cron desde el backend.'
        );
    }

    public function test_lectura_viene_activa_por_defecto(): void {
        $this->assertTrue(
            $this->defaultDe('remote_allow_read'),
            'remote_allow_read es solo lectura y es el proposito del agente.'
        );
    }

    public function test_las_acciones_con_efectos_no_vienen_activas(): void {
        foreach (array(
            'remote_allow_plugin_toggle',
            'remote_allow_plugin_updates',
            'remote_allow_theme_updates',
            'remote_allow_core_updates',
        ) as $clave) {
            $this->assertFalse($this->defaultDe($clave), "{$clave} no debe venir activo por defecto.");
        }
    }
}
