<?php

$timezone = getenv('TZ');
if ($timezone !== false && $timezone !== '') {
    @date_default_timezone_set($timezone);
}
