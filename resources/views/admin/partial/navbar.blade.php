<nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="icon-base ti tabler-menu-2 icon-md"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
        <!-- Search -->
        <div class="navbar-nav align-items-center">
            <div class="nav-item navbar-search-wrapper px-md-0 px-2 mb-0">
                <a class="nav-item nav-link search-toggler d-flex align-items-center px-0" href="javascript:void(0);">
                    <span class="d-inline-block text-body-secondary fw-normal" id="autocomplete"></span>
                </a>
            </div>
        </div>

        <!-- /Search -->

        <ul class="navbar-nav flex-row align-items-center ms-md-auto">
            <meta name="csrf-token" content="{{ csrf_token() }}">

<button type="button" id="enablePush" class="btn btn-primary">
    Enable Notifications
</button>
<!-- &nbsp;

<button type="button" id="testPush">
    Send Test Notification
</button> -->

            @include('admin.partial.navPartials.language')
            
            <!--/ Language -->

            <!-- Style Switcher -->
            @include('admin.partial.navPartials.style')
            <!-- / Style Switcher-->

            <!-- Quick links  -->
            @include('admin.partial.navPartials.links')
            <!-- Quick links -->

            <!-- Notification -->
            @include('admin.partial.navPartials.notification')
            <!--/ Notification -->

            <!-- User -->
            @include('admin.partial.navPartials.user')
            <!--/ User -->
        </ul>
    </div>
    <script>
const publicKey = @json(config('webpush.vapid.public_key'));

const subscribeUrl = @json(route('admin.push.subscribe'));
const testUrl = @json(route('admin.push.test'));

function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - base64String.length % 4) % 4);

    const base64 = (base64String + padding)
        .replace(/-/g, '+')
        .replace(/_/g, '/');

    const rawData = window.atob(base64);

    return Uint8Array.from(
        [...rawData].map(char => char.charCodeAt(0))
    );
}

async function enablePush() {

    if (!('serviceWorker' in navigator) ||
        !('PushManager' in window)) {
        alert('Push notifications are not supported by this browser.');
        return;
    }

    if (!publicKey) {
        alert('VAPID public key is missing.');
        return;
    }

    try {

        const permission = await Notification.requestPermission();

        if (permission !== 'granted') {
            alert('Notification permission was not granted.');
            return;
        }

        const registration = await navigator.serviceWorker.register('/sw.js');

        const subscription =
            await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey)
            });

        const response = await fetch(subscribeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            },
            body: JSON.stringify(subscription.toJSON())
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Subscription failed');
        }

        alert(result.message);

    } catch (error) {
        console.error(error);
        alert(error.message || 'Unable to enable notifications.');
    }
}

async function testPush() {

    try {

        const response = await fetch(testUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message);
        }

        alert(result.message);

    } catch (error) {
        alert(error.message || 'Test notification failed.');
    }
}

document.getElementById('enablePush')
    .addEventListener('click', enablePush);

document.getElementById('testPush')
    .addEventListener('click', testPush);
</script>
</nav>
