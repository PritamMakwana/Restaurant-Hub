<div class="col-md-2">
    <div class="card">
        <div class="card-header p-2">
            <img src="{{ (!empty($users->profile_photo_path))?url('upload/user_images/'.$users->profile_photo_path):url('upload/img_avatar.png') }}" class="img-thumbnail mt-2">
            <div class="row p-2">
                <a class="btn btn-primary rest-btn mb-1" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="btn btn-primary rest-btn mb-1" href="{{ route('user.orders.show') }}">Orders</a>
                <a class="btn btn-primary rest-btn mb-1" href="{{ route('referral.manager') }}">Referral Manager</a>
                <a class="btn btn-primary rest-btn mb-1" href="{{ route('referral.manager.history') }}">Referral History </a>
                <a class="btn btn-primary rest-btn mb-1" href="{{ route('user.orders.gift.card') }}">Gift Card</a>
                <a class="btn btn-primary rest-btn mb-1" href="{{ route('user.addresses.manage') }}">Addresses</a>
                <a class="btn btn-primary rest-btn mb-1" href="{{ route('userprofile.update') }}">Profile</a>
                <a class="btn btn-danger btn-sm mb-1" href="{{ route('user.logout') }}">Logout</a>
            </div>
        </div>
    </div>
</div>