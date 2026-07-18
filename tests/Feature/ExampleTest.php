<?php

it('redirects unauthenticated users to login', function () {
    $this->get('/')->assertRedirect(route('login'));
});
