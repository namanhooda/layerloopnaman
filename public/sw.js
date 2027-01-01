self.addEventListener('push', function (event) {

    let data = {};

    if (event.data) {
        data = event.data.json();
    }

    const options = {
        body: data.body || 'You have a new notification.',
        icon: data.icon || '/images/notification-icon.png',
        badge: '/images/notification-icon.png',
        tag: data.tag || 'layerloop',
        data: {
            url: data.data?.url || '/dashboard'
        },
        requireInteraction: true
    };

    event.waitUntil(
        self.registration.showNotification(
            data.title || 'LayerLoop',
            options
        )
    );

});

self.addEventListener('notificationclick', function (event) {

    event.notification.close();

    const url = event.notification.data.url || '/dashboard';

    event.waitUntil(
        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then(function (clientList) {

            for (const client of clientList) {
                if ('focus' in client) {
                    client.navigate(url);
                    return client.focus();
                }
            }

            return clients.openWindow(url);
        })
    );

});