#!/bin/bash
printenv > /etc/environment
/usr/bin/supervisord -c /etc/supervisor/supervisord.conf
apache2ctl -D FOREGROUND
