<?php

/**
 * Script for the blocks "Kennzahlen" and "Auslastung", once per page.
 */

if (mmhOnce('figures-script')) {
    echo js('assets/js/figures.js?version=' . filemtime(kirby()->root('index') . '/assets/js/figures.js'), ['defer' => true]);
}
