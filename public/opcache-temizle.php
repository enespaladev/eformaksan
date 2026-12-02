<?php
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "OPcache temizlendi.";
} else {
    echo "OPcache aktif degil ya da erisilemiyor.";
}
