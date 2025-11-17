<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('TicketEspera', function ($user) {
    return true;
});

Broadcast::channel('carrusel.{area_id}', function ($user, $area_id) {
    return true;
});

Broadcast::channel('ticket.{area_id}', function ($user, $area_id) {
    // Puedes agregar lógica para verificar si el usuario tiene acceso al área
    return true; // Permitir acceso a todos los usuarios
});

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
