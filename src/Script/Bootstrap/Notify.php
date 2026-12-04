<?php

/*
 * The MIT License
 *
 * Copyright (c) 2024-2026 Toha <tohenk@yahoo.com>
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy of
 * this software and associated documentation files (the "Software"), to deal in
 * the Software without restriction, including without limitation the rights to
 * use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies
 * of the Software, and to permit persons to whom the Software is furnished to do
 * so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */

namespace NTLAB\JS\Repo\Script\Bootstrap;

use NTLAB\JS\Repo\Script\JQuery as Base;
use NTLAB\JS\Repository;

/**
 * Handle notification either using Web Notification or Bootstrap Toast.
 *
 * @author Toha <tohenk@yahoo.com>
 */
class Notify extends Base
{
    protected function configure()
    {
        $this->addDependencies(['JQuery.NS']);
        $this->setPosition(Repository::POSITION_MIDDLE);
    }

    public function getScript()
    {
        $title = $this->trans('Notification');
        $close = $this->trans('Close');
        $useToast = $this->getConfig('notification-toast') ? 'true' : 'false';

        return <<<EOF
$.define('notif', {
    useToast: $useToast,
    supported() {
        const self = this;
        if ($.notif.allowed === undefined) {
            let allowed = false;
            // https://developer.mozilla.org/en/docs/Web/API/notification
            if (window.Notification && Notification.permission !== 'denied') {
                if (Notification.permission !== 'granted') {
                    Notification.requestPermission(function(permission) {
                        if (permission === 'granted') {
                            allowed = true;
                        }
                    });
                } else {
                    allowed = true;
                }
            }
            $.notif.allowed = allowed;
        }
        return $.notif.allowed;
    },
    notifyNotification(message, options) {
        const self = this;
        const title = options.title || '$title';
        const content = {body: message};
        if (typeof options === 'string') {
            switch (options) {
                case 'success':
                    content.icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNiIgaGVpZ2h0PSIxNiIgZmlsbD0iY3VycmVudENvbG9yIiBjbGFzcz0iYmkgYmktY2hlY2stY2lyY2xlIiB2aWV3Qm94PSIwIDAgMTYgMTYiPgogIDxwYXRoIGQ9Ik04IDE1QTcgNyAwIDEgMSA4IDFhNyA3IDAgMCAxIDAgMTRtMCAxQTggOCAwIDEgMCA4IDBhOCA4IDAgMCAwIDAgMTYiLz4KICA8cGF0aCBkPSJtMTAuOTcgNC45Ny0uMDIuMDIyLTMuNDczIDQuNDI1LTIuMDkzLTIuMDk0YS43NS43NSAwIDAgMC0xLjA2IDEuMDZMNi45NyAxMS4wM2EuNzUuNzUgMCAwIDAgMS4wNzktLjAybDMuOTkyLTQuOTlhLjc1Ljc1IDAgMCAwLTEuMDcxLTEuMDUiLz4KPC9zdmc+';
                    break;
                case 'error':
                    content.icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNiIgaGVpZ2h0PSIxNiIgZmlsbD0iY3VycmVudENvbG9yIiBjbGFzcz0iYmkgYmkteC1jaXJjbGUiIHZpZXdCb3g9IjAgMCAxNiAxNiI+CiAgPHBhdGggZD0iTTggMTVBNyA3IDAgMSAxIDggMWE3IDcgMCAwIDEgMCAxNG0wIDFBOCA4IDAgMSAwIDggMGE4IDggMCAwIDAgMCAxNiIvPgogIDxwYXRoIGQ9Ik00LjY0NiA0LjY0NmEuNS41IDAgMCAxIC43MDggMEw4IDcuMjkzbDIuNjQ2LTIuNjQ3YS41LjUgMCAwIDEgLjcwOC43MDhMOC43MDcgOGwyLjY0NyAyLjY0NmEuNS41IDAgMCAxLS43MDguNzA4TDggOC43MDdsLTIuNjQ2IDIuNjQ3YS41LjUgMCAwIDEtLjcwOC0uNzA4TDcuMjkzIDggNC42NDYgNS4zNTRhLjUuNSAwIDAgMSAwLS43MDgiLz4KPC9zdmc+';
                    break;
                case 'info':
                    content.icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNiIgaGVpZ2h0PSIxNiIgZmlsbD0iY3VycmVudENvbG9yIiBjbGFzcz0iYmkgYmktaW5mby1jaXJjbGUiIHZpZXdCb3g9IjAgMCAxNiAxNiI+CiAgPHBhdGggZD0iTTggMTVBNyA3IDAgMSAxIDggMWE3IDcgMCAwIDEgMCAxNG0wIDFBOCA4IDAgMSAwIDggMGE4IDggMCAwIDAgMCAxNiIvPgogIDxwYXRoIGQ9Im04LjkzIDYuNTg4LTIuMjkuMjg3LS4wODIuMzguNDUuMDgzYy4yOTQuMDcuMzUyLjE3Ni4yODguNDY5bC0uNzM4IDMuNDY4Yy0uMTk0Ljg5Ny4xMDUgMS4zMTkuODA4IDEuMzE5LjU0NSAwIDEuMTc4LS4yNTIgMS40NjUtLjU5OGwuMDg4LS40MTZjLS4yLjE3Ni0uNDkyLjI0Ni0uNjg2LjI0Ni0uMjc1IDAtLjM3NS0uMTkzLS4zMDQtLjUzM3pNOSA0LjVhMSAxIDAgMSAxLTIgMCAxIDEgMCAwIDEgMiAwIi8+Cjwvc3ZnPg==';
                    break;
                case 'warn':
                    content.icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNiIgaGVpZ2h0PSIxNiIgZmlsbD0iY3VycmVudENvbG9yIiBjbGFzcz0iYmkgYmktZXhjbGFtYXRpb24tY2lyY2xlIiB2aWV3Qm94PSIwIDAgMTYgMTYiPgogIDxwYXRoIGQ9Ik04IDE1QTcgNyAwIDEgMSA4IDFhNyA3IDAgMCAxIDAgMTRtMCAxQTggOCAwIDEgMCA4IDBhOCA4IDAgMCAwIDAgMTYiLz4KICA8cGF0aCBkPSJNNy4wMDIgMTFhMSAxIDAgMSAxIDIgMCAxIDEgMCAwIDEtMiAwTTcuMSA0Ljk5NWEuOTA1LjkwNSAwIDEgMSAxLjggMGwtLjM1IDMuNTA3YS41NTIuNTUyIDAgMCAxLTEuMSAweiIvPgo8L3N2Zz4=';
                    break;
            }
        }
        const n = new Notification(title, content);
        setTimeout(n.close.bind(n), options.delay || 5000);
        return n; 
    },
    notifyToast(message, options) {
        const self = this;
        let icon;
        switch (options) {
            case 'success':
                icon = 'bi-check-circle text-success';
                break;
            case 'error':
                icon = 'bi-x-circle text-danger';
                break;
            case 'info':
                icon = 'bi-info-circle text-info';
                break;
            case 'warn':
                icon = 'bi-exclamation-circle text-warning';
                break;
        }
        const tmpl =
            '<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">' +
            '  <div class="toast-header">' +
            '    <span class="bi-bell me-1"></span>' +
            '    <strong class="me-auto">%TITLE%</strong>' +
            '    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="$close"></button>' +
            '  </div>' +
            '  <div class="toast-body">' +
            '    <div class="d-flex align-items-center">' +
            '      <div class="flex-shrink-0"><span class="%ICON% fs-4"></span></div>' +
            '      <div class="flex-grow-1 ms-3">%MESSAGE%</div>' +
            '    </div>' +
            '  </div>' +
            '</div>';
        const toast = tmpl
            .replace(/%TITLE%/, options.title || '$title')
            .replace(/%ICON%/, icon)
            .replace(/%MESSAGE%/, message)
        ;
        if (typeof self.container === 'undefined') {
            self.container = $('<div class="toast-container position-fixed bottom-0 end-0 p-3"></div>').appendTo(document.body);
        }
        const el = $(toast).appendTo(self.container);
        const t = new bootstrap.Toast(el[0]);
        t.show();
        return t;
    },
    notify(message, options) {
        const self = this;
        if (!self.useToast && self.supported()) {
            self.notifyNotification(message, options);
        } else {
            self.notifyToast(message, options);
        }
    },
    init() {
        const self = this;
        if ($.notify === undefined) {
            $.notify = self.notify.bind(self);
        }
    }
});
EOF;
    }

    public function getInitScript()
    {
        $this->addInitializer('$.notif.init();');
    }
}
