<?php

it('shows landing page', function () {
    $this->get('/')->assertOk()->assertSee('Sistem Perpustakaan');
});
