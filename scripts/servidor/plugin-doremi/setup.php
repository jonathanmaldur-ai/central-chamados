<?php

/**
 * Plugin "Dorémi" da Central de Chamados: botão de modo claro/escuro no topo do GLPI e tela do chamado que se
 * atualiza sozinha quando chega novidade (decisão 55).
 * Troca a paleta do usuário entre "doremi" e "doremi_escuro" (temas em /var/lib/glpi/_themes).
 * Instalado e atualizado pelo scripts/servidor/tema-doremi.sh.
 */

use Glpi\Plugin\Hooks;

define('PLUGIN_DOREMI_VERSION', '1.0.10');

function plugin_version_doremi(): array
{
    return [
        'name'         => 'Dorémi',
        'version'      => PLUGIN_DOREMI_VERSION,
        'author'       => 'TI Dorémi',
        'license'      => 'GPLv3+',
        'homepage'     => '',
        'requirements' => [
            'glpi' => ['min' => '11.0.0', 'max' => '11.99.99'],
        ],
    ];
}

function plugin_init_doremi(): void
{
    global $PLUGIN_HOOKS;

    // Só para quem já entrou: na tela de login vale a paleta padrão.
    $PLUGIN_HOOKS[Hooks::ADD_JAVASCRIPT]['doremi'] = ['js/modo-escuro.js', 'js/novidades.js', 'js/pesquisa-categorias.js', 'js/colar-anexo.js'];

    // Ilustrações da tela inicial também nos monitores menores das lojas (decisão 57).
    $PLUGIN_HOOKS[Hooks::ADD_CSS]['doremi'] = ['css/ilustracoes.css'];

    // Quem atende (perfil Técnico de TI) não vê a avaliação da loja no fim do chamado (decisão 44).
    if (($_SESSION['glpiactiveprofile']['name'] ?? '') === 'Técnico de TI') {
        $PLUGIN_HOOKS[Hooks::ADD_CSS]['doremi'][] = 'css/sem-satisfacao.css';
    }
}

function plugin_doremi_check_prerequisites(): bool
{
    return true;
}

function plugin_doremi_check_config($verbose = false): bool
{
    return true;
}
