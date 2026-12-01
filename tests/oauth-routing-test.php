<?php

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== '/backend/wiki/platformNginxInfo') {
        http_response_code(404);
        return;
    }

    if ($_GET['domain'] === 'test.wikibase.cloud') {
        header('x-mw-backend-host: mediawiki-143-app-backend.default.svc.cluster.local');
    } elseif ($_GET['domain'] === 'test&extra=value' && !isset($_GET['extra'])) {
        header('x-mw-backend-host: encoded-domain.example');
    } else {
        http_response_code(404);
    }
    return;
}

require __DIR__ . '/../public_html/php/WbstackMagnusOauth.php';

function assertBackendHost($domain, $expected) {
    $_SERVER['SERVER_NAME'] = $domain;
    $actual = WbstackMagnusOauth::getVersionedMediawikiBackendHost();
    if ($actual !== $expected) {
        throw new RuntimeException("Unexpected backend host for $domain: " . var_export($actual, true));
    }
}

putenv('PLATFORM_MW_BACKEND_HOST');
assertBackendHost('test.wikibase.cloud', 'mediawiki-143-app-backend.default.svc.cluster.local');
assertBackendHost('test&extra=value', 'encoded-domain.example');
putenv('PLATFORM_MW_BACKEND_HOST=fallback.example');
assertBackendHost('missing.wikibase.cloud', 'fallback.example');
echo "OAuth backend routing checks passed\n";
