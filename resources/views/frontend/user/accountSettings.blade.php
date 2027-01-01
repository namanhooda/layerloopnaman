@extends('frontend.partials.app')
@section('content')

<main class="main">
        	<div class="page-header text-center" style="background-image: url('assets/images/page-header-bg.jpg')">
        		<div class="container">
        			<h1 class="page-title">My Account<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
						<li class="breadcrumb-item"><a href="{{url('account')}}">Account</a></li>
						<li class="breadcrumb-item active" aria-current="page">Account Settings</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
            	<div class="dashboard">
	                <div class="container">
	                	<div class="row">

                            @include('frontend.user.aside')
	                		<div class="col-md-8 col-lg-9">
	                			<div class="tab-content">
								    <div class="tab-pane fade show active" id="tab-account" role="tabpanel" aria-labelledby="tab-account-link">
                                		<h5>Login & Security</h5>
								    	<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
											@csrf
											@method('PUT')

			                				<!-- <div class="row">
			                					<div class="col-sm-6">
			                						<label>First Name *</label>
			                						<input type="text" class="form-control" value="{{Auth::user()->name}}" required>
			                					</div>

			                					<div class="col-sm-6">
			                						<label>Last Name *</label>
			                						<input type="text" class="form-control" required>
			                					</div>
			                				</div> -->

		            						<label>Display Name *</label>
		            						<input type="text" class="form-control" name="name" value="{{Auth::user()->name}}" required>
		            						<small class="form-text">This will be how your name will be displayed in the account section and in reviews</small>

											<label>Profile Photo</label>
											<input type="file" class="form-control mb-2" name="profile_photo">

		            						<label>Mobile *</label>
		            						<input type="text" class="form-control" name="phone" value="{{Auth::user()->phone}}" required>

		                					<label>Email address *</label>
		        							<input type="email" class="form-control" name="email" value="{{Auth::user()->email}}" required>

		            						<label>Current password (leave blank to leave unchanged)</label>
		            						<input type="password" class="form-control">

		            						<label>New password (leave blank to leave unchanged)</label>
		            						<input type="password" class="form-control">

		            						<label>Confirm new password</label>
		            						<input type="password" class="form-control mb-2">

		                					<button type="submit" class="btn btn-outline-primary-2">
			                					<span>SAVE CHANGES</span>
			            						<i class="icon-long-arrow-right"></i>
			                				</button>
			                			</form>
								    </div><!-- .End .tab-pane -->
								</div>
	                		</div><!-- End .col-lg-9 -->
	                	</div><!-- End .row -->
	                </div><!-- End .container -->
                </div><!-- End .dashboard -->
            </div><!-- End .page-content -->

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

        </main>

@endsection
