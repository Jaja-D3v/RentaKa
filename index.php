<?php

// XAMPP development bridge: Apache commonly serves htdocs/rntk directly.
// Production should instead set its virtual-host DocumentRoot to public/.
require __DIR__.'/public/index.php';
