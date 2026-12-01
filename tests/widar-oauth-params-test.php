<?php

namespace Toolforge;

class Common {
    public $toolname;

    public function __construct($toolname) {
        $this->toolname = $toolname;
    }
}

class OAuth {
    public $debugging = false;
    public $arguments;

    public function __construct(...$arguments) {
        $this->arguments = $arguments;
    }
}

require __DIR__ . '/../classes/Widar.php';

$legacy = new Widar('tool', 'https://example.test/oauth');
if ($legacy->oa->arguments !== ['tool', 'wikidata', 'wikidata', 'https://example.test/oauth']) {
    throw new \RuntimeException('Legacy Widar OAuth arguments changed');
}

$params = ['tool' => 'cradle', 'apiUrl' => 'https://example.test/w/api.php'];
$configured = new Widar('cradle', 'https://example.test/oauth', $params);
if ($configured->oa->arguments !== [$params, 'wikidata', 'wikidata', 'https://example.test/oauth']) {
    throw new \RuntimeException('Widar did not pass the configured OAuth parameters');
}
echo "Widar OAuth parameter checks passed\n";
