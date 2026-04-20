import './bootstrap';
<<<<<<< HEAD

window.Echo.channel('antrian')
    .listen('.antrian.updated', (e) => {
        console.log('Realtime jalan:', e);

        location.reload();
    });
=======
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
