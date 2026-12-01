<?php

use PHPUnit\Framework\TestCase;

/**
 * La versión del plugin tiene que decir lo mismo en los tres lugares que se leen:
 * la cabecera del archivo principal, la constante y el `Stable tag` del readme.
 *
 * Si se desincronizan, la distribución no es trazable: un tag de release puede
 * apuntar a un commit que dice otra versión. CLE-691.
 */
final class VersionConsistencyTest extends TestCase {
    private string $root;

    protected function setUp(): void {
        $this->root = dirname(__DIR__);
    }

    private function pluginHeaderVersion(): string {
        $main = (string) file_get_contents($this->root . '/clevers-remote.php');

        $this->assertSame(1, preg_match('/^\s*\*\s*Version:\s*(\S+)/mi', $main, $matches), 'No se encontro la cabecera Version.');

        return $matches[1];
    }

    public function test_plugin_header_version_matches_constant(): void {
        $main = (string) file_get_contents($this->root . '/clevers-remote.php');

        $this->assertSame(1, preg_match("/define\(\s*'CLEVERS_REMOTE_VERSION'\s*,\s*'([^']+)'/", $main, $matches), 'No se encontro CLEVERS_REMOTE_VERSION.');

        $this->assertSame(
            $this->pluginHeaderVersion(),
            $matches[1],
            'La cabecera Version y CLEVERS_REMOTE_VERSION no coinciden.'
        );
    }

    public function test_readme_stable_tag_matches_plugin_version(): void {
        $readme = (string) file_get_contents($this->root . '/readme.txt');

        $this->assertSame(1, preg_match('/^Stable tag:\s*(\S+)/mi', $readme, $matches), 'No se encontro el Stable tag del readme.');

        $this->assertSame(
            $this->pluginHeaderVersion(),
            $matches[1],
            'El Stable tag del readme no coincide con la Version del plugin.'
        );
    }
}
