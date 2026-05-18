<?php

declare(strict_types=1);

namespace App\Core;

use Smarty\Smarty;

final class View
{
    private Smarty $smarty;
    public function __construct(array $config) {
        $this->smarty = new Smarty();

        $this->smarty->setTemplateDir($config['template_dir']);
        $this->smarty->setCompileDir($config['compile_dir']);
        $this->smarty->setCacheDir($config['cache_dir']);
        $this->smarty->setConfigDir($config['config_dir']);

        $this->smarty->escape_html = true;

        if ($config['debug'] ?? false) {
            $this->smarty->setForceCompile(true); 
            $this->smarty->setCaching(Smarty::CACHING_OFF);
            $this->smarty->setDebugging(true);
        } else {
            $this->smarty->setForceCompile(false);
            $this->smarty->setCaching(Smarty::CACHING_OFF);
        }
    }

    public function assign(string $key, mixed $value): void
    {
        $this->smarty->assign($key, $value);
    }

    public function render(string $template, array $data = []): string {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        return $this->smarty->fetch($template);
    }

    public function display(string $template, array $data = []): void {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template);
    }

    public function getSmarty(): Smarty
    {
        return $this->smarty;
    }

}