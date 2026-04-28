import Echo from 'laravel-echo';
window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '=859724ea34c4d0841a2f',
    cluster: 'ap2',
    forceTLS: true
});
