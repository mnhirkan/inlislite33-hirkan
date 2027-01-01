<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Menyuntikkan CSRF token ke setiap respons HTML (tag script sebelum </body>).
 *
 * Token dibutuhkan karena Config\Security $csrfProtection = 'cookie' dengan
 * cookie HttpOnly (JS tidak bisa membaca), 161+ form POST tidak memiliki
 * csrf_field(), dan banyak request AJAX/fetch tidak mengirim token.
 *
 * JS yang disuntik:
 *  - mengekspos window.__CSRF {name, hash}
 *  - jQuery.ajaxPrefilter: menambah header X-CSRF-TOKEN (same-origin saja)
 *  - patch fetch: menambah header X-CSRF-TOKEN (same-origin saja)
 *  - submit listener: menambah hidden input token ke form POST yang kosong
 */
class InjectCsrfJs implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if (! method_exists($response, 'getHeaderLine') || ! method_exists($response, 'getBody')) {
            return;
        }

        if (stripos($response->getHeaderLine('Content-Type'), 'text/html') === false) {
            return;
        }

        $body = $response->getBody();
        if (! is_string($body) || $body === '') {
            return;
        }

        $endPos = strripos($body, '</body>');
        if ($endPos === false) {
            return;
        }

        $tokenJson = json_encode((string) csrf_hash(), JSON_HEX_TAG | JSON_HEX_AMP);
        $nameJson  = json_encode((string) csrf_token(), JSON_HEX_TAG | JSON_HEX_AMP);

        $js = <<<JS
<script>
(function () {
    var T = {$tokenJson}, N = {$nameJson};
    window.__CSRF = { name: N, hash: T };

    function sameOrigin(url) {
        try {
            var a = document.createElement('a');
            a.href = url;
            return a.host === location.host;
        } catch (e) {
            return false;
        }
    }

    if (window.jQuery) {
        jQuery.ajaxPrefilter(function (options) {
            if (options.url && !sameOrigin(options.url)) return;
            options.headers = options.headers || {};
            for (var k in options.headers) {
                if (String(k).toLowerCase() === 'x-csrf-token') return;
            }
            options.headers['X-CSRF-TOKEN'] = T;
        });
    }

    if (window.fetch) {
        var _fetch = window.fetch;
        window.fetch = function (input, init) {
            var url = typeof input === 'string'
                ? input
                : (typeof URL !== 'undefined' && input instanceof URL ? input.href : null);

            if (url && sameOrigin(url)) {
                init = init || {};
                var h = init.headers;
                if (!h) {
                    init.headers = { 'X-CSRF-TOKEN': T };
                } else if (typeof Headers !== 'undefined' && h instanceof Headers) {
                    if (!h.has('X-CSRF-TOKEN')) h.set('X-CSRF-TOKEN', T);
                } else if (Array.isArray(h)) {
                    var found = false;
                    for (var i = 0; i < h.length; i++) {
                        var key = Array.isArray(h[i]) ? h[i][0] : h[i];
                        if (String(key).toLowerCase() === 'x-csrf-token') { found = true; break; }
                    }
                    if (!found) h.push(['X-CSRF-TOKEN', T]);
                } else if (typeof h === 'object') {
                    var hasKey = false;
                    for (var k in h) {
                        if (String(k).toLowerCase() === 'x-csrf-token') { hasKey = true; break; }
                    }
                    if (!hasKey) h['X-CSRF-TOKEN'] = T;
                }
            }
            return _fetch.call(window, input, init);
        };
    }

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f || f.nodeName !== 'FORM' || String(f.method || 'get').toLowerCase() !== 'post') return;
        if (f.querySelector('input[name="' + N + '"]')) return;
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = N;
        input.value = T;
        f.appendChild(input);
    }, true);
})();
</script>
JS;

        $body = substr($body, 0, $endPos) . $js . substr($body, $endPos);
        $response->setBody($body);
    }
}
